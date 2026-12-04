<?php
namespace App\Core;

class Mailer
{
    public static function isEnabled(): bool
    {
        return (bool) ks_config('app', 'mail.enabled', false);
    }

    public static function send(string $toEmail, string $subject, string $htmlBody): bool
    {
        if (!self::isEnabled()) {
            return false;
        }

        $fromAddress = (string) ks_config('app', 'mail.from_address', 'noreply@kerjasela.local');
        $fromName = (string) ks_config('app', 'mail.from_name', 'KerjaSela');

        $headers = [
            'MIME-Version: 1.0',
            'Content-type: text/html; charset=UTF-8',
            'From: ' . $fromName . ' <' . $fromAddress . '>',
        ];

        $sent = @mail($toEmail, $subject, $htmlBody, implode("\r\n", $headers));
        if (!$sent) {
            ks_log_error('Failed sending email', ['to' => $toEmail, 'subject' => $subject]);
        }
        return $sent;
    }
}
