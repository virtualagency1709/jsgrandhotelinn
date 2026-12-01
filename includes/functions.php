<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/database.php';

/**
 * HTML-escape output safely.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build an application URL relative to site root.
 */
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_PATH . '/' . $clean;
}

/**
 * Build a full canonical absolute URL.
 */
function full_url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return rtrim(SITE_URL, '/') . ($clean !== '' ? '/' . $clean : '/');
}

/**
 * Build asset or uploaded image URL safely.
 */
function asset_url(string $path): string
{
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url(ltrim($path, '/'));
}

/**
 * SEO-friendly room detail URL (works with .htaccess rewrite and fallback query param).
 */
function room_url(string $slug): string
{
    return url('room-details.php?slug=' . rawurlencode($slug));
}

/**
 * Clean a single-line or multi-line string.
 */
function clean_str(?string $input, int $maxLength = 500): string
{
    $str = trim((string) $input);
    $str = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $str) ?? '';
    if (mb_strlen($str) > $maxLength) {
        $str = mb_substr($str, 0, $maxLength);
    }
    return $str;
}

/**
 * Validate phone/mobile number (supports Indian +91 and international 10-15 digit numbers).
 */
function validate_mobile(string $mobile): bool
{
    $digits = preg_replace('/\D+/', '', $mobile) ?? '';
    if (strlen($digits) === 10) {
        return (bool) preg_match('/^[6-9]\d{9}$/', $digits);
    }
    if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
        return (bool) preg_match('/^91[6-9]\d{9}$/', $digits);
    }
    return strlen($digits) >= 10 && strlen($digits) <= 15;
}

/**
 * Format WhatsApp number digits only.
 */
function whatsapp_digits(?string $raw): string
{
    $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';
    if (strlen($digits) === 10) {
        $digits = '91' . $digits;
    }
    return $digits !== '' ? $digits : '918434343410';
}

/**
 * Build WhatsApp chat link with optional pre-filled message.
 */
function whatsapp_url(string $message = '', ?string $customNumber = null): string
{
    $number = whatsapp_digits($customNumber ?? setting('whatsapp_number', '919800000000'));
    $base = 'https://wa.me/' . $number;
    if ($message !== '') {
        return $base . '?text=' . rawurlencode($message);
    }
    return $base;
}

/**
 * Build standard room booking WhatsApp message matching hotel template.
 */
function build_whatsapp_booking_message(array $data = []): string
{
    $name = $data['name'] ?? '';
    $checkIn = $data['check_in'] ?? '';
    $checkOut = $data['check_out'] ?? '';
    $roomType = $data['room_type'] ?? '';
    $guests = $data['guests'] ?? '';

    return "Hello JS Grand Inn,\n\n"
        . "I would like to enquire about room availability.\n\n"
        . "Name: {$name}\n"
        . "Check-in: {$checkIn}\n"
        . "Check-out: {$checkOut}\n"
        . "Room Type: {$roomType}\n"
        . "Number of Guests: {$guests}\n\n"
        . "Please share availability and pricing.";
}

/**
 * Fetch all hotel settings once per request.
 */
