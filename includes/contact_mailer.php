<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function sendContactNotification(PDO $pdo, string $senderName, string $senderEmail, string $message): void
{
    $host = trim((string) (getenv('SMTP_HOST') ?: ''));
    $username = trim((string) (getenv('SMTP_USERNAME') ?: ''));
    $password = (string) (getenv('SMTP_PASSWORD') ?: '');
    if (strcasecmp($host, 'smtp.gmail.com') === 0) {
        $password = str_replace(' ', '', $password);
    }
    $port = filter_var(getenv('SMTP_PORT') ?: '587', FILTER_VALIDATE_INT);
    $encryption = strtolower(trim((string) (getenv('SMTP_ENCRYPTION') ?: 'tls')));

    if ($host === '' || $username === '' || $password === '' || $port === false || $port < 1 || $port > 65535) {
        throw new RuntimeException('SMTP configuration is incomplete.');
    }

    $autoload = dirname(__DIR__) . '/vendor/autoload.php';
    if (!is_file($autoload)) {
        throw new RuntimeException('Composer dependencies are missing; run composer install.');
    }
    require_once $autoload;

    $secureMode = match ($encryption) {
        'tls' => PHPMailer::ENCRYPTION_STARTTLS,
        'ssl' => PHPMailer::ENCRYPTION_SMTPS,
        default => throw new RuntimeException('SMTP_ENCRYPTION must be tls or ssl.'),
    };

    $configuredRecipient = trim((string) (getenv('CONTACT_TO_EMAIL') ?: ''));
    $recipient = $configuredRecipient !== ''
        ? $configuredRecipient
        : trim((string) $pdo->query('SELECT email FROM personal_info WHERE id = 1')->fetchColumn());
    if (filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
        throw new RuntimeException('The contact notification recipient email is invalid or missing.');
    }

    $fromEmail = trim((string) (getenv('SMTP_FROM_EMAIL') ?: $username));
    $fromName = trim((string) (getenv('SMTP_FROM_NAME') ?: 'Portfolio Contact'));
    $senderName = preg_replace('/[\r\n]+/', ' ', $senderName) ?? '';

    $mailer = new PHPMailer(true);
    $mailer->isSMTP();
    $mailer->Host = $host;
    $mailer->SMTPAuth = true;
    $mailer->Username = $username;
    $mailer->Password = $password;
    $mailer->Port = $port;
    $mailer->SMTPSecure = $secureMode;
    $mailer->CharSet = PHPMailer::CHARSET_UTF8;
    $mailer->setFrom($fromEmail, $fromName);
    $mailer->addAddress($recipient);
    $mailer->addReplyTo($senderEmail, $senderName);
    $mailer->isHTML(true);
    $mailer->Subject = 'New portfolio contact message';

    $safeName = htmlspecialchars($senderName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeEmail = htmlspecialchars($senderEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    $mailer->Body = '<h2>New portfolio contact message</h2>'
        . '<p><strong>Name:</strong> ' . $safeName . '</p>'
        . '<p><strong>Email:</strong> ' . $safeEmail . '</p>'
        . '<p><strong>Message:</strong><br>' . $safeMessage . '</p>';
    $mailer->AltBody = "New portfolio contact message\n\n"
        . "Name: {$senderName}\nEmail: {$senderEmail}\n\nMessage:\n{$message}";

    $mailer->send();
}
