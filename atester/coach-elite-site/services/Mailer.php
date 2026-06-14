<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

final class Mailer
{
    /**
     * Envoi mail simple via mail() (OK pour démo/portfolio).
     * Pour prod: remplace par PHPMailer + SMTP.
     */
    public static function send(string $to, string $subject, string $html): bool
    {
        $headers = [];
        $headers[] = 'MIME-Version: 1.0';
        $headers[] = 'Content-type: text/html; charset=utf-8';
        $headers[] = 'From: ' . MAIL_FROM_NAME . ' <' . MAIL_FROM_EMAIL . '>';

        return mail($to, $subject, $html, implode("\r\n", $headers));
    }
}