function get_settings(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }

    $defaults = [
        'hotel_name'            => 'Hotel JS Grand Inn',
        'hotel_tagline'         => 'Your Comfort, Our Priority',
        'hero_heading'          => 'Welcome to JS Grand Inn – Your Comfort, Our Priority',
        'hero_subheading'       => 'Experience comfortable AC & Non-AC accommodation, delicious dining and exceptional hospitality near Gol Chowk, Rukmani Vihar, Vrindavan.',
        'intro_title'           => 'Warm Hospitality & Peaceful Comfort in Vrindavan',
        'intro_description'     => 'Located at S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan (281121), Hotel JS Grand Inn welcomes pilgrims, families, and travellers with spotless AC & Non-AC rooms, hygienic bathrooms with geyser hot water, 24/7 front desk support, and freshly prepared in-house meals.',
        'phone_primary'         => '+91 84343 43410',
        'phone_secondary'       => '+91 92586 50665',
        'whatsapp_number'       => '918434343410',
        'email_primary'         => 'info@jsgrandinn.example',
        'admin_notify_email'    => 'reservations@jsgrandinn.example',
        'hotel_address'         => 'S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121',
        'city_region'           => 'Vrindavan',
        'postal_code'           => '281121',
        'check_in_time'         => '12:00 PM',
        'check_out_time'        => '11:00 AM',
        'price_currency_symbol' => '₹',
        'google_maps_embed'     => 'https://www.google.com/maps?q=Rukmani+Vihar+Gol+Chowk+Vrindavan+281121&output=embed',
        'google_maps_link'      => 'https://maps.google.com/?q=S-2/89+Rukmani+Vihar+Near+Gol+Chowk+Vrindavan+281121',
        'facebook_url'          => '',
        'instagram_url'         => '',
        'twitter_url'           => '',
        'youtube_url'           => '',
        'ga4_measurement_id'    => '',
        'gsc_verification_code' => '',
        'testimonials_json'     => '[]',
    ];

    try {
        $pdo = get_pdo();
        $stmt = $pdo->query('SELECT setting_key, setting_value FROM hotel_settings');
        foreach ($stmt->fetchAll() as $row) {
            $defaults[$row['setting_key']] = (string) ($row['setting_value'] ?? '');
        }
    } catch (Throwable $e) {
        error_log('Settings fetch failed: ' . $e->getMessage());
    }

    $cache = $defaults;
    return $cache;
}

/**
 * Retrieve a single setting value.
 */
function setting(string $key, string $fallback = ''): string
{
    $all = get_settings();
    return $all[$key] ?? $fallback;
}

/**
 * Update or insert a setting value.
 */
