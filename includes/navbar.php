<?php
declare(strict_types=1);

$currentPage = $currentPage ?? '';
$hotelName = setting('hotel_name', 'Hotel JS Grand Inn');
$phonePrimary = setting('phone_primary', '+91 84343 43410');
$phoneSecondary = setting('phone_secondary', '+91 92586 50665');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);
$phoneSecHref = 'tel:' . preg_replace('/[^+\d]/', '', $phoneSecondary);
$cityRegion = setting('city_region', 'Vrindavan');
$waBookingUrl = whatsapp_url(build_whatsapp_booking_message());

$navItems = [
    ['id' => 'home',       'label' => 'Home',       'href' => url('index.php')],
    ['id' => 'about',      'label' => 'About Us',   'href' => url('about.php')],
    ['id' => 'rooms',      'label' => 'Our Rooms',  'href' => url('rooms.php')],
    ['id' => 'facilities', 'label' => 'Facilities', 'href' => url('facilities.php')],
    ['id' => 'restaurant', 'label' => 'Restaurant', 'href' => url('restaurant.php')],
    ['id' => 'gallery',    'label' => 'Gallery',    'href' => url('gallery.php')],
    ['id' => 'contact',    'label' => 'Contact Us', 'href' => url('contact.php')],
];
?>
<!-- Top Hospitality Info Bar -->
<div class="top-bar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center py-2">
        <div class="top-bar-left d-flex align-items-center gap-4">
            <span><i class="fa-solid fa-location-dot text-gold me-2"></i><?= e(setting('hotel_address', 'S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121')) ?></span>
            <a href="<?= e($phoneHref) ?>" class="jsg-track-call"><i class="fa-solid fa-phone text-gold me-2"></i><?= e($phonePrimary) ?></a>
            <?php if ($phoneSecondary !== ''): ?>
                <a href="<?= e($phoneSecHref) ?>" class="jsg-track-call"><i class="fa-solid fa-phone-volume text-gold me-2"></i><?= e($phoneSecondary) ?></a>
            <?php endif; ?>
        </div>
        <div class="top-bar-right d-flex align-items-center gap-3">
            <span class="small text-beige"><i class="fa-regular fa-clock text-gold me-1"></i>24/7 Front Desk</span>
            <a href="<?= e($waBookingUrl) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-gold-outline jsg-track-whatsapp">
                <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Sticky Luxury Navigation -->
<header class="sticky-top site-header" id="siteHeader">
    <nav class="navbar navbar-expand-lg navbar-dark bg-navy py-2 py-lg-3 shadow-sm">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(url('index.php')) ?>">
                <span class="brand-crest">JS</span>
                <span class="d-flex flex-column lh-1">
                    <span class="brand-title"><?= e($hotelName) ?></span>
                    <span class="brand-sub">AC &amp; NON-AC ROOMS &bull; <?= e(strtoupper($cityRegion)) ?></span>
                </span>
            </a>

            <button class="navbar-toggler border-gold" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="desktopNav">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-lg-1">
                    <?php foreach ($navItems as $item): ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $currentPage === $item['id'] ? 'active' : '' ?>" href="<?= e($item['href']) ?>">
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= e($phoneHref) ?>" class="btn btn-gold-outline btn-sm px-3 py-2 d-none d-xl-inline-flex align-items-center jsg-track-call">
                        <i class="fa-solid fa-phone me-2"></i>Call Desk
                    </a>
                    <a href="<?= e(url('booking.php')) ?>" class="btn btn-gold px-3 py-2 fw-semibold">
                        <i class="fa-solid fa-calendar-check me-1"></i>Book Your Stay
                    </a>
                </div>
            </div>
        </div>
    </nav>
</header>

<!-- Responsive Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-end bg-navy text-white" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
    <div class="offcanvas-header border-bottom border-white-10">
        <div class="d-flex align-items-center gap-2">
            <span class="brand-crest" style="width:36px;height:36px;font-size:0.9rem;">JS</span>
            <h5 class="offcanvas-title font-serif text-gold mb-0" id="mobileNavDrawerLabel"><?= e($hotelName) ?></h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between">
        <ul class="navbar-nav gap-2 fs-5">
            <?php foreach ($navItems as $item): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $currentPage === $item['id'] ? 'active text-gold' : 'text-white' ?>" href="<?= e($item['href']) ?>">
                        <?= e($item['label']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="nav-item mt-2">
                <a class="btn btn-gold w-100 py-2 fw-semibold" href="<?= e(url('booking.php')) ?>">
                    <i class="fa-solid fa-calendar-check me-2"></i>Book Your Stay
                </a>
            </li>
        </ul>
        <div class="pt-4 border-top border-white-10">
            <p class="small text-beige mb-2"><?= e(setting('hotel_address')) ?></p>
            <a href="<?= e($phoneHref) ?>" class="btn btn-outline-light w-100 mb-2 jsg-track-call">
                <i class="fa-solid fa-phone me-2"></i><?= e($phonePrimary) ?>
            </a>
            <?php if ($phoneSecondary !== ''): ?>
                <a href="<?= e($phoneSecHref) ?>" class="btn btn-outline-light w-100 mb-2 jsg-track-call">
                    <i class="fa-solid fa-phone-volume me-2"></i><?= e($phoneSecondary) ?>
                </a>
            <?php endif; ?>
            <a href="<?= e($waBookingUrl) ?>" target="_blank" rel="noopener" class="btn btn-success w-100 jsg-track-whatsapp">
                <i class="fa-brands fa-whatsapp me-2"></i>Chat on WhatsApp
            </a>
        </div>
    </div>
</div>
