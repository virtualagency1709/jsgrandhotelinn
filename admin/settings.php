<?php
declare(strict_types=1);

$adminPage = 'settings';
$adminTitle = 'Website & Contact Settings';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Security check failed.');
        header('Location: ' . url('admin/settings.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'save_settings') {
        $fields = [
            'hotel_name'            => 'general',
            'hotel_tagline'         => 'general',
            'check_in_time'         => 'general',
            'check_out_time'        => 'general',
            'hero_heading'          => 'homepage',
            'hero_subheading'       => 'homepage',
            'intro_title'           => 'homepage',
            'intro_description'     => 'homepage',
            'phone_primary'         => 'contact',
            'phone_secondary'       => 'contact',
            'whatsapp_number'       => 'contact',
            'email_primary'         => 'contact',
            'admin_notify_email'    => 'contact',
            'hotel_address'         => 'contact',
            'city_region'           => 'contact',
            'postal_code'           => 'contact',
            'google_maps_embed'     => 'location',
            'google_maps_link'      => 'location',
            'facebook_url'          => 'social',
            'instagram_url'         => 'social',
            'twitter_url'           => 'social',
            'youtube_url'           => 'social',
            'ga4_measurement_id'    => 'seo',
            'gsc_verification_code' => 'seo',
        ];

        foreach ($fields as $key => $group) {
            $val = clean_str($_POST[$key] ?? '', 2000);
            upsert_setting($key, $val, $group);
        }

        // Verified Testimonials JSON validation
        $rawTestimonials = trim((string) ($_POST['testimonials_json'] ?? '[]'));
        $decoded = json_decode($rawTestimonials, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            upsert_setting('testimonials_json', json_encode($decoded, JSON_UNESCAPED_UNICODE), 'homepage');
        } else {
            set_flash('warning', 'Testimonials JSON was invalid and was not updated.');
        }

        get_settings(true);
        set_flash('success', 'Website settings saved successfully.');
        header('Location: ' . url('admin/settings.php'));
        exit;
    }

    if ($action === 'change_password') {
        $currentPw = (string) ($_POST['current_password'] ?? '');
        $newPw = (string) ($_POST['new_password'] ?? '');
        $confirmPw = (string) ($_POST['confirm_password'] ?? '');
        $admin = current_admin();

        $stmt = $pdo->prepare('SELECT password_hash FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $admin['id']]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($currentPw, $row['password_hash'])) {
            set_flash('danger', 'Current password is incorrect.');
        } elseif (strlen($newPw) < 8) {
            set_flash('danger', 'New password must be at least 8 characters long.');
        } elseif ($newPw !== $confirmPw) {
            set_flash('danger', 'New password and confirmation do not match.');
        } else {
            $newHash = password_hash($newPw, PASSWORD_BCRYPT);
            $pdo->prepare('UPDATE admins SET password_hash = :h WHERE id = :id')
                ->execute([':h' => $newHash, ':id' => $admin['id']]);
            set_flash('success', 'Admin password updated successfully.');
        }
        header('Location: ' . url('admin/settings.php#password'));
        exit;
    }
}

$s = get_settings(true);
?>

