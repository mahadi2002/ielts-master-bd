<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Db;

final class UserRepo
{
    private const COLUMNS = 'id, email, display_name, target_band,
                             daily_goal_type, daily_goal_count, role, status, locale, created_at,
                             last_login_at, anonymized_at';

    public function find(int $id): ?array
    {
        return Db::first('SELECT ' . self::COLUMNS . ' FROM users WHERE id = ?', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return Db::first(
            'SELECT ' . self::COLUMNS . ' FROM users WHERE email = ?',
            [self::normalizeEmail($email)]
        );
    }

    /** Includes password_hash — only the login check needs this, never carried around otherwise. */
    public function findByEmailWithPassword(string $email): ?array
    {
        return Db::first(
            'SELECT ' . self::COLUMNS . ', password_hash FROM users WHERE email = ?',
            [self::normalizeEmail($email)]
        );
    }

    public function emailTaken(string $email): bool
    {
        return Db::value('SELECT 1 FROM users WHERE email = ?', [self::normalizeEmail($email)]) !== null;
    }

    public function create(string $email, string $passwordHash): int
    {
        $id = Db::insert(
            "INSERT INTO users (email, password_hash, status) VALUES (?, ?, 'active')",
            [self::normalizeEmail($email), $passwordHash]
        );

        return (int) $id;
    }

    public function setPassword(int $userId, string $passwordHash): void
    {
        Db::exec('UPDATE users SET password_hash = ? WHERE id = ?', [$passwordHash, $userId]);
    }

    public function touchLogin(int $userId): void
    {
        Db::exec('UPDATE users SET last_login_at = now() WHERE id = ?', [$userId]);
    }

    public function setStatus(int $userId, string $status): void
    {
        Db::exec('UPDATE users SET status = ? WHERE id = ?', [$status, $userId]);
    }

    /**
     * The encrypted TOTP secret, or null if this admin hasn't enrolled yet.
     * Deliberately not in COLUMNS/find() — only the admin-login TOTP check
     * needs it, so it's never carried around in the ordinary user row.
     */
    public function totpSecretEncrypted(int $userId): ?string
    {
        $v = Db::value('SELECT totp_secret_encrypted FROM users WHERE id = ?', [$userId]);
        return $v === null ? null : (string) $v;
    }

    public function setTotpSecret(int $userId, string $encryptedSecret): void
    {
        Db::exec(
            'UPDATE users SET totp_secret_encrypted = ?, totp_enrolled_at = now() WHERE id = ?',
            [$encryptedSecret, $userId]
        );
    }

    /**
     * The time-step counter of the last TOTP code this account was accepted
     * on, or null if none has been accepted yet — see
     * AuthController::totpVerifyAndConsume(), which rejects a code whose
     * counter isn't strictly newer than this to stop replay within the
     * ±1 step verification window.
     */
    public function totpLastCounter(int $userId): ?int
    {
        $v = Db::value('SELECT totp_last_counter FROM users WHERE id = ?', [$userId]);
        return $v === null ? null : (int) $v;
    }

    public function setTotpLastCounter(int $userId, int $counter): void
    {
        Db::exec('UPDATE users SET totp_last_counter = ? WHERE id = ?', [$counter, $userId]);
    }

    /**
     * Irreversibly strip the identifiers while keeping the row, so foreign
     * keys and learning history stay intact — this is how "delete my
     * account" actually gets implemented without breaking every table that
     * references it.
     */
    public function anonymize(int $userId): void
    {
        Db::exec(
            "UPDATE users
                SET email = CONCAT('deleted+', id, '-', SUBSTRING(SHA2(UUID(), 256), 1, 8), '@anon.local'),
                    password_hash = '',
                    display_name = NULL,
                    status = 'blocked',
                    anonymized_at = NOW()
              WHERE id = ? AND anonymized_at IS NULL",
            [$userId]
        );
    }

    public function recent(int $limit = 50): array
    {
        return Db::all(
            'SELECT ' . self::COLUMNS . ' FROM users ORDER BY id DESC LIMIT ' . (int) $limit
        );
    }

    public function searchByEmail(string $needle, int $limit = 50): array
    {
        return Db::all(
            'SELECT ' . self::COLUMNS . " FROM users WHERE email LIKE ? ORDER BY id DESC LIMIT " . (int) $limit,
            ['%' . $needle . '%']
        );
    }

    public function countActive(): int
    {
        return (int) Db::value("SELECT COUNT(*) FROM users WHERE status = 'active'");
    }

    public function countNewSince(int $days): int
    {
        return (int) Db::value(
            'SELECT COUNT(*) FROM users WHERE created_at >= NOW() - INTERVAL ? DAY',
            [$days]
        );
    }

    /**
     * Public so callers that need to key on the same identity as a lookup
     * (e.g. AuthController's login rate-limit bucket) can normalize
     * identically — otherwise "Test@x.com" and "test@x.com" would land in
     * different buckets while still resolving to the same row here.
     */
    public static function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }
}
