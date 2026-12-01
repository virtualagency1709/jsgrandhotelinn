<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'privacy';
$canonicalPath = 'privacy-policy.php';
$pageTitle = 'Privacy Policy | ' . setting('hotel_name', 'JS Grand Inn');
$pageDescription = 'Privacy Policy of Hotel JS Grand Inn, Vrindavan explaining how guest enquiry, contact, and food order information is handled.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Privacy Policy', 'url' => 'privacy-policy.php'],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Privacy Policy</h1>
        <p class="text-beige mb-0">How JS Grand Inn collects, uses, and protects your guest enquiry data.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="luxury-card p-4 p-lg-5">
            <h2 class="h4 font-serif fw-bold text-navy mb-3">1. Information We Collect</h2>
            <p class="text-muted lh-lg mb-4">
                When you submit a room booking enquiry, contact request, or in-room food order on <?= e(setting('hotel_name', 'JS Grand Inn')) ?>, we collect the details you voluntarily provide, including your name, mobile number, email address (optional), stay dates, room preference, room number (for food orders), and special requests.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">2. How We Use Your Information</h2>
            <p class="text-muted lh-lg mb-4">
                Your contact and booking enquiry details are used strictly to check room availability, communicate tariff quotations, process food orders, coordinate guest check-in, and respond to your questions via phone, email, or WhatsApp. We do not sell or rent guest data to third parties.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">3. WhatsApp &amp; Analytics</h2>
            <p class="text-muted lh-lg mb-4">
                When you choose to initiate a WhatsApp enquiry or food order, your formatted message is shared directly with our official hotel WhatsApp desk. If analytics cookies (such as Google Analytics 4) are enabled by the hotel, anonymous usage metrics may be collected to improve website performance.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">4. Data Security &amp; Contact</h2>
            <p class="text-muted lh-lg mb-0">
                We apply standard security safeguards including CSRF protection, prepared database queries, and restricted administrative access. For data update or deletion requests, please contact our front desk at <a href="mailto:<?= e(setting('email_primary')) ?>"><?= e(setting('email_primary')) ?></a> or call <?= e(setting('phone_primary')) ?>.
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
