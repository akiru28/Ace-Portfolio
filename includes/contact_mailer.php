<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function sendContactNotification(PDO $pdo, string $senderName, string $senderEmail, string $message): void
{
    $configuredRecipient = trim((string) (getenv('CONTACT_TO_EMAIL') ?: ''));
    $recipient = $configuredRecipient !== ''
        ? $configuredRecipient
        : trim((string) $pdo->query('SELECT email FROM personal_info WHERE id = 1')->fetchColumn());
    if (filter_var($recipient, FILTER_VALIDATE_EMAIL) === false) {
        throw new RuntimeException('The contact notification recipient email is invalid or missing.');
    }

    $fromName = trim((string) (getenv('SMTP_FROM_NAME') ?: 'Portfolio Contact'));
    $senderName = preg_replace('/[\r\n]+/', ' ', $senderName) ?? '';
    $safeName = htmlspecialchars($senderName, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeEmail = htmlspecialchars($senderEmail, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'));
    $htmlBody = '<h2>New portfolio contact message</h2>'
        . '<p><strong>Name:</strong> ' . $safeName . '</p>'
        . '<p><strong>Email:</strong> ' . $safeEmail . '</p>'
        . '<p><strong>Message:</strong><br>' . $safeMessage . '</p>';
    $textBody = "New portfolio contact message\n\n"
        . "Name: {$senderName}\nEmail: {$senderEmail}\n\nMessage:\n{$message}";

    $resendApiKey = trim((string) (getenv('RESEND_API_KEY') ?: ''));
    if ($resendApiKey !== '') {
        sendContactNotificationViaResend(
            $resendApiKey,
            trim((string) (getenv('RESEND_FROM_EMAIL') ?: '')),
            $fromName,
            $recipient,
            $senderEmail,
            $htmlBody,
            $textBody
        );
        return;
    }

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

    $fromEmail = trim((string) (getenv('SMTP_FROM_EMAIL') ?: $username));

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
    $mailer->Body = $htmlBody;
    $mailer->AltBody = $textBody;

    $mailer->send();
}

function sendContactNotificationViaResend(
    string $apiKey,
    string $fromEmail,
    string $fromName,
    string $recipient,
    string $replyTo,
    string $htmlBody,
    string $textBody
): void {
    if (filter_var($fromEmail, FILTER_VALIDATE_EMAIL) === false) {
        throw new RuntimeException('RESEND_FROM_EMAIL must be a valid verified sender address.');
    }
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required to send email through Resend.');
    }

    $payload = json_encode([
        'from' => $fromName . ' <' . $fromEmail . '>',
        'to' => [$recipient],
        'reply_to' => [$replyTo],
        'subject' => 'New portfolio contact message',
        'html' => $htmlBody,
        'text' => $textBody,
    ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

    $handle = curl_init('https://api.resend.com/emails');
    if ($handle === false) {
        throw new RuntimeException('Unable to initialize the Resend email request.');
    }

    try {
        if (!curl_setopt_array($handle, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json',
            ],
        ])) {
            throw new RuntimeException('Unable to configure the Resend email request.');
        }

        $response = curl_exec($handle);
        if ($response === false) {
            $error = curl_error($handle);
            throw new RuntimeException('Resend API request failed: ' . ($error !== '' ? $error : 'unknown cURL error'));
        }

        $statusCode = (int) curl_getinfo($handle, CURLINFO_RESPONSE_CODE);
    } finally {
        curl_close($handle);
    }

    if ($statusCode < 200 || $statusCode >= 300) {
        $responseData = json_decode($response, true);
        $errorMessage = is_array($responseData)
            ? ($responseData['message'] ?? $responseData['error'] ?? '')
            : '';
        $errorMessage = is_string($errorMessage) ? trim($errorMessage) : '';
        throw new RuntimeException(
            'Resend API returned HTTP ' . $statusCode
            . ($errorMessage !== '' ? ': ' . $errorMessage : '.')
        );
    }
}
