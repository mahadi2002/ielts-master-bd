<?php
declare(strict_types=1);

namespace App\Services;

use App\Core\Logger;

/**
 * Best-effort outbound email. Uses PHP's mail() rather than pulling in an
 * SMTP library — every cPanel host this is meant to run on already has a
 * working local MTA wired up for it. If SUPPORT_EMAIL is blank, or mail()
 * fails, this quietly no-ops: a notification failing must never take the
 * contact form (or anything else) down with it. The admin inbox is the
 * actual source of truth; email is just a heads-up.
 */
final class Notifier
{
    public static function contactReceived(int $messageId, string $name, string $preview): void
    {
        $to = (string) config('app.support_email', '');
        if ($to === '') {
            return;
        }

        $subject = (string) config('app.name') . ' — নতুন Contact Message #' . $messageId;
        $body    = "নাম: {$name}\n\n{$preview}\n\nদেখুন: " . (string) config('app.url') . '/admin/contact/' . $messageId;
        $headers = 'From: no-reply@' . self::domain() . "\r\nContent-Type: text/plain; charset=UTF-8";

        try {
            if (!@mail($to, $subject, $body, $headers)) {
                Logger::warning('notifier.mail_failed', ['to' => $to, 'message_id' => $messageId]);
            }
        } catch (\Throwable $e) {
            Logger::warning('notifier.mail_exception', ['error' => $e->getMessage()]);
        }
    }

    /**
     * The forgot-password link. Best-effort like every other Notifier method
     * here — if mail() fails, the request still returns the same generic
     * "if that email exists, a link was sent" response either way, so a
     * failed send never leaks whether the address was registered.
     */
    public static function passwordReset(string $toEmail, string $resetUrl): bool
    {
        $subject = (string) config('app.name') . ' — Password Reset';
        $body    = "একটি Password Reset অনুরোধ পাওয়া গেছে।\n\n"
                 . "নতুন Password সেট করতে এই লিংকে যান (৩০ মিনিটের জন্য কার্যকর):\n{$resetUrl}\n\n"
                 . "আপনি যদি এই অনুরোধ না করে থাকেন, এই মেইলটি উপেক্ষা করুন।";
        $headers = 'From: no-reply@' . self::domain() . "\r\nContent-Type: text/plain; charset=UTF-8";

        try {
            $sent = @mail($toEmail, $subject, $body, $headers);
            if (!$sent) {
                Logger::warning('notifier.mail_failed', ['context' => 'password_reset']);
            }
            return $sent;
        } catch (\Throwable $e) {
            Logger::warning('notifier.mail_exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    private static function domain(): string
    {
        $host = parse_url((string) config('app.url'), PHP_URL_HOST);
        return is_string($host) && $host !== '' ? $host : 'localhost';
    }
}