<form method="post" action="">
    <?= csrf_field() ?>
    <input type="hidden" name="action" value="save_settings">

    <div class="row g-4">
        <!-- Homepage Content -->
        <div class="col-lg-6">
            <div class="admin-card p-3 p-lg-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="fa-solid fa-house text-warning me-2"></i>Homepage &amp; Brand Content</h2>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Hotel Name</label>
                        <input type="text" name="hotel_name" class="form-control form-control-sm" value="<?= e($s['hotel_name']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Tagline</label>
                        <input type="text" name="hotel_tagline" class="form-control form-control-sm" value="<?= e($s['hotel_tagline']) ?>">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Hero Main Heading</label>
                    <input type="text" name="hero_heading" class="form-control form-control-sm" value="<?= e($s['hero_heading']) ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Hero Subheading</label>
                    <textarea name="hero_subheading" class="form-control form-control-sm" rows="2"><?= e($s['hero_subheading']) ?></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Introduction Title</label>
                    <input type="text" name="intro_title" class="form-control form-control-sm" value="<?= e($s['intro_title']) ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Introduction Description</label>
                    <textarea name="intro_description" class="form-control form-control-sm" rows="3"><?= e($s['intro_description']) ?></textarea>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Default Check-in Time</label>
                        <input type="text" name="check_in_time" class="form-control form-control-sm" value="<?= e($s['check_in_time']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Default Check-out Time</label>
                        <input type="text" name="check_out_time" class="form-control form-control-sm" value="<?= e($s['check_out_time']) ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact, WhatsApp & Location -->
        <div class="col-lg-6">
            <div class="admin-card p-3 p-lg-4 h-100">
                <h2 class="h6 fw-bold mb-3"><i class="fa-solid fa-phone text-warning me-2"></i>Contact, WhatsApp &amp; Address</h2>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Primary Phone</label>
                        <input type="text" name="phone_primary" class="form-control form-control-sm" value="<?= e($s['phone_primary']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Secondary Phone</label>
                        <input type="text" name="phone_secondary" class="form-control form-control-sm" value="<?= e($s['phone_secondary']) ?>">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">WhatsApp Number (digits with 91)</label>
                        <input type="text" name="whatsapp_number" class="form-control form-control-sm" value="<?= e($s['whatsapp_number']) ?>" placeholder="9198XXXXXXXX">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Public Email</label>
                        <input type="email" name="email_primary" class="form-control form-control-sm" value="<?= e($s['email_primary']) ?>">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Admin Notification Email (for new enquiries)</label>
                    <input type="email" name="admin_notify_email" class="form-control form-control-sm" value="<?= e($s['admin_notify_email']) ?>">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Full Hotel Address</label>
                    <input type="text" name="hotel_address" class="form-control form-control-sm" value="<?= e($s['hotel_address']) ?>">
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">City / Region</label>
                        <input type="text" name="city_region" class="form-control form-control-sm" value="<?= e($s['city_region']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Postal Code</label>
                        <input type="text" name="postal_code" class="form-control form-control-sm" value="<?= e($s['postal_code']) ?>">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Google Maps Embed URL</label>
                    <input type="url" name="google_maps_embed" class="form-control form-control-sm" value="<?= e($s['google_maps_embed']) ?>">
                </div>
                <div>
                    <label class="form-label small fw-semibold">Google Maps Directions Link</label>
                    <input type="url" name="google_maps_link" class="form-control form-control-sm" value="<?= e($s['google_maps_link']) ?>">
                </div>
            </div>
        </div>

        <!-- Social, SEO & Genuine Testimonials -->
        <div class="col-lg-6">
            <div class="admin-card p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-3"><i class="fa-solid fa-chart-line text-warning me-2"></i>SEO, Analytics &amp; Social Links</h2>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Google Analytics 4 ID</label>
                        <input type="text" name="ga4_measurement_id" class="form-control form-control-sm" value="<?= e($s['ga4_measurement_id']) ?>" placeholder="G-XXXXXXXXXX">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Search Console Verification Code</label>
                        <input type="text" name="gsc_verification_code" class="form-control form-control-sm" value="<?= e($s['gsc_verification_code']) ?>">
                    </div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Facebook URL</label>
                        <input type="url" name="facebook_url" class="form-control form-control-sm" value="<?= e($s['facebook_url']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Instagram URL</label>
                        <input type="url" name="instagram_url" class="form-control form-control-sm" value="<?= e($s['instagram_url']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">X (Twitter) URL</label>
                        <input type="url" name="twitter_url" class="form-control form-control-sm" value="<?= e($s['twitter_url']) ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">YouTube URL</label>
                        <input type="url" name="youtube_url" class="form-control form-control-sm" value="<?= e($s['youtube_url']) ?>">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="admin-card p-3 p-lg-4">
                <h2 class="h6 fw-bold mb-2"><i class="fa-solid fa-comments text-warning me-2"></i>Verified Guest Testimonials (JSON)</h2>
                <p class="small text-muted mb-2">
                    Add only genuine verified guest reviews. Leave as <code>[]</code> until verified reviews are received.
                    Format: <code>[{"guest_name":"Name","stay_type":"Deluxe Room","rating":5,"comment":"..."}]</code>
                </p>
                <textarea name="testimonials_json" class="form-control form-control-sm font-monospace" rows="4" style="font-size:0.75rem;"><?= e($s['testimonials_json']) ?></textarea>
            </div>
        </div>

        <div class="col-12">
            <button type="submit" class="btn btn-dark px-5 py-2 fw-semibold">
                <i class="fa-solid fa-floppy-disk me-2 text-warning"></i>Save All Website Settings
            </button>
        </div>
    </div>
</form>

<!-- Change Admin Password -->
<div class="admin-card p-3 p-lg-4 mt-4" id="password">
    <h2 class="h6 fw-bold mb-3"><i class="fa-solid fa-key text-warning me-2"></i>Change Admin Password</h2>
    <form method="post" action="" class="row g-3 align-items-end">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="change_password">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Current Password</label>
            <input type="password" name="current_password" class="form-control form-control-sm" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">New Password (min 8 chars)</label>
            <input type="password" name="new_password" class="form-control form-control-sm" minlength="8" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Confirm New Password</label>
            <input type="password" name="confirm_password" class="form-control form-control-sm" minlength="8" required>
        </div>
        <div class="col-md-3">
            <button type="submit" class="btn btn-outline-danger btn-sm w-100 py-2 fw-semibold">Update Password</button>
        </div>
    </form>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
