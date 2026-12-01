<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'rooms';
$canonicalPath = 'rooms.php';
$pageTitle = 'Our Rooms | AC, Non-AC, Deluxe & Family Rooms | ' . setting('hotel_name', 'Hotel JS Grand Inn');
$pageDescription = 'Browse AC Rooms, Non-AC Rooms, Deluxe Rooms and Family Rooms at Hotel JS Grand Inn, Rukmani Vihar, Vrindavan. View tariffs, bed configurations, and enquire directly.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Our Rooms', 'url' => 'rooms.php'],
];

$allRooms = get_active_rooms(false);
$selectedCat = clean_str($_GET['category'] ?? 'all', 60);
$categories = ['AC Rooms', 'Non-AC Rooms', 'Deluxe Rooms', 'Family Rooms'];

$filteredRooms = $allRooms;
if ($selectedCat !== 'all' && in_array($selectedCat, $categories, true)) {
    $filteredRooms = array_values(array_filter($allRooms, static fn($r) => $r['category'] === $selectedCat));
}

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Our Rooms</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Our Rooms &amp; Accommodation</h1>
        <p class="text-beige mb-0">Thoughtfully appointed AC Rooms, Non-AC Rooms, Deluxe Rooms &amp; Family Rooms in <?= e(setting('city_region', 'Vrindavan')) ?>.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Category Filter Pills -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div class="d-flex flex-wrap gap-2">
                <a href="<?= e(url('rooms.php')) ?>" class="btn filter-pill-btn <?= $selectedCat === 'all' ? 'active' : '' ?>">All Rooms</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="<?= e(url('rooms.php?category=' . rawurlencode($cat))) ?>" class="btn filter-pill-btn <?= $selectedCat === $cat ? 'active' : '' ?>">
                        <?= e($cat) ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="small text-muted">
                <i class="fa-regular fa-clock text-gold me-1"></i>
                Check-in: <strong><?= e(setting('check_in_time', '12:00 PM')) ?></strong> &bull;
                Check-out: <strong><?= e(setting('check_out_time', '11:00 AM')) ?></strong>
            </div>
        </div>

        <?php if (empty($filteredRooms)): ?>
            <div class="luxury-card text-center py-5">
                <h4 class="font-serif text-navy">No rooms currently listed under this filter.</h4>
                <a href="<?= e(url('rooms.php')) ?>" class="btn btn-gold mt-3">Show All Rooms</a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($filteredRooms as $room): ?>
                    <div class="col-md-6 col-lg-6 col-xl-3">
                        <?php require __DIR__ . '/includes/room-card.php'; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Room Standard Inclusions Note -->
        <div class="luxury-card bg-beige mt-5">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <h3 class="h4 font-serif fw-bold text-navy mb-2">Included Across Our Guest Rooms</h3>
                    <p class="small text-muted mb-3">Every stay at JS Grand Inn is backed by our commitment to comfort and cleanliness:</p>
                    <div class="row g-2 small text-navy">
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Comfortable Beds</div>
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Clean Bathrooms</div>
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Geyser / Hot Water</div>
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Free Drinking Water Bottle</div>
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Room Service &amp; Housekeeping</div>
                        <div class="col-sm-6 col-md-4"><i class="fa-solid fa-check text-gold me-2"></i>Storage Facilities</div>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="<?= e(whatsapp_url(build_whatsapp_booking_message())) ?>" target="_blank" rel="noopener" class="btn btn-success px-4 py-2 fw-semibold jsg-track-whatsapp">
                        <i class="fa-brands fa-whatsapp me-2"></i>Ask Availability on WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
