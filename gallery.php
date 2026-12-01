<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'gallery';
$canonicalPath = 'gallery.php';
$pageTitle = 'Photo Gallery | ' . setting('hotel_name', 'Hotel JS Grand Inn') . ' ' . setting('city_region', 'Vrindavan');
$pageDescription = 'Browse photographs of Hotel JS Grand Inn in Vrindavan: guest rooms, clean bathrooms, lobby reception, hotel exterior and in-house dining.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Photo Gallery', 'url' => 'gallery.php'],
];

$pdo = get_pdo();
$photos = $pdo->query('SELECT * FROM gallery ORDER BY sort_order ASC, id ASC')->fetchAll();
$categories = ['Rooms', 'Exterior & Lobby', 'Restaurant', 'Facilities'];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Photo Gallery</li>
            </ol>
        </nav>
        <h1 class="display-5 fw-bold mb-2">Photo Gallery</h1>
        <p class="text-beige mb-0">Explore our guest rooms, lobby, restaurant, and facilities at JS Grand Inn.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="d-flex flex-wrap gap-2 justify-content-center mb-4">
            <button type="button" class="btn filter-pill-btn jsg-gallery-filter active" data-category="all">All Photos</button>
            <?php foreach ($categories as $cat): ?>
                <button type="button" class="btn filter-pill-btn jsg-gallery-filter" data-category="<?= e($cat) ?>">
                    <?= e($cat) ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="row g-3 g-md-4">
            <?php foreach ($photos as $photo): ?>
                <div class="col-sm-6 col-lg-4 jsg-gallery-item" data-category="<?= e($photo['category']) ?>">
                    <div class="gallery-tile jsg-lightbox-trigger" data-src="<?= e(asset_url($photo['image_path'])) ?>" data-title="<?= e($photo['title']) ?>">
                        <img src="<?= e(asset_url($photo['image_path'])) ?>" alt="<?= e($photo['alt_text']) ?>" loading="lazy">
                        <div class="gallery-caption">
                            <span class="badge text-navy mb-1" style="background-color:var(--gold-400);"><?= e($photo['category']) ?></span>
                            <div class="fw-semibold small"><?= e($photo['title']) ?></div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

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
