<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Your session expired. Please refresh the page and try again.'], 403);
}

$name    = clean_str($_POST['name'] ?? '', 120);
$mobile  = clean_str($_POST['mobile'] ?? '', 25);
$email   = clean_str($_POST['email'] ?? '', 150);
$subject = clean_str($_POST['subject'] ?? '', 180);
$message = clean_str($_POST['message'] ?? '', 2000);

$errors = [];
if (mb_strlen($name) < 2) {
    $errors[] = 'Please enter your name.';
}
if (!validate_mobile($mobile)) {
    $errors[] = 'Please enter a valid mobile number.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (mb_strlen($subject) < 2) {
    $errors[] = 'Please enter a subject.';
}
if (mb_strlen($message) < 5) {
    $errors[] = 'Please enter your message.';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'message' => implode(' ', $errors)], 422);
}

$pdo = get_pdo();
$stmt = $pdo->prepare(
    'INSERT INTO contact_enquiries (name, mobile, email, subject, message, status, ip_address)
     VALUES (:name, :mobile, :email, :subject, :message, "New", :ip)'
);
$stmt->execute([
    ':name'    => $name,
    ':mobile'  => $mobile,
    ':email'   => $email !== '' ? $email : null,
    ':subject' => $subject,
    ':message' => $message,
    ':ip'      => clean_str($_SERVER['REMOTE_ADDR'] ?? '', 45),
]);

$mailBody = "New Contact Message\n\n"
    . "Name: {$name}\n"
    . "Mobile: {$mobile}\n"
    . "Email: " . ($email ?: 'Not provided') . "\n"
    . "Subject: {$subject}\n\n"
    . "Message:\n{$message}\n";

notify_admin_new_enquiry("[JS Grand Inn] Contact Enquiry: {$subject}", $mailBody);

json_response([
    'ok'      => true,
    'message' => 'Thank you for contacting JS Grand Inn. Our front desk team will get back to you shortly.',
]);
