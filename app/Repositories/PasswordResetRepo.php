<?php
declare(strict_types=1);

namespace App\Repositories;

use App\Core\Db;

/**
 * password_resets — one-time tokens for the forgot-password flow.
 * Selector/verifier split: `selector` is an indexed lookup key, mailed as
 * part of the link but useless on its own; `verifier_hash` is checked with
 * password_verify() only after a live row for that selector is found.
 */
final class PasswordResetRepo
{
    public function create(int $userId, string $selector, string $verifierHash, int $ttlSeconds, ?string $ipHash): int
    {
        // Only one live reset per user at a time — an earlier unused request
        // is invalidated the moment a new one is issued.
        Db::exec('UPDATE password_resets SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$userId]);

        return Db::insert(
            'INSERT INTO password_resets (user_id, selector, verifier_hash, ip_hash, expires_at)
             VALUES (?, ?, ?, ?, NOW() + INTERVAL ? SECOND)',
            [$userId, $selector, $verifierHash, $ipHash, $ttlSeconds]
        );
    }

    /** The live (unused, unexpired) row for a selector, or null. */
    public function findLiveBySelector(string $selector): ?array
    {
        return Db::first(
            'SELECT id, user_id, verifier_hash FROM password_resets
              WHERE selector = ? AND used_at IS NULL AND expires_at > NOW()',
            [$selector]
        );
    }

    public function markUsed(int $id): void
    {
        Db::exec('UPDATE password_resets SET used_at = NOW() WHERE id = ?', [$id]);
    }
}
