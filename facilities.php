<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'facilities';
$canonicalPath = 'facilities.php';
$pageTitle = 'Hotel Facilities & Guest Services | ' . setting('hotel_name', 'Hotel JS Grand Inn') . ' ' . setting('city_region', 'Vrindavan');
$pageDescription = 'Explore confirmed guest facilities at Hotel JS Grand Inn in Vrindavan: 24/7 guest support, AC & Non-AC rooms, hot water geyser, free drinking water, room service, cleaning, and dining.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Hotel Facilities', 'url' => 'facilities.php'],
];

$facilities = get_confirmed_facilities();

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Hotel Facilities</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Hotel Facilities &amp; Guest Services</h1>
        <p class="text-beige mb-0">Essential, reliable comforts crafted for a peaceful stay in <?= e(setting('city_region', 'Vrindavan')) ?>.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">Confirmed Amenities</span>
            <h2 class="section-heading mb-2">Everything You Need for a Comfortable Stay</h2>
            <div class="gold-divider mx-auto mb-3"></div>
            <p class="text-muted mx-auto" style="max-width: 660px;">
                At JS Grand Inn, we focus on delivering dependable hospitality essentials with strict cleanliness and courteous personal attention.
            </p>
        </div>

        <div class="row g-4">
            <?php foreach ($facilities as $fac): ?>
                <div class="col-sm-6 col-lg-4 col-xl-3 reveal-up">
                    <div class="luxury-card">
                        <div class="icon-box-gold"><i class="<?= e($fac['icon']) ?>"></i></div>
                        <h3 class="h5 font-serif fw-bold text-navy mb-2"><?= e($fac['title']) ?></h3>
                        <p class="small text-muted mb-0 lh-base"><?= e($fac['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="luxury-card bg-navy text-white mt-5 p-4 p-lg-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="section-eyebrow text-gold">In-Room Dining &amp; Support</span>
                    <h3 class="font-serif text-white mb-2">Need Special Arrangements for Your Stay?</h3>
                    <p class="text-beige small mb-0">
                        Speak directly with our 24/7 front desk team for early check-in enquiries, family room groupings, or freshly cooked meal orders.
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="<?= e(url('booking.php')) ?>" class="btn btn-gold fw-semibold px-4">Book Your Stay</a>
                    <a href="<?= e(whatsapp_url(build_whatsapp_booking_message())) ?>" target="_blank" rel="noopener" class="btn btn-success fw-semibold px-4 jsg-track-whatsapp">
                        <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
