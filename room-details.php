<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$slug = clean_str($_GET['slug'] ?? '', 120);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

$room = get_room_by_slug_or_id($slug !== '' ? $slug : null, $id);
if (!$room) {
    $all = get_active_rooms(false);
    $room = $all[0] ?? null;
}

if (!$room) {
    header('Location: ' . url('rooms.php'));
    exit;
}

$currentPage = 'rooms';
$canonicalPath = 'room-details.php?slug=' . rawurlencode($room['slug']);
$pageTitle = !empty($room['meta_title']) ? $room['meta_title'] : ($room['name'] . ' | ' . setting('hotel_name', 'JS Grand Inn'));
$pageDescription = !empty($room['meta_description']) ? $room['meta_description'] : $room['short_description'];
$ogImage = full_url($room['primary_image']);
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Our Rooms', 'url' => 'rooms.php'],
    ['label' => $room['name'], 'url' => $canonicalPath],
];

$waMsg = build_whatsapp_booking_message(['room_type' => $room['category']]);

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= e(url('rooms.php')) ?>">Our Rooms</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= e($room['name']) ?></li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <span class="badge bg-gold text-navy mb-2" style="background-color:var(--gold-400);"><?= e($room['category']) ?></span>
                <h1 class="display-5 fw-bold mb-1"><?= e($room['name']) ?></h1>
                <p class="text-beige mb-0"><?= e($room['short_description']) ?></p>
            </div>
            <div class="text-md-end">
                <div class="fs-2 font-serif fw-bold text-gold lh-1"><?= e(format_price($room['price_per_night'])) ?></div>
                <small class="text-beige">per night (indicative tariff)</small>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <!-- Left Column: Photos, Description & Amenities -->
            <div class="col-lg-7">
                <!-- Photo Carousel -->
                <div id="roomGalleryCarousel" class="carousel slide rounded-4 overflow-hidden shadow-lg mb-4" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <?php $imgs = !empty($room['images']) ? $room['images'] : [['image_path' => $room['primary_image'], 'alt_text' => $room['name']]]; ?>
                        <?php foreach ($imgs as $idx => $img): ?>
                            <div class="carousel-item <?= $idx === 0 ? 'active' : '' ?>">
                                <img src="<?= e(asset_url($img['image_path'])) ?>" class="d-block w-100" style="aspect-ratio:16/10;object-fit:cover;" alt="<?= e($img['alt_text']) ?>">
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($imgs) > 1): ?>
                        <button class="carousel-control-prev" type="button" data-bs-target="#roomGalleryCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#roomGalleryCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    <?php endif; ?>
                </div>

                <!-- Thumbnail Strip -->
                <?php if (count($imgs) > 1): ?>
                    <div class="d-flex gap-2 mb-4 flex-wrap">
                        <?php foreach ($imgs as $idx => $img): ?>
                            <button type="button" data-bs-target="#roomGalleryCarousel" data-bs-slide-to="<?= $idx ?>" class="p-0 border rounded overflow-hidden" style="width:92px;height:64px;">
                                <img src="<?= e(asset_url($img['image_path'])) ?>" alt="<?= e($img['alt_text']) ?>" class="w-100 h-100 object-fit-cover">
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <!-- Room Specs Bar -->
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="p-3 bg-beige rounded-3 border h-100">
                            <div class="small text-muted">Bed Configuration</div>
                            <div class="fw-bold text-navy mt-1"><i class="fa-solid fa-bed text-gold me-2"></i><?= e($room['bed_info']) ?></div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-beige rounded-3 border h-100">
                            <div class="small text-muted">Maximum Capacity</div>
                            <div class="fw-bold text-navy mt-1"><i class="fa-solid fa-users text-gold me-2"></i>Up to <?= (int) $room['max_guests'] ?> Guests</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="p-3 bg-beige rounded-3 border h-100">
                            <div class="small text-muted"><?= !empty($room['room_size']) ? 'Room Size' : 'Category' ?></div>
                            <div class="fw-bold text-navy mt-1">
                                <i class="fa-solid fa-maximize text-gold me-2"></i>
                                <?= !empty($room['room_size']) ? e($room['room_size']) : e($room['category']) ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Description -->
                <div class="luxury-card mb-4">
                    <h2 class="h4 font-serif fw-bold text-navy mb-3">Room Overview</h2>
                    <p class="text-muted lh-lg mb-3"><?= nl2br(e($room['description'])) ?></p>
                    <div class="p-3 rounded-3 bg-beige small text-navy">
                        <strong>Check-in &amp; Check-out:</strong> Check-in from <?= e($room['check_in_time']) ?> &bull; Check-out by <?= e($room['check_out_time']) ?>. Valid government photo ID required at check-in.
                    </div>
                </div>

                <!-- Amenities -->
                <div class="luxury-card">
                    <h2 class="h4 font-serif fw-bold text-navy mb-3">Room Amenities &amp; Facilities</h2>
                    <div class="row g-3">
                        <?php foreach ($room['amenities'] as $am): ?>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="text-gold"><i class="<?= e($am['icon_class']) ?>"></i></span>
                                    <span class="small fw-medium text-navy"><?= e($am['amenity_name']) ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Right Column: Sticky Direct Booking Enquiry Form -->
            <div class="col-lg-5">
                <div class="luxury-card border-top border-4 border-gold sticky-lg-top" style="top: 95px;">
                    <span class="section-eyebrow">Direct Enquiry</span>
                    <h2 class="h4 font-serif fw-bold text-navy mb-1">Enquire About <?= e($room['name']) ?></h2>
                    <p class="small text-muted mb-3">Send an availability enquiry directly to our front desk or connect instantly via WhatsApp.</p>
                    <?php
                    $selectedCategory = $room['category'];
                    $formSource = 'room_details_' . $room['slug'];
                    require __DIR__ . '/includes/booking-form.php';
                    ?>
                    <hr class="my-3">
                    <div class="d-grid gap-2">
                        <a href="<?= e(whatsapp_url($waMsg)) ?>" target="_blank" rel="noopener" class="btn btn-success fw-semibold jsg-track-whatsapp">
                            <i class="fa-brands fa-whatsapp me-2"></i>Instant WhatsApp Room Enquiry
                        </a>
                        <a href="tel:<?= e(preg_replace('/[^+\d]/', '', setting('phone_primary'))) ?>" class="btn btn-outline-dark fw-semibold jsg-track-call">
                            <i class="fa-solid fa-phone me-2 text-gold"></i>Call <?= e(setting('phone_primary')) ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
