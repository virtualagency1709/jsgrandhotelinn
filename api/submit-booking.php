<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['ok' => false, 'message' => 'Method not allowed.'], 405);
}

if (!verify_csrf($_POST['csrf_token'] ?? null)) {
    json_response(['ok' => false, 'message' => 'Your session expired. Please refresh the page and try again.'], 403);
}

$guestName    = clean_str($_POST['guest_name'] ?? '', 120);
$mobile       = clean_str($_POST['mobile'] ?? '', 25);
$email        = clean_str($_POST['email'] ?? '', 150);
$checkIn      = clean_str($_POST['check_in_date'] ?? '', 20);
$checkOut     = clean_str($_POST['check_out_date'] ?? '', 20);
$adults       = max(1, min(20, (int) ($_POST['adults'] ?? 1)));
$children     = max(0, min(20, (int) ($_POST['children'] ?? 0)));
$roomCategory = clean_str($_POST['room_category'] ?? '', 80);
$numRooms     = max(1, min(20, (int) ($_POST['num_rooms'] ?? 1)));
$specialReq   = clean_str($_POST['special_requirements'] ?? '', 1000);
$source       = clean_str($_POST['source'] ?? 'website', 40);

$errors = [];

if (mb_strlen($guestName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!validate_mobile($mobile)) {
    $errors[] = 'Please enter a valid 10-15 digit mobile number.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
}
if (!is_valid_date($checkIn) || !is_valid_date($checkOut)) {
    $errors[] = 'Please select valid check-in and check-out dates.';
} else {
    $today = date('Y-m-d');
    if ($checkIn < $today) {
        $errors[] = 'Check-in date cannot be in the past.';
    }
    if ($checkOut <= $checkIn) {
        $errors[] = 'Check-out date must be after the check-in date.';
    }
}

$allowedCategories = ['AC Rooms', 'Non-AC Rooms', 'Deluxe Rooms', 'Family Rooms'];
if (!in_array($roomCategory, $allowedCategories, true)) {
    $errors[] = 'Please select a valid room category.';
}

if (!empty($errors)) {
    json_response(['ok' => false, 'message' => implode(' ', $errors)], 422);
}

$pdo = get_pdo();

// Match room_id if active room exists for the category
$roomStmt = $pdo->prepare('SELECT id FROM rooms WHERE category = :cat AND is_active = 1 ORDER BY id ASC LIMIT 1');
$roomStmt->execute([':cat' => $roomCategory]);
$roomRow = $roomStmt->fetch();
$roomId = $roomRow ? (int) $roomRow['id'] : null;

// Generate unique enquiry code
$enquiryCode = generate_unique_code('JSG');
for ($i = 0; $i < 5; $i++) {
    $chk = $pdo->prepare('SELECT id FROM bookings WHERE enquiry_code = :code LIMIT 1');
    $chk->execute([':code' => $enquiryCode]);
    if (!$chk->fetch()) {
        break;
    }
    $enquiryCode = generate_unique_code('JSG');
}

$ipAddress = clean_str($_SERVER['REMOTE_ADDR'] ?? '', 45);

$insert = $pdo->prepare(
    'INSERT INTO bookings
     (enquiry_code, guest_name, mobile, email, check_in_date, check_out_date, adults, children, room_id, room_category, num_rooms, special_requirements, status, source, ip_address)
     VALUES
     (:code, :name, :mobile, :email, :checkin, :checkout, :adults, :children, :room_id, :cat, :num_rooms, :req, "New", :source, :ip)'
);

$insert->execute([
    ':code'      => $enquiryCode,
    ':name'      => $guestName,
    ':mobile'    => $mobile,
    ':email'     => $email !== '' ? $email : null,
    ':checkin'   => $checkIn,
    ':checkout'  => $checkOut,
    ':adults'    => $adults,
    ':children'  => $children,
    ':room_id'   => $roomId,
    ':cat'       => $roomCategory,
    ':num_rooms' => $numRooms,
    ':req'       => $specialReq !== '' ? $specialReq : null,
    ':source'    => $source,
    ':ip'        => $ipAddress,
]);

// Notify hotel admin via email (safe fallback if mail() unavailable)
$mailBody = "New Room Booking Enquiry Received - {$enquiryCode}\n\n"
    . "Guest Name: {$guestName}\n"
    . "Mobile: {$mobile}\n"
    . "Email: " . ($email ?: 'Not provided') . "\n"
    . "Check-in: {$checkIn}\n"
    . "Check-out: {$checkOut}\n"
    . "Room Category: {$roomCategory} ({$numRooms} room(s))\n"
    . "Guests: {$adults} Adult(s), {$children} Child(ren)\n"
    . "Special Requirements: " . ($specialReq ?: 'None') . "\n\n"
    . "Status: New (Awaiting hotel confirmation)\n";

notify_admin_new_enquiry("[JS Grand Inn] New Booking Enquiry {$enquiryCode}", $mailBody);

$guestsSummary = "{$adults} Adult(s)" . ($children > 0 ? ", {$children} Child(ren)" : '');
$waMsg = build_whatsapp_booking_message([
    'name'      => $guestName,
    'check_in'  => $checkIn,
    'check_out' => $checkOut,
    'room_type' => "{$roomCategory} ({$numRooms} room" . ($numRooms > 1 ? 's' : '') . ")",
    'guests'    => $guestsSummary,
]) . "\n\nEnquiry Reference: {$enquiryCode}";

json_response([
    'ok'           => true,
    'enquiry_code' => $enquiryCode,
    'whatsapp_url' => whatsapp_url($waMsg),
    'message'      => 'Thank you! Your room availability enquiry has been submitted to our front desk. Please note this is an enquiry and not a confirmed reservation until our team confirms availability with you.',
]);
