<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'home';
$canonicalPath = '';
$pageTitle = setting('hotel_name', 'Hotel JS Grand Inn') . ' | AC & Non-AC Rooms in ' . setting('city_region', 'Vrindavan');
$pageDescription = 'Welcome to Hotel JS Grand Inn at S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121. Comfortable AC, Non-AC, Deluxe & Family rooms, hot water geyser, dining and 24/7 front desk.';

$featuredRooms = get_active_rooms(true);
if (empty($featuredRooms)) {
    $featuredRooms = get_active_rooms(false);
}

$facilities = array_slice(get_confirmed_facilities(), 0, 8);
$pdo = get_pdo();
$galleryPreview = $pdo->query('SELECT * FROM gallery WHERE is_featured = 1 ORDER BY sort_order ASC, id ASC LIMIT 6')->fetchAll();
$featuredMenu = $pdo->query(
    'SELECT fi.*, fc.name AS category_name
     FROM food_items fi
     JOIN food_categories fc ON fc.id = fi.category_id
     WHERE fi.is_available = 1 AND fi.is_featured = 1
     ORDER BY fi.sort_order ASC, fi.id ASC LIMIT 4'
)->fetchAll();

$verifiedTestimonials = get_verified_testimonials();

$heroHeading = setting('hero_heading', 'Welcome to JS Grand Inn – Your Comfort, Our Priority');
$heroSubheading = setting('hero_subheading', 'Experience comfortable accommodation, delicious dining and exceptional hospitality in Delhi NCR.');
$waDefaultUrl = whatsapp_url(build_whatsapp_booking_message());
$phonePrimary = setting('phone_primary', '+91 98000 00000');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);

require __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <img src="<?= e(asset_url('assets/images/hero-hotel.jpg')) ?>" alt="JS Grand Inn warm luxury lobby and front desk in Delhi NCR" class="hero-bg">
    <div class="hero-overlay"></div>
    <div class="container hero-content">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-7">
                <span class="hero-kicker mb-3">
                    <i class="fa-solid fa-star"></i> <?= e(setting('city_region', 'Vrindavan')) ?> Hospitality &bull; Direct Enquiry
                </span>
                <h1 class="hero-title mb-3"><?= e($heroHeading) ?></h1>
                <p class="hero-subtitle mb-4"><?= e($heroSubheading) ?></p>
                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="<?= e(url('booking.php')) ?>" class="btn btn-gold btn-lg px-4 py-3 fw-semibold">
                        <i class="fa-solid fa-calendar-check me-2"></i>Book Your Stay
                    </a>
                    <a href="<?= e(url('rooms.php')) ?>" class="btn btn-outline-light btn-lg px-4 py-3 fw-semibold">
                        <i class="fa-solid fa-bed me-2"></i>Explore Our Rooms
                    </a>
                    <a href="<?= e($waDefaultUrl) ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg px-4 py-3 fw-semibold jsg-track-whatsapp">
                        <i class="fa-brands fa-whatsapp me-2"></i>Contact on WhatsApp
                    </a>
                </div>
                <div class="d-flex flex-wrap gap-4 text-beige small pt-2">
                    <span><i class="fa-solid fa-circle-check text-gold me-2"></i>AC &amp; Non-AC Rooms</span>
                    <span><i class="fa-solid fa-circle-check text-gold me-2"></i>Hygienic Bathrooms &amp; Hot Water</span>
                    <span><i class="fa-solid fa-circle-check text-gold me-2"></i>24/7 Front Desk Support</span>
                </div>
            </div>

            <!-- Quick Availability Enquiry Card -->
            <div class="col-lg-5">
                <div class="hero-glass-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <span class="section-eyebrow mb-0">Instant Room Enquiry</span>
                            <h2 class="h4 mb-0 fw-bold text-navy">Check Room Availability</h2>
                        </div>
                        <span class="badge bg-navy text-gold px-3 py-2">Direct Rate</span>
                    </div>
                    <?php
                    $selectedCategory = 'AC Rooms';
                    $formSource = 'homepage_hero';
                    require __DIR__ . '/includes/booking-form.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hotel Introduction -->
