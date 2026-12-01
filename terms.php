<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'terms';
$canonicalPath = 'terms.php';
$pageTitle = 'Terms & Conditions | ' . setting('hotel_name', 'JS Grand Inn');
$pageDescription = 'Terms and Conditions for room enquiries, check-in/check-out policies, identification requirements, and dining at Hotel JS Grand Inn, Vrindavan.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Terms & Conditions', 'url' => 'terms.php'],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Terms &amp; Conditions</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Terms &amp; Conditions</h1>
        <p class="text-beige mb-0">Stay guidelines, booking enquiry policy, and guest house rules at JS Grand Inn.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="luxury-card p-4 p-lg-5">
            <h2 class="h4 font-serif fw-bold text-navy mb-3">1. Booking Enquiries &amp; Confirmation</h2>
            <p class="text-muted lh-lg mb-4">
                Submitting the online booking enquiry form or sending a WhatsApp message constitutes an availability enquiry only and does not represent an automatically confirmed reservation. A booking is confirmed only after verification and confirmation by the <?= e(setting('hotel_name', 'JS Grand Inn')) ?> front desk team.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">2. Check-in, Check-out &amp; Valid Identification</h2>
            <p class="text-muted lh-lg mb-4">
                Standard check-in time is <?= e(setting('check_in_time', '12:00 PM')) ?> and check-out time is <?= e(setting('check_out_time', '11:00 AM')) ?> (subject to early check-in / late check-out availability). In compliance with local hospitality regulations in Delhi NCR, all adult guests must present a valid government-issued photo ID (such as Aadhaar Card, Passport, Driving Licence, or Voter ID) at check-in.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">3. Pricing &amp; Restaurant Orders</h2>
            <p class="text-muted lh-lg mb-4">
                Displayed room tariffs and menu prices are indicative and subject to applicable taxes or seasonal updates confirmed at the time of booking. Food orders placed via the menu tray are prepared fresh after confirmation with our restaurant/room service desk.
            </p>

            <h2 class="h4 font-serif fw-bold text-navy mb-3">4. Guest Conduct &amp; Property Care</h2>
            <p class="text-muted lh-lg mb-0">
                Guests are requested to maintain peaceful conduct for the comfort of fellow residents and take reasonable care of room furnishings and amenities. Any damage to hotel property may be chargeable at actual repair or replacement cost.
            </p>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
