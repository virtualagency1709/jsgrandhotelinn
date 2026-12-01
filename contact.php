<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'contact';
$canonicalPath = 'contact.php';
$pageTitle = 'Contact Us | Location & Phone | ' . setting('hotel_name', 'Hotel JS Grand Inn');
$pageDescription = 'Contact Hotel JS Grand Inn at S-2/89, Rukmani Vihar, Near Gol Chowk, Vrindavan - 281121. Call +91 84343 43410 or +91 92586 50665, or message on WhatsApp.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Contact Us', 'url' => 'contact.php'],
];

$phonePrimary = setting('phone_primary', '+91 98000 00000');
$phoneSecondary = setting('phone_secondary', '');
$phoneHref = 'tel:' . preg_replace('/[^+\d]/', '', $phonePrimary);
$emailPrimary = setting('email_primary', 'info@jsgrandinn.example');
$waDefaultUrl = whatsapp_url(build_whatsapp_booking_message());

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Contact JS Grand Inn</h1>
        <p class="text-beige mb-0">Our 24/7 front desk team in <?= e(setting('city_region', 'Vrindavan')) ?> is ready to help with stays, group enquiries, and directions.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 mb-5">
            <div class="col-md-4">
                <div class="luxury-card h-100">
                    <div class="icon-box-gold"><i class="fa-solid fa-location-dot"></i></div>
                    <h4 class="font-serif fw-bold text-navy mb-2">Hotel Address</h4>
                    <p class="small text-muted mb-3"><?= e(setting('hotel_address')) ?></p>
                    <a href="<?= e(setting('google_maps_link')) ?>" target="_blank" rel="noopener" class="small fw-semibold text-navy text-decoration-none">
                        Get Directions <i class="fa-solid fa-arrow-right ms-1 text-gold"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="luxury-card h-100">
                    <div class="icon-box-gold"><i class="fa-solid fa-phone"></i></div>
                    <h4 class="font-serif fw-bold text-navy mb-2">Phone &amp; Front Desk</h4>
                    <p class="small text-muted mb-1">
                        Primary: <a href="<?= e($phoneHref) ?>" class="fw-semibold text-navy text-decoration-none jsg-track-call"><?= e($phonePrimary) ?></a>
                    </p>
                    <?php if ($phoneSecondary !== ''): ?>
                        <p class="small text-muted mb-3">
                            Reception: <a href="tel:<?= e(preg_replace('/[^+\d]/', '', $phoneSecondary)) ?>" class="fw-semibold text-navy text-decoration-none jsg-track-call"><?= e($phoneSecondary) ?></a>
                        </p>
                    <?php endif; ?>
                    <a href="<?= e($waDefaultUrl) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-success fw-semibold jsg-track-whatsapp">
                        <i class="fa-brands fa-whatsapp me-1"></i>WhatsApp Us
                    </a>
                </div>
            </div>
            <div class="col-md-4">
                <div class="luxury-card h-100">
                    <div class="icon-box-gold"><i class="fa-solid fa-envelope"></i></div>
                    <h4 class="font-serif fw-bold text-navy mb-2">Email &amp; Hours</h4>
                    <p class="small text-muted mb-1">
                        Email: <a href="mailto:<?= e($emailPrimary) ?>" class="fw-semibold text-navy text-decoration-none"><?= e($emailPrimary) ?></a>
                    </p>
                    <p class="small text-muted mb-0">24/7 Guest Support &bull; Check-in <?= e(setting('check_in_time', '12:00 PM')) ?> / Check-out <?= e(setting('check_out_time', '11:00 AM')) ?></p>
                </div>
            </div>
        </div>

        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6">
                <div class="luxury-card h-100 border-top border-4 border-gold">
                    <span class="section-eyebrow">Send a Message</span>
                    <h2 class="h3 font-serif fw-bold text-navy mb-3">Direct Contact Form</h2>
                    <form id="jsgContactForm" method="post" action="<?= e(url('api/submit-contact.php')) ?>">
                        <?= csrf_field() ?>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-navy">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" required maxlength="120">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-navy">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" class="form-control" required maxlength="25">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-navy">Email Address</label>
                                <input type="email" name="email" class="form-control" maxlength="150">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold text-navy">Subject <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" placeholder="Room enquiry / Group stay / Feedback" required maxlength="180">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold text-navy">Message <span class="text-danger">*</span></label>
                                <textarea name="message" class="form-control" rows="4" required maxlength="2000"></textarea>
                            </div>
                            <div class="col-12">
                                <button type="submit" class="btn btn-gold fw-semibold px-4 py-2">
                                    <i class="fa-solid fa-paper-plane me-2"></i>Send Message
                                </button>
                                <div id="jsgContactFeedback"></div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="luxury-card h-100 p-2">
                    <div class="ratio ratio-4x3 h-100 rounded-3 overflow-hidden">
                        <iframe src="<?= e(setting('google_maps_embed')) ?>" title="JS Grand Inn Location on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