function upsert_setting(string $key, string $value, string $group = 'general'): void
{
    $pdo = get_pdo();
    $chk = $pdo->prepare('SELECT setting_key FROM hotel_settings WHERE setting_key = :k LIMIT 1');
    $chk->execute([':k' => $key]);
    if ($chk->fetch()) {
        $stmt = $pdo->prepare('UPDATE hotel_settings SET setting_value = :v WHERE setting_key = :k');
        $stmt->execute([':k' => $key, ':v' => $value]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO hotel_settings (setting_key, setting_value, setting_group) VALUES (:k, :v, :g)');
        $stmt->execute([':k' => $key, ':v' => $value, ':g' => $group]);
    }
}

/**
 * Format currency price cleanly.
 */
function format_price(float|int|string $amount): string
{
    $symbol = setting('price_currency_symbol', '₹');
    return $symbol . number_format((float) $amount, 0);
}

/**
 * Generate or return current session CSRF token.
 */
function csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render hidden CSRF input field.
 */
function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

/**
 * Verify submitted CSRF token.
 */
function verify_csrf(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Store a one-time flash message in session.
 */
function set_flash(string $type, string $message): void
{
    $_SESSION['flash_messages'][] = [
        'type'    => $type,
        'message' => $message,
    ];
}

/**
 * Pop and return all flash messages.
 */
function get_flashes(): array
{
    $messages = $_SESSION['flash_messages'] ?? [];
    unset($_SESSION['flash_messages']);
    return $messages;
}

/**
 * Generate unique human-readable code (e.g., JSG-20261201-4821).
 */
function generate_unique_code(string $prefix = 'JSG'): string
{
    return sprintf('%s-%s-%04d', $prefix, date('Ymd'), random_int(1000, 9999));
}

/**
 * Validate YYYY-MM-DD date string.
 */
function is_valid_date(string $date): bool
{
    $dt = DateTimeImmutable::createFromFormat('Y-m-d', $date);
    return $dt !== false && $dt->format('Y-m-d') === $date;
}

/**
 * Generate URL-safe slug.
 */
function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

/**
 * Confirmed JS Grand Inn hotel facilities (only confirmed items).
 */
function get_confirmed_facilities(): array
{
    return [
        ['title' => '24/7 Guest Support',       'icon' => 'fa-solid fa-headset',         'desc' => 'Round-the-clock assistance for check-in, local travel guidance, and guest needs.'],
        ['title' => 'AC & Non-AC Accommodation', 'icon' => 'fa-solid fa-snowflake',       'desc' => 'Choose climate-controlled AC rooms or airy, budget-friendly Non-AC rooms.'],
        ['title' => 'Geyser / Hot Water',        'icon' => 'fa-solid fa-temperature-high','desc' => 'Reliable hot water supply in clean attached guest bathrooms.'],
        ['title' => 'Free Drinking Water',       'icon' => 'fa-solid fa-bottle-water',    'desc' => 'Complimentary sealed drinking water bottle provided for guest comfort.'],
        ['title' => 'Fast Room Service',         'icon' => 'fa-solid fa-bell-concierge',  'desc' => 'Prompt and courteous in-room service whenever you need assistance.'],
        ['title' => 'Room Cleaning',             'icon' => 'fa-solid fa-broom',           'desc' => 'Thorough room cleaning and fresh linen upkeep by trained housekeeping staff.'],
        ['title' => 'Comfortable Bedding',       'icon' => 'fa-solid fa-bed',             'desc' => 'Supportive mattresses, fresh pillows, and crisp linens for restful sleep.'],
        ['title' => 'Hygienic Bathrooms',        'icon' => 'fa-solid fa-bath',            'desc' => 'Sanitised private attached bathrooms maintained to strict cleanliness standards.'],
        ['title' => 'Food Ordering',             'icon' => 'fa-solid fa-utensils',        'desc' => 'Convenient in-room food ordering from our freshly cooked restaurant menu.'],
        ['title' => 'Breakfast',                 'icon' => 'fa-solid fa-mug-hot',         'desc' => 'Wholesome morning breakfast dishes prepared fresh to start your day right.'],
        ['title' => 'Lunch',                     'icon' => 'fa-solid fa-bowl-food',       'desc' => 'Satisfying midday thalis, curries, rice, and Indian breads served hot.'],
        ['title' => 'Dinner',                    'icon' => 'fa-solid fa-plate-wheat',     'desc' => 'Delicious vegetarian and non-vegetarian dinner specialties made to order.'],
        ['title' => 'Front Desk Assistance',     'icon' => 'fa-solid fa-concierge-bell',  'desc' => 'Dedicated front desk team to welcome guests and coordinate smooth stays.'],
    ];
}

/**
 * Fetch active rooms with primary image, gallery images, and amenities.
 */
function get_active_rooms(bool $featuredOnly = false): array
{
    $pdo = get_pdo();
    $sql = 'SELECT * FROM rooms WHERE is_active = 1';
    if ($featuredOnly) {
        $sql .= ' AND is_featured = 1';
    }
    $sql .= ' ORDER BY sort_order ASC, id ASC';
    $rooms = $pdo->query($sql)->fetchAll();

    if (empty($rooms)) {
        return [];
    }

    $roomIds = array_column($rooms, 'id');
    $placeholders = implode(',', array_fill(0, count($roomIds), '?'));

    $imgStmt = $pdo->prepare("SELECT * FROM room_images WHERE room_id IN ($placeholders) ORDER BY is_primary DESC, sort_order ASC, id ASC");
    $imgStmt->execute($roomIds);
    $imagesByRoom = [];
    foreach ($imgStmt->fetchAll() as $img) {
        $imagesByRoom[$img['room_id']][] = $img;
    }

    $amStmt = $pdo->prepare("SELECT * FROM room_amenities WHERE room_id IN ($placeholders) ORDER BY sort_order ASC, id ASC");
    $amStmt->execute($roomIds);
    $amenitiesByRoom = [];
    foreach ($amStmt->fetchAll() as $am) {
        $amenitiesByRoom[$am['room_id']][] = $am;
    }

    foreach ($rooms as &$room) {
        $rid = $room['id'];
        $room['images'] = $imagesByRoom[$rid] ?? [];
        $room['primary_image'] = $room['images'][0]['image_path'] ?? 'assets/images/rooms/ac-room-1.jpg';
        $room['primary_alt'] = $room['images'][0]['alt_text'] ?? $room['name'] . ' at JS Grand Inn Delhi NCR';
        $room['amenities'] = $amenitiesByRoom[$rid] ?? [];
    }

    return $rooms;
}

/**
 * Fetch single active room by slug or ID with all images and amenities.
 */
function get_room_by_slug_or_id(?string $slug, ?int $id = null): ?array
{
    $pdo = get_pdo();
    if ($id !== null && $id > 0) {
        $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = :id AND is_active = 1 LIMIT 1');
        $stmt->execute([':id' => $id]);
    } elseif ($slug !== null && $slug !== '') {
        $stmt = $pdo->prepare('SELECT * FROM rooms WHERE slug = :slug AND is_active = 1 LIMIT 1');
        $stmt->execute([':slug' => $slug]);
    } else {
        return null;
    }

    $room = $stmt->fetch();
    if (!$room) {
        return null;
    }

    $imgStmt = $pdo->prepare('SELECT * FROM room_images WHERE room_id = :rid ORDER BY is_primary DESC, sort_order ASC, id ASC');
    $imgStmt->execute([':rid' => $room['id']]);
    $room['images'] = $imgStmt->fetchAll();
    $room['primary_image'] = $room['images'][0]['image_path'] ?? 'assets/images/rooms/ac-room-1.jpg';
    $room['primary_alt'] = $room['images'][0]['alt_text'] ?? $room['name'];

    $amStmt = $pdo->prepare('SELECT * FROM room_amenities WHERE room_id = :rid ORDER BY sort_order ASC, id ASC');
    $amStmt->execute([':rid' => $room['id']]);
    $room['amenities'] = $amStmt->fetchAll();

    return $room;
}

/**
 * Securely validate and save an uploaded image inside /uploads/{subdir}/.
 */
function upload_image(array $file, string $subdir, string $prefix = 'img'): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'File upload failed or no file selected.'];
    }

    if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image size must be 5 MB or less.'];
    }

    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only JPG, PNG, and WebP images are permitted.'];
    }

    $safeSubdir = preg_replace('/[^a-z0-9_-]/i', '', $subdir) ?: 'misc';
    $targetDir = UPLOAD_PATH . DIRECTORY_SEPARATOR . $safeSubdir;
    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['ok' => false, 'error' => 'Could not create upload directory.'];
    }

    $filename = sprintf('%s-%s.%s', $prefix, bin2hex(random_bytes(8)), $allowed[$mime]);
    $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        return ['ok' => false, 'error' => 'Unable to save uploaded image on server.'];
    }

    return [
        'ok'   => true,
        'path' => 'uploads/' . $safeSubdir . '/' . $filename,
    ];
}

