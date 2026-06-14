<?php
declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/Message.php';

final class ContactController
{
    public static function handle(): void
    {
        if (!is_post()) return;

        csrf_verify();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));

        if ($name === '' || $email === '' || $subject === '' || $message === '') {
            flash_set('error', 'Merci de remplir tous les champs.');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash_set('error', 'Email invalide.');
            return;
        }

        Message::create([
            'name' => $name,
            'email' => $email,
            'subject' => $subject,
            'message' => $message,
        ]);

        flash_set('success', 'Message envoyé. Je te réponds rapidement.');
        redirect(base_url('contact.php'));
    }
}