<section class="py-5 my-lg-3">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6 reveal-up">
                <div class="position-relative">
                    <img src="<?= e(asset_url('assets/images/about-hotel.jpg')) ?>" alt="JS Grand Inn hotel exterior in Delhi NCR" class="img-fluid rounded-4 shadow-lg w-100" loading="lazy">
                    <div class="bg-navy text-white p-3 rounded-3 shadow position-absolute bottom-0 start-0 m-3 border border-gold">
                        <div class="small text-gold fw-semibold text-uppercase">Check-in / Check-out</div>
                        <div class="fw-bold"><?= e(setting('check_in_time', '12:00 PM')) ?> / <?= e(setting('check_out_time', '11:00 AM')) ?></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 reveal-up">
                <span class="section-eyebrow">About JS Grand Inn</span>
                <h2 class="section-heading mb-3"><?= e(setting('intro_title', 'Warm Hospitality & Thoughtful Comfort in Delhi NCR')) ?></h2>
                <div class="gold-divider mb-4"></div>
                <p class="text-muted lh-lg mb-4"><?= e(setting('intro_description')) ?></p>
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="icon-box-gold flex-shrink-0 mb-0"><i class="fa-solid fa-broom"></i></span>
                            <div>
                                <h6 class="fw-bold text-navy mb-1">Spotless Housekeeping</h6>
                                <p class="small text-muted mb-0">Fresh linens, sanitised bathrooms, and dedicated daily cleaning.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="d-flex align-items-start gap-3">
                            <span class="icon-box-gold flex-shrink-0 mb-0"><i class="fa-solid fa-utensils"></i></span>
                            <div>
                                <h6 class="fw-bold text-navy mb-1">Fresh In-House Dining</h6>
                                <p class="small text-muted mb-0">Breakfast, lunch, dinner &amp; snacks delivered straight to your room.</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="<?= e(url('about.php')) ?>" class="btn btn-navy px-4 py-2 fw-semibold">Discover Our Story</a>
                    <a href="<?= e($phoneHref) ?>" class="btn btn-gold-outline text-navy px-4 py-2 fw-semibold jsg-track-call">
                        <i class="fa-solid fa-phone me-2 text-gold"></i>Call <?= e($phonePrimary) ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Room Categories -->
<section class="py-5 bg-beige">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow">Accommodation</span>
                <h2 class="section-heading mb-2">Our Featured Room Categories</h2>
                <div class="gold-divider"></div>
            </div>
            <a href="<?= e(url('rooms.php')) ?>" class="btn btn-navy px-4 py-2 fw-semibold">
                View All Rooms <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>

        <div class="row g-4">
            <?php foreach ($featuredRooms as $room): ?>
                <div class="col-md-6 col-xl-3">
                    <?php require __DIR__ . '/includes/room-card.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Why Choose JS Grand Inn -->
