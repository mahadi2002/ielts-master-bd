<?php
declare(strict_types=1);

/**
 * Seeds one admin account and one plain demo user so the app can be
 * exercised immediately after a fresh install. Both sign in the same way —
 * /login with email + password — the admin account differs only by its
 * `role` column (and enrolls in TOTP on first login).
 *
 * Change both accounts (or delete them) before any real deployment.
 */

use App\Core\Db;

function seedUser(string $email, string $password, string $role): void
{
    $userId = Db::value('SELECT id FROM users WHERE email = ?', [$email]);

    if ($userId !== null) {
        return;
    }

    $userId = Db::insert(
        "INSERT INTO users (email, password_hash, target_band, role, status, created_at)
         VALUES (?, ?, 7.0, ?, 'active', NOW())",
        [$email, password_hash($password, PASSWORD_DEFAULT), $role]
    );

    Db::insert(
        'INSERT INTO streaks (user_id, current_streak, longest_streak, freezes_available, freezes_reset_at)
         VALUES (?, 0, 0, 1, CURRENT_DATE + INTERVAL 7 DAY)',
        [$userId]
    );

    out('  ' . ucfirst($role) . ' account: ' . $email . ' / ' . $password);
}

seedUser('admin@shobdobeej.test', 'ChangeMe123!', 'admin');
seedUser('demo@shobdobeej.test', 'ChangeMe123!', 'user');
