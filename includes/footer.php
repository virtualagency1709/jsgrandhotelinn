<?php
declare(strict_types=1);

$hotelName = setting('hotel_name', 'Hotel JS Grand Inn');
$phonePrimary = setting('phone_primary', '+91 84343 43410');
$phoneSecondary = setting('phone_secondary', '+91 92586 50665');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);
$phoneSecHref = 'tel:' . preg_replace('/[^+\d]/', '', $phoneSecondary);
$emailPrimary = setting('email_primary', 'info@jsgrandinn.example');
$addressLine = setting('hotel_address', 'S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121');
$waDefaultUrl = whatsapp_url(build_whatsapp_booking_message());

$socialLinks = [
    ['url' => setting('facebook_url', ''),  'icon' => 'fa-brands fa-facebook-f', 'label' => 'Facebook'],
    ['url' => setting('instagram_url', ''), 'icon' => 'fa-brands fa-instagram',  'label' => 'Instagram'],
    ['url' => setting('twitter_url', ''),   'icon' => 'fa-brands fa-x-twitter',  'label' => 'X (Twitter)'],
    ['url' => setting('youtube_url', ''),   'icon' => 'fa-brands fa-youtube',    'label' => 'YouTube'],
];
?>
<footer class="site-footer bg-navy text-white pt-5 pb-4 mt-auto">
    <div class="container">
        <div class="row g-4 pb-4 border-bottom border-white-10">
            <!-- Brand Column -->
            <div class="col-lg-4 col-md-6">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="brand-crest">JS</span>
                    <div>
                        <h5 class="mb-0 font-serif text-gold fw-bold fs-4"><?= e($hotelName) ?></h5>
                        <small class="text-beige"><?= e(setting('hotel_tagline', 'Your Comfort, Our Priority')) ?></small>
                    </div>
                </div>
                <p class="text-white-75 small lh-lg mb-3">
                    Experience peaceful AC &amp; Non-AC accommodation, hygienic bathrooms with geyser hot water, delicious in-house dining, and warm 24/7 hospitality at <?= e($hotelName) ?> in <?= e(setting('city_region', 'Vrindavan')) ?>.
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    <?php foreach ($socialLinks as $social): ?>
                        <?php if (trim($social['url']) !== ''): ?>
                            <a href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= e($social['label']) ?>" class="social-circle">
                                <i class="<?= e($social['icon']) ?>"></i>
                            </a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-2 col-md-6 col-6">
                <h6 class="text-gold text-uppercase small fw-bold letter-spacing-1 mb-3">Quick Links</h6>
                <ul class="list-unstyled footer-links small d-grid gap-2">
                    <li><a href="<?= e(url('index.php')) ?>">Home</a></li>
                    <li><a href="<?= e(url('about.php')) ?>">About Us</a></li>
                    <li><a href="<?= e(url('rooms.php')) ?>">Our Rooms</a></li>
                    <li><a href="<?= e(url('facilities.php')) ?>">Hotel Facilities</a></li>
                    <li><a href="<?= e(url('restaurant.php')) ?>">Restaurant &amp; Menu</a></li>
                    <li><a href="<?= e(url('gallery.php')) ?>">Photo Gallery</a></li>
                </ul>
            </div>

            <!-- Room Categories & Booking -->
            <div class="col-lg-3 col-md-6 col-6">
                <h6 class="text-gold text-uppercase small fw-bold letter-spacing-1 mb-3">Accommodation</h6>
                <ul class="list-unstyled footer-links small d-grid gap-2">
                    <li><a href="<?= e(room_url('ac-rooms')) ?>">AC Rooms</a></li>
                    <li><a href="<?= e(room_url('non-ac-rooms')) ?>">Non-AC Rooms</a></li>
                    <li><a href="<?= e(room_url('deluxe-rooms')) ?>">Deluxe Rooms</a></li>
                    <li><a href="<?= e(room_url('family-rooms')) ?>">Family Rooms</a></li>
                    <li><a href="<?= e(url('booking.php')) ?>">Booking Enquiry</a></li>
                    <li><a href="<?= e(url('contact.php')) ?>">Contact &amp; Directions</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="col-lg-3 col-md-6">
                <h6 class="text-gold text-uppercase small fw-bold letter-spacing-1 mb-3">Reception &amp; Address</h6>
                <ul class="list-unstyled small text-white-75 d-grid gap-2 mb-3">
                    <li class="d-flex gap-2">
                        <i class="fa-solid fa-location-dot text-gold mt-1"></i>
                        <span><?= e($addressLine) ?></span>
                    </li>
                    <li>
                        <a href="<?= e($phoneHref) ?>" class="text-white-75 text-decoration-none jsg-track-call">
                            <i class="fa-solid fa-phone text-gold me-2"></i><?= e($phonePrimary) ?>
                        </a>
                    </li>
                    <?php if ($phoneSecondary !== ''): ?>
                        <li>
                            <a href="<?= e($phoneSecHref) ?>" class="text-white-75 text-decoration-none jsg-track-call">
                                <i class="fa-solid fa-phone-volume text-gold me-2"></i><?= e($phoneSecondary) ?>
                            </a>
                        </li>
                    <?php endif; ?>
                    <li>
                        <a href="mailto:<?= e($emailPrimary) ?>" class="text-white-75 text-decoration-none">
                            <i class="fa-solid fa-envelope text-gold me-2"></i><?= e($emailPrimary) ?>
                        </a>
                    </li>
                    <li>
                        <i class="fa-regular fa-clock text-gold me-2"></i>Check-in: <?= e(setting('check_in_time', '12:00 PM')) ?> | Check-out: <?= e(setting('check_out_time', '11:00 AM')) ?>
                    </li>
                </ul>
                <a href="<?= e($waDefaultUrl) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-gold w-100 fw-semibold py-2 jsg-track-whatsapp">
                    <i class="fa-brands fa-whatsapp me-2"></i>Enquire on WhatsApp
                </a>
            </div>
        </div>

        <div class="row align-items-center pt-3 small text-white-50">
            <div class="col-md-6 text-center text-md-start mb-2 mb-md-0">
                &copy; <?= date('Y') ?> <?= e($hotelName) ?>, <?= e(setting('city_region', 'Vrindavan')) ?>. All rights reserved.
            </div>
            <div class="col-md-6 text-center text-md-end">
                <a href="<?= e(url('privacy-policy.php')) ?>" class="text-white-50 text-decoration-none me-3">Privacy Policy</a>
                <a href="<?= e(url('terms.php')) ?>" class="text-white-50 text-decoration-none me-3">Terms &amp; Conditions</a>
                <a href="<?= e(url('admin/index.php')) ?>" class="text-white-50 text-decoration-none">Admin</a>
            </div>
        </div>
    </div>
</footer>

<!-- Floating Action Buttons (Call Now & WhatsApp) -->
<div class="floating-cta-stack" aria-label="Quick Contact Actions">
    <a href="<?= e($phoneHref) ?>" class="floating-btn floating-call jsg-track-call" title="Call <?= e($hotelName) ?>" aria-label="Call <?= e($hotelName) ?>">
        <i class="fa-solid fa-phone"></i>
        <span class="floating-label">Call Now</span>
    </a>
    <a href="<?= e($waDefaultUrl) ?>" target="_blank" rel="noopener" class="floating-btn floating-whatsapp jsg-track-whatsapp" title="Chat on WhatsApp" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp"></i>
        <span class="floating-label">WhatsApp</span>
    </a>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="<?= e(asset_url('assets/js/main.min.js')) ?>?v=1.0.1"></script>
<?php if (!empty($extraScripts)): ?>
    <?= $extraScripts ?>
<?php endif; ?>
</body>
</html>