<section class="py-5 bg-navy text-white">
    <div class="container">
        <div class="text-center max-w-2xl mx-auto mb-5">
            <span class="section-eyebrow text-gold">The JS Grand Inn Promise</span>
            <h2 class="section-heading text-white mb-2">Why Guests Choose JS Grand Inn</h2>
            <p class="text-beige small mb-0">Thoughtful essentials, attentive hospitality, and direct booking support in <?= e(setting('city_region', 'Vrindavan')) ?>.</p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p-4 rounded-4 border border-white-10 h-100 bg-navy-deep">
                    <i class="fa-solid fa-headset fs-2 text-gold mb-3"></i>
                    <h5 class="font-serif fw-bold text-gold">24/7 Guest Support</h5>
                    <p class="small text-white-75 mb-0">Round-the-clock front desk assistance for seamless arrivals, queries, and stay support.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p-4 rounded-4 border border-white-10 h-100 bg-navy-deep">
                    <i class="fa-solid fa-bath fs-2 text-gold mb-3"></i>
                    <h5 class="font-serif fw-bold text-gold">Hygienic &amp; Hot Water</h5>
                    <p class="small text-white-75 mb-0">Clean attached bathrooms equipped with geyser hot water and complimentary drinking water.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p-4 rounded-4 border border-white-10 h-100 bg-navy-deep">
                    <i class="fa-solid fa-bell-concierge fs-2 text-gold mb-3"></i>
                    <h5 class="font-serif fw-bold text-gold">Fast Room Service</h5>
                    <p class="small text-white-75 mb-0">Prompt housekeeping, fresh bedding, and convenient in-room dining straight from our kitchen.</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3 reveal-up">
                <div class="p-4 rounded-4 border border-white-10 h-100 bg-navy-deep">
                    <i class="fa-brands fa-whatsapp fs-2 text-gold mb-3"></i>
                    <h5 class="font-serif fw-bold text-gold">Direct Enquiry &amp; Trust</h5>
                    <p class="small text-white-75 mb-0">No middleman confusion—speak or WhatsApp our front desk directly for transparent tariffs.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Hotel Facilities -->
