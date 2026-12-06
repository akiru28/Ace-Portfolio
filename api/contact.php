<?php
declare(strict_types=1);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/../includes/contact_mailer.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonError(405, 'Method not allowed. Use POST.');
}

try {
    $input = getJsonBody();

    foreach (['name', 'email', 'message'] as $field) {
        if (!isset($input[$field]) || !is_string($input[$field])) {
            jsonError(400, 'Please provide a name, valid email, and message.');
        }
    }

    $name    = sanitize($input['name']);
    $email   = trim($input['email']);
    $message = sanitize($input['message']);

    if (strlen($name) < 2 || strlen($name) > 100) {
        jsonError(400, 'Name must be between 2 and 100 characters.', ['name' => 'Invalid name length']);
    }
    if (strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        jsonError(400, 'Valid email is required.', ['email' => 'Valid email is required']);
    }
    if (strlen($message) < 10 || strlen($message) > 5000) {
        jsonError(400, 'Message must be between 10 and 5000 characters.', ['message' => 'Invalid message length']);
    }

    $pdo = database();
    $statement = $pdo->prepare(
        'INSERT INTO contact_messages (name, email, message) VALUES (:name, :email, :message)'
    );
    $statement->execute([
        'name' => $name,
        'email' => $email,
        'message' => $message,
    ]);

    try {
        sendContactNotification($pdo, $name, $email, $message);
    } catch (Throwable $mailError) {
        error_log('Contact notification error: ' . $mailError->getMessage());
        jsonSuccess(
            ['emailSent' => false],
            'Your message was saved, but the email notification could not be sent. Please contact the portfolio owner directly if needed.'
        );
    }

    jsonSuccess(['emailSent' => true], 'Message sent. I will get back to you soon.');
} catch (Throwable $e) {
    error_log('Contact API error: ' . $e->getMessage());
    jsonError(500, 'Unable to save your message right now.');
}