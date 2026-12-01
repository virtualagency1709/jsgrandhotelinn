<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'booking';
$canonicalPath = 'booking.php';
$pageTitle = 'Booking Enquiry | Reserve Your Room | ' . setting('hotel_name', 'JS Grand Inn');
$pageDescription = 'Submit a room booking enquiry at Hotel JS Grand Inn, Rukmani Vihar, Vrindavan. Choose AC Rooms, Non-AC Rooms, Deluxe Rooms or Family Rooms and connect via WhatsApp or phone.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Booking Enquiry', 'url' => 'booking.php'],
];

$requestedCategory = clean_str($_GET['category'] ?? 'AC Rooms', 60);
$allowedCategories = ['AC Rooms', 'Non-AC Rooms', 'Deluxe Rooms', 'Family Rooms'];
if (!in_array($requestedCategory, $allowedCategories, true)) {
    $requestedCategory = 'AC Rooms';
}

$phonePrimary = setting('phone_primary', '+91 98000 00000');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Booking Enquiry</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Room Booking Enquiry</h1>
        <p class="text-beige mb-0">Share your travel dates and room preference — our front desk will confirm availability promptly.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-7">
                <div class="luxury-card border-top border-4 border-gold">
                    <span class="section-eyebrow">Direct Front Desk Request</span>
                    <h2 class="h3 font-serif fw-bold text-navy mb-2">Submit Your Room Enquiry</h2>
                    <p class="small text-muted mb-4">
                        Submitting this form registers an availability enquiry with our reception team and generates a unique enquiry reference ID. Our team will contact you to confirm room availability and tariffs.
                    </p>
                    <?php
                    $selectedCategory = $requestedCategory;
                    $formSource = 'booking_page';
                    require __DIR__ . '/includes/booking-form.php';
                    ?>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="luxury-card bg-navy text-white mb-4">
                    <span class="section-eyebrow text-gold">Instant Confirmation Support</span>
                    <h3 class="h4 font-serif text-gold mb-3">Prefer Calling or WhatsApp?</h3>
                    <p class="small text-white-75 lh-lg mb-4">
                        For same-day check-ins, group bookings, or quick rate checks in <?= e(setting('city_region', 'Vrindavan')) ?>, reach our 24/7 front desk directly.
                    </p>
                    <div class="d-grid gap-3">
                        <a href="<?= e(whatsapp_url(build_whatsapp_booking_message(['room_type' => $requestedCategory]))) ?>" target="_blank" rel="noopener" class="btn btn-success py-2 fw-semibold jsg-track-whatsapp">
                            <i class="fa-brands fa-whatsapp me-2"></i>Enquire on WhatsApp
                        </a>
                        <a href="<?= e($phoneHref) ?>" class="btn btn-gold py-2 fw-semibold jsg-track-call">
                            <i class="fa-solid fa-phone me-2"></i>Call <?= e($phonePrimary) ?>
                        </a>
                    </div>
                </div>

                <div class="luxury-card bg-beige">
                    <h4 class="h5 font-serif fw-bold text-navy mb-3">Stay Information</h4>
                    <ul class="list-unstyled small text-muted d-grid gap-2 mb-0">
                        <li><i class="fa-regular fa-clock text-gold me-2"></i><strong>Check-in Time:</strong> <?= e(setting('check_in_time', '12:00 PM')) ?></li>
                        <li><i class="fa-regular fa-clock text-gold me-2"></i><strong>Check-out Time:</strong> <?= e(setting('check_out_time', '11:00 AM')) ?></li>
                        <li><i class="fa-solid fa-id-card text-gold me-2"></i><strong>ID Proof:</strong> Valid Government Photo ID required for all adult guests at check-in.</li>
                        <li><i class="fa-solid fa-circle-info text-gold me-2"></i><strong>Enquiry Policy:</strong> Online enquiries are confirmed only after front desk verification.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