/**
 * Safely delete an uploaded file only if it resides inside /uploads/.
 */
function delete_uploaded_file(string $relativePath): void
{
    $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
    if (!str_starts_with($clean, 'uploads/')) {
        return;
    }
    $full = realpath(ROOT_PATH . DIRECTORY_SEPARATOR . $clean);
    $uploadsRoot = realpath(UPLOAD_PATH);
    if ($full !== false && $uploadsRoot !== false && str_starts_with($full, $uploadsRoot) && is_file($full)) {
        @unlink($full);
    }
}

/**
 * Admin session helpers.
 */
function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_username']);
}

function require_admin(): void
{
    if (!is_admin_logged_in()) {
        set_flash('warning', 'Please sign in to access the admin dashboard.');
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function current_admin(): array
{
    return [
        'id'        => (int) ($_SESSION['admin_id'] ?? 0),
        'username'  => (string) ($_SESSION['admin_username'] ?? ''),
        'full_name' => (string) ($_SESSION['admin_full_name'] ?? 'Administrator'),
        'role'      => (string) ($_SESSION['admin_role'] ?? 'manager'),
    ];
}

/**
 * Notify hotel admin email when a new booking or contact enquiry arrives.
 * Fails gracefully on local dev environments without SMTP.
 */
function notify_admin_new_enquiry(string $subject, string $body): void
{
    $to = setting('admin_notify_email', '');
    if ($to === '' || str_ends_with($to, '.example') || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return;
    }

    $from = setting('email_primary', 'noreply@jsgrandinn.com');
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: JS Grand Inn <' . $from . '>',
    ];

    try {
        @mail($to, $subject, $body, implode("\r\n", $headers));
    } catch (Throwable $e) {
        error_log('Admin mail notification skipped: ' . $e->getMessage());
    }
}

/**
 * Return JSON HTTP response and exit.
 */
function json_response(array $payload, int $statusCode = 200): never
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

/**
 * Return verified guest reviews from settings (empty array unless added by admin).
 */
function get_verified_testimonials(): array
{
    $raw = setting('testimonials_json', '[]');
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [];
    }
    return array_values(array_filter($decoded, static function ($item) {
        return is_array($item) && !empty($item['guest_name']) && !empty($item['comment']);
    }));
}
