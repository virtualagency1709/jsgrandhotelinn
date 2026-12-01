<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'about';
$canonicalPath = 'about.php';
$pageTitle = 'About Us | ' . setting('hotel_name', 'Hotel JS Grand Inn') . ' ' . setting('city_region', 'Vrindavan');
$pageDescription = 'Learn about Hotel JS Grand Inn at S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan — clean AC & Non-AC accommodation, 24/7 guest support, and warm hospitality.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'About Us', 'url' => 'about.php'],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">About Us</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">About JS Grand Inn</h1>
        <p class="text-beige mb-0">Where thoughtful comfort, cleanliness, and genuine hospitality meet in <?= e(setting('city_region', 'Vrindavan')) ?>.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <img src="<?= e(asset_url('assets/images/about-hotel.jpg')) ?>" alt="JS Grand Inn Exterior View in Delhi NCR" class="img-fluid rounded-4 shadow-lg w-100">
            </div>
            <div class="col-lg-6">
                <span class="section-eyebrow">Our Story &amp; Philosophy</span>
                <h2 class="section-heading mb-3"><?= e(setting('intro_title')) ?></h2>
                <div class="gold-divider mb-4"></div>
                <p class="text-muted lh-lg mb-3"><?= e(setting('intro_description')) ?></p>
                <p class="text-muted lh-lg mb-4">
                    Whether you need an economical Non-AC room, a cool Standard AC room, a spacious Deluxe room, or an Executive Family room for loved ones, every space at JS Grand Inn is prepared with clean bedding, attached hygienic bathrooms with hot water geysers, complimentary drinking water, and responsive room service.
                </p>
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="p-3 bg-beige rounded-3 border">
                            <div class="fw-bold text-navy"><i class="fa-solid fa-clock text-gold me-2"></i>Check-in / Check-out</div>
                            <div class="small text-muted mt-1"><?= e(setting('check_in_time', '12:00 PM')) ?> &amp; <?= e(setting('check_out_time', '11:00 AM')) ?></div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 bg-beige rounded-3 border">
                            <div class="fw-bold text-navy"><i class="fa-solid fa-headset text-gold me-2"></i>24/7 Front Desk</div>
                            <div class="small text-muted mt-1">Always ready to assist guests</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-beige">
    <div class="container">
        <div class="text-center mb-5">
            <span class="section-eyebrow">What Guides Us</span>
            <h2 class="section-heading mb-2">Our Core Hospitality Pillars</h2>
            <div class="gold-divider mx-auto"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="luxury-card text-center">
                    <div class="icon-box-gold mx-auto"><i class="fa-solid fa-sparkles"></i></div>
                    <h4 class="font-serif fw-bold text-navy">Hygiene First</h4>
                    <p class="small text-muted mb-0">Daily housekeeping, fresh crisp bedding, and sanitised attached bathrooms with reliable hot water geysers.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="luxury-card text-center">
                    <div class="icon-box-gold mx-auto"><i class="fa-solid fa-utensils"></i></div>
                    <h4 class="font-serif fw-bold text-navy">Wholesome Dining</h4>
                    <p class="small text-muted mb-0">Freshly cooked Vegetarian and Non-Vegetarian breakfast, lunch, dinner, snacks, and beverages delivered to your room.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="luxury-card text-center">
                    <div class="icon-box-gold mx-auto"><i class="fa-solid fa-handshake"></i></div>
                    <h4 class="font-serif fw-bold text-navy">Transparent Service</h4>
                    <p class="small text-muted mb-0">Direct phone and WhatsApp communication with our front desk so you always receive clear tariffs and honest availability.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5 bg-navy text-white text-center">
    <div class="container">
        <h2 class="section-heading text-white mb-3">Plan Your Comfortable Stay in <?= e(setting('city_region', 'Vrindavan')) ?></h2>
        <p class="text-beige mb-4">Explore our room categories or speak directly with our reception desk.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= e(url('rooms.php')) ?>" class="btn btn-gold px-4 py-2 fw-semibold">Explore Our Rooms</a>
            <a href="<?= e(url('booking.php')) ?>" class="btn btn-outline-light px-4 py-2 fw-semibold">Book Your Stay</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