<section class="py-5">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow">Guest Comforts</span>
                <h2 class="section-heading mb-2">Confirmed Hotel Facilities</h2>
                <div class="gold-divider"></div>
            </div>
            <a href="<?= e(url('facilities.php')) ?>" class="btn btn-navy px-4 py-2 fw-semibold">
                Explore All Facilities <i class="fa-solid fa-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="row g-3 g-md-4">
            <?php foreach ($facilities as $fac): ?>
                <div class="col-sm-6 col-lg-3 reveal-up">
                    <div class="luxury-card">
                        <div class="icon-box-gold"><i class="<?= e($fac['icon']) ?>"></i></div>
                        <h5 class="font-serif fw-bold text-navy mb-2"><?= e($fac['title']) ?></h5>
                        <p class="small text-muted mb-0"><?= e($fac['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Restaurant Highlights -->
<section class="py-5 bg-beige">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5 mb-4">
            <div class="col-lg-6 reveal-up">
                <span class="section-eyebrow">In-House Dining</span>
                <h2 class="section-heading mb-3">Delicious Dining &amp; Room Food Ordering</h2>
                <div class="gold-divider mb-3"></div>
                <p class="text-muted lh-lg mb-3">
                    Enjoy freshly prepared Breakfast, Lunch, Dinner, Snacks, and Beverages crafted in our hygienic kitchen. Guests can dine comfortably or order straight to their room via our online menu and WhatsApp.
                </p>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <span class="badge bg-white text-navy border px-3 py-2">Breakfast</span>
                    <span class="badge bg-white text-navy border px-3 py-2">Lunch &amp; Dinner</span>
                    <span class="badge bg-white text-success border border-success-subtle px-3 py-2"><i class="fa-solid fa-circle me-1"></i>Vegetarian</span>
                    <span class="badge bg-white text-danger border border-danger-subtle px-3 py-2"><i class="fa-solid fa-circle me-1"></i>Non-Vegetarian</span>
                </div>
                <a href="<?= e(url('restaurant.php')) ?>" class="btn btn-gold px-4 py-2 fw-semibold">
                    <i class="fa-solid fa-utensils me-2"></i>Explore Full Menu &amp; Order
                </a>
            </div>
            <div class="col-lg-6 reveal-up">
                <img src="<?= e(asset_url('assets/images/restaurant-dining.jpg')) ?>" alt="JS Grand Inn restaurant dining space" class="img-fluid rounded-4 shadow-lg w-100" loading="lazy">
            </div>
        </div>

        <?php if (!empty($featuredMenu)): ?>
            <div class="row g-3 mt-2">
                <?php foreach ($featuredMenu as $dish): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="food-card">
                            <div class="food-img-wrap">
                                <img src="<?= e(asset_url($dish['image_path'] ?: 'assets/images/food/veg-thali.jpg')) ?>" alt="<?= e($dish['name']) ?>" loading="lazy">
                            </div>
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="diet-mark <?= $dish['dietary_type'] === 'Veg' ? 'diet-mark-veg' : 'diet-mark-nonveg' ?>">
                                        <span class="diet-dot"></span><?= e($dish['dietary_type']) ?>
                                    </span>
                                    <span class="fw-bold text-navy"><?= e(format_price($dish['price'])) ?></span>
                                </div>
                                <h6 class="fw-bold text-navy mb-1"><?= e($dish['name']) ?></h6>
                                <p class="small text-muted mb-2 flex-grow-1"><?= e($dish['description']) ?></p>
                                <a href="<?= e(url('restaurant.php')) ?>" class="btn btn-sm btn-navy w-100">Order from Menu</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Genuine Guest Reviews Section (Only renders reviews when verified ones exist) -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <span class="section-eyebrow">Guest Trust</span>
            <h2 class="section-heading mb-2">Verified Guest Experiences</h2>
            <div class="gold-divider mx-auto"></div>
        </div>
        <?php if (!empty($verifiedTestimonials)): ?>
            <div class="row g-4">
                <?php foreach ($verifiedTestimonials as $rev): ?>
                    <div class="col-md-4">
                        <div class="luxury-card">
                            <div class="text-gold mb-2">
                                <?php $stars = max(1, min(5, (int) ($rev['rating'] ?? 5))); ?>
                                <?php for ($s = 0; $s < $stars; $s++): ?><i class="fa-solid fa-star"></i><?php endfor; ?>
                            </div>
                            <p class="small text-muted lh-lg mb-3">"<?= e($rev['comment']) ?>"</p>
                            <div class="fw-bold text-navy"><?= e($rev['guest_name']) ?></div>
                            <?php if (!empty($rev['stay_type'])): ?>
                                <small class="text-muted"><?= e($rev['stay_type']) ?></small>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="luxury-card text-center py-4 px-4 bg-beige">
                        <i class="fa-solid fa-shield-heart fs-2 text-gold mb-3"></i>
                        <h5 class="font-serif fw-bold text-navy mb-2">Authentic Guest Feedback Policy</h5>
                        <p class="text-muted small mb-3">
                            At Hotel JS Grand Inn, we publish only genuine, verified guest reviews. Have you recently stayed with us in <?= e(setting('city_region', 'Vrindavan')) ?>? We welcome your honest feedback directly through our front desk.
                        </p>
                        <a href="<?= e(url('contact.php')) ?>" class="btn btn-sm btn-navy px-4">Share Your Feedback</a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<!-- Photo Gallery Preview -->
<section class="py-5 bg-beige">
    <div class="container">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
            <div>
                <span class="section-eyebrow">Visual Tour</span>
                <h2 class="section-heading mb-2">Inside JS Grand Inn</h2>
                <div class="gold-divider"></div>
            </div>
            <a href="<?= e(url('gallery.php')) ?>" class="btn btn-navy px-4 py-2 fw-semibold">
                Full Photo Gallery <i class="fa-solid fa-images ms-2"></i>
            </a>
        </div>
        <div class="row g-3">
            <?php foreach ($galleryPreview as $photo): ?>
                <div class="col-sm-6 col-lg-4 reveal-up">
                    <div class="gallery-tile jsg-lightbox-trigger" data-src="<?= e(asset_url($photo['image_path'])) ?>" data-title="<?= e($photo['title']) ?>">
                        <img src="<?= e(asset_url($photo['image_path'])) ?>" alt="<?= e($photo['alt_text']) ?>" loading="lazy">
                        <div class="gallery-caption">
                            <span class="badge bg-gold text-navy mb-1" style="background-color:var(--gold-400);"><?= e($photo['category']) ?></span>
                            <div class="fw-semibold small"><?= e($photo['title']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Location & Direct Enquiry Section -->
<section class="py-5">
    <div class="container">
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="luxury-card h-100 d-flex flex-column">
                    <span class="section-eyebrow">Find Us in <?= e(setting('city_region', 'Vrindavan')) ?></span>
                    <h2 class="section-heading h3 mb-3">Location &amp; Front Desk Details</h2>
                    <p class="small text-muted mb-3">
                        <i class="fa-solid fa-location-dot text-gold me-2"></i><?= e(setting('hotel_address')) ?>
                    </p>
                    <div class="d-flex flex-wrap gap-3 small mb-3">
                        <a href="<?= e($phoneHref) ?>" class="text-navy fw-semibold text-decoration-none jsg-track-call">
                            <i class="fa-solid fa-phone text-gold me-1"></i><?= e($phonePrimary) ?>
                        </a>
                        <?php if (setting('phone_secondary', '') !== ''): ?>
                            <a href="tel:<?= e(preg_replace('/[^+\d]/', '', setting('phone_secondary'))) ?>" class="text-navy fw-semibold text-decoration-none jsg-track-call">
                                <i class="fa-solid fa-phone-volume text-gold me-1"></i><?= e(setting('phone_secondary')) ?>
                            </a>
                        <?php endif; ?>
                        <a href="<?= e(setting('google_maps_link')) ?>" target="_blank" rel="noopener" class="text-navy fw-semibold text-decoration-none">
                            <i class="fa-solid fa-diamond-turn-right text-gold me-1"></i>Open in Google Maps
                        </a>
                    </div>
                    <div class="ratio ratio-16x9 rounded-3 overflow-hidden border mt-auto">
                        <iframe src="<?= e(setting('google_maps_embed')) ?>" title="JS Grand Inn Delhi NCR Location Map" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="luxury-card h-100">
                    <span class="section-eyebrow">Direct Reservation Enquiry</span>
                    <h2 class="section-heading h3 mb-3">Send a Booking Enquiry</h2>
                    <?php
                    $selectedCategory = 'Deluxe Rooms';
                    $formSource = 'homepage_bottom';
                    require __DIR__ . '/includes/booking-form.php';
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Strong Final CTA Banner -->
<section class="py-5 bg-navy text-white text-center">
    <div class="container py-2">
        <span class="section-eyebrow text-gold">Direct Reservations &amp; Group Stays</span>
        <h2 class="section-heading text-white mb-3">Ready to Plan Your Stay in <?= e(setting('city_region', 'Vrindavan')) ?>?</h2>
        <p class="text-beige mx-auto mb-4" style="max-width: 640px;">
            Connect directly with JS Grand Inn for instant room availability, family bookings, and custom stay enquiries.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a href="<?= e($waDefaultUrl) ?>" target="_blank" rel="noopener" class="btn btn-success btn-lg px-4 fw-semibold jsg-track-whatsapp">
                <i class="fa-brands fa-whatsapp me-2"></i>WhatsApp Us Now
            </a>
            <a href="<?= e($phoneHref) ?>" class="btn btn-gold btn-lg px-4 fw-semibold jsg-track-call">
                <i class="fa-solid fa-phone me-2"></i>Call <?= e($phonePrimary) ?>
            </a>
            <a href="<?= e(url('booking.php')) ?>" class="btn btn-outline-light btn-lg px-4 fw-semibold">
                Booking Enquiry Form
            </a>
        </div>
    </div>
</section>

<!-- Gallery Lightbox Modal -->
<div class="modal fade" id="galleryLightboxModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-navy text-white border-gold">
            <div class="modal-header border-white-10">
                <h5 class="modal-title font-serif text-gold" id="lightboxTitle">JS Grand Inn</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-2 text-center">
                <img id="lightboxImage" src="" alt="" class="img-fluid rounded">
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
