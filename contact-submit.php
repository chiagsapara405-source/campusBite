<?php
/**
 * CampusBite Contact Form Handler
 *
 * Validates form input, checks CSRF + spam/duplicate protection,
 * and sends email to the administrator using PHPMailer + Gmail SMTP.
 */
declare(strict_types=1);

session_start();
header('Content-Type: application/json; charset=utf-8');

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as PHPMailerException;

function jsonResponse(int $statusCode, array $payload): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(405, [
        'success' => false,
        'message' => 'Method not allowed.',
    ]);
}

// 1. Verify CSRF token
$submittedToken = (string) ($_POST['csrf_token'] ?? '');
$sessionToken   = (string) ($_SESSION['contact_csrf'] ?? '');
if ($submittedToken === '' || $sessionToken === '' || !hash_equals($sessionToken, $submittedToken)) {
    jsonResponse(403, [
        'success' => false,
        'message' => 'Your session expired. Please refresh the page and try again.',
    ]);
}

// 2. Basic spam protection: hidden honeypot field must stay empty
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    jsonResponse(400, [
        'success' => false,
        'message' => 'Unable to process your request.',
    ]);
}

// 3. Collect and sanitize inputs
$name    = trim(str_replace(["\r", "\n"], ' ', (string) ($_POST['name'] ?? '')));
$email   = trim(str_replace(["\r", "\n"], '', (string) ($_POST['email'] ?? '')));
$subject = trim((string) ($_POST['subject'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$allowedSubjects = ['General', 'Food', 'Order', 'Payment', 'Feedback', 'Other'];
$errors = [];

if (mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    $errors['name'] = 'Please enter your full name (2–100 characters).';
}

if ($email === '' || mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}

if (!in_array($subject, $allowedSubjects, true)) {
    $errors['subject'] = 'Please choose a valid subject.';
}

if (mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
    $errors['message'] = 'Please write a message between 10 and 2000 characters.';
}

if ($errors !== []) {
    jsonResponse(422, [
        'success' => false,
        'message' => 'Please fix the highlighted fields and try again.',
        'errors'  => $errors,
    ]);
}

// 4. Prevent duplicate submissions & rapid spam
$now = time();
$lastSentAt = (int) ($_SESSION['contact_last_sent_at'] ?? 0);
if ($lastSentAt > 0 && ($now - $lastSentAt) < 30) {
    $wait = 30 - ($now - $lastSentAt);
    jsonResponse(429, [
        'success' => false,
        'message' => "Please wait {$wait} seconds before sending another message.",
    ]);
}

$submissionHash = hash('sha256', strtolower($email) . '|' . $subject . '|' . $message);
if (isset($_SESSION['contact_last_hash']) && hash_equals((string) $_SESSION['contact_last_hash'], $submissionHash)) {
    jsonResponse(429, [
        'success' => false,
        'message' => 'This message was already sent. Thank you for reaching out!',
    ]);
}

// 5. Load SMTP configuration
$mailConfigPath = __DIR__ . '/config/mail.php';
if (!is_file($mailConfigPath)) {
    error_log('CampusBite contact error: config/mail.php is missing.');
    jsonResponse(500, [
        'success' => false,
        'message' => 'Email service is not configured yet. Please try again later.',
    ]);
}

$mailConfig = require $mailConfigPath;
$smtpUser   = trim((string) ($mailConfig['smtp_username'] ?? ''));
$smtpPass   = trim((string) ($mailConfig['smtp_app_password'] ?? ''));
$adminEmail = trim((string) ($mailConfig['admin_email'] ?? ''));

if (
    $smtpUser === '' ||
    $smtpPass === '' ||
    $adminEmail === '' ||
    str_contains($smtpUser, 'your-gmail@') ||
    str_contains($smtpPass, 'your-16-char')
) {
    error_log('CampusBite contact error: Gmail SMTP credentials in config/mail.php are still placeholders.');
    jsonResponse(500, [
        'success' => false,
        'message' => 'Gmail SMTP is not configured yet. Please update config/mail.php with your Gmail App Password.',
    ]);
}

// 6. Send email via PHPMailer
require_once __DIR__ . '/lib/PHPMailer/src/Exception.php';
require_once __DIR__ . '/lib/PHPMailer/src/PHPMailer.php';
require_once __DIR__ . '/lib/PHPMailer/src/SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = (string) ($mailConfig['smtp_host'] ?? 'smtp.gmail.com');
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpUser;
    $mail->Password   = $smtpPass;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = (int) ($mailConfig['smtp_port'] ?? 587);
    $mail->CharSet    = 'UTF-8';

    $fromEmail = trim((string) ($mailConfig['from_email'] ?? $smtpUser));
    $fromName  = trim((string) ($mailConfig['from_name'] ?? 'CampusBite Contact'));
    $adminName = trim((string) ($mailConfig['admin_name'] ?? 'CampusBite Admin'));

    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($adminEmail, $adminName);
    $mail->addReplyTo($email, $name);

    $mail->isHTML(true);
    $mail->Subject = "[CampusBite Contact] {$subject} — {$name}";

    $safeName    = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $safeEmail   = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $safeSubject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');
    $safeMessage = nl2br(htmlspecialchars($message, ENT_QUOTES, 'UTF-8'));

    $mail->Body = <<<HTML
<div style="font-family: Arial, sans-serif; max-width: 600px; margin: 0 auto; color: #201A15; background: #FFF7ED; padding: 24px; border-radius: 16px;">
  <h2 style="margin: 0 0 12px; color: #EA580C;">New CampusBite Contact Message</h2>
  <p style="margin: 0 0 16px; font-size: 14px; color: #57534E;">A visitor submitted the contact form on CampusBite.</p>
  <table style="width: 100%; border-collapse: collapse; background: #FFFFFF; border-radius: 12px; overflow: hidden;">
    <tr>
      <td style="padding: 12px 16px; font-weight: bold; width: 120px; border-bottom: 1px solid #F5F5F4;">Name</td>
      <td style="padding: 12px 16px; border-bottom: 1px solid #F5F5F4;">{$safeName}</td>
    </tr>
    <tr>
      <td style="padding: 12px 16px; font-weight: bold; border-bottom: 1px solid #F5F5F4;">Email</td>
      <td style="padding: 12px 16px; border-bottom: 1px solid #F5F5F4;">{$safeEmail}</td>
    </tr>
    <tr>
      <td style="padding: 12px 16px; font-weight: bold; border-bottom: 1px solid #F5F5F4;">Subject</td>
      <td style="padding: 12px 16px; border-bottom: 1px solid #F5F5F4;">{$safeSubject}</td>
    </tr>
    <tr>
      <td style="padding: 12px 16px; font-weight: bold; vertical-align: top;">Message</td>
      <td style="padding: 12px 16px; line-height: 1.6;">{$safeMessage}</td>
    </tr>
  </table>
</div>
HTML;

    $mail->AltBody = "New CampusBite Contact Message\n\n"
        . "Name: {$name}\n"
        . "Email: {$email}\n"
        . "Subject: {$subject}\n\n"
        . "Message:\n{$message}\n";

    $mail->send();

    $_SESSION['contact_last_sent_at'] = $now;
    $_SESSION['contact_last_hash']    = $submissionHash;

    jsonResponse(200, [
        'success' => true,
        'message' => 'Message Sent Successfully!',
    ]);
} catch (PHPMailerException $e) {
    error_log('CampusBite PHPMailer error: ' . $mail->ErrorInfo . ' | ' . $e->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'We could not send your message right now. Please check your connection or try again shortly.',
    ]);
} catch (Throwable $e) {
    error_log('CampusBite contact unexpected error: ' . $e->getMessage());
    jsonResponse(500, [
        'success' => false,
        'message' => 'An unexpected error occurred. Please try again later.',
    ]);
}
