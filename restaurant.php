<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/functions.php';

$currentPage = 'restaurant';
$canonicalPath = 'restaurant.php';
$pageTitle = 'Restaurant & Food Menu | Order Food Online | ' . setting('hotel_name', 'JS Grand Inn');
$pageDescription = 'Explore Hotel JS Grand Inn Restaurant & Food Menu in Vrindavan: Breakfast, Lunch, Dinner, Snacks, Beverages, Veg & Non-Veg dishes with instant in-room WhatsApp ordering.';
$breadcrumbs = [
    ['label' => 'Home', 'url' => ''],
    ['label' => 'Restaurant & Food Menu', 'url' => 'restaurant.php'],
];

$pdo = get_pdo();
$categories = $pdo->query('SELECT * FROM food_categories WHERE is_active = 1 ORDER BY sort_order ASC, id ASC')->fetchAll();
$items = $pdo->query(
    'SELECT fi.*, fc.slug AS category_slug, fc.name AS category_name
     FROM food_items fi
     JOIN food_categories fc ON fc.id = fi.category_id
     WHERE fi.is_available = 1 AND fc.is_active = 1
     ORDER BY fc.sort_order ASC, fi.sort_order ASC, fi.id ASC'
)->fetchAll();

$extraScripts = '<script src="' . e(asset_url('assets/js/restaurant.min.js')) . '?v=1.0.0"></script>';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item"><a href="<?= e(url('index.php')) ?>">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Restaurant &amp; Food Menu</li>
            </ol>
        </nav>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
            <div>
                <h1 class="display-5 fw-bold mb-2">Restaurant &amp; Food Menu</h1>
                <p class="text-beige mb-0">Freshly prepared Breakfast, Lunch, Dinner, Snacks &amp; Beverages — delivered hot to your room.</p>
            </div>
            <a href="#orderTrayCard" class="btn btn-gold fw-semibold d-lg-none">
                <i class="fa-solid fa-basket-shopping me-2"></i>Your Order (<span id="mobileCartCount">0</span>)
            </a>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <!-- Category & Dietary Filter Controls -->
        <div class="row g-3 align-items-center mb-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn filter-pill-btn jsg-menu-filter active" data-filter="all">All Dishes</button>
                    <?php foreach ($categories as $cat): ?>
                        <button type="button" class="btn filter-pill-btn jsg-menu-filter" data-filter="<?= e($cat['slug']) ?>">
                            <?= e($cat['name']) ?>
                        </button>
                    <?php endforeach; ?>
                    <button type="button" class="btn filter-pill-btn jsg-menu-filter" data-filter="veg">
                        <i class="fa-solid fa-circle text-success me-1" style="font-size:0.65rem;"></i>Vegetarian
                    </button>
                    <button type="button" class="btn filter-pill-btn jsg-menu-filter" data-filter="non-veg">
                        <i class="fa-solid fa-circle text-danger me-1" style="font-size:0.65rem;"></i>Non-Vegetarian
                    </button>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="fa-solid fa-magnifying-glass text-gold"></i></span>
                    <input type="search" id="menuSearchInput" class="form-control border-start-0" placeholder="Search dishes (e.g., Paneer, Chai, Thali)...">
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Left: Food Menu Grid -->
            <div class="col-lg-8">
                <div class="row g-3 g-md-4">
                    <?php foreach ($items as $item): ?>
                        <div class="col-sm-6 jsg-food-card"
                             data-category="<?= e($item['category_slug']) ?>"
                             data-diet="<?= e($item['dietary_type']) ?>"
                             data-name="<?= e($item['name']) ?>"
                             data-desc="<?= e($item['description'] ?? '') ?>">
                            <div class="food-card">
                                <div class="food-img-wrap">
                                    <img src="<?= e(asset_url($item['image_path'] ?: 'assets/images/food/veg-thali.jpg')) ?>" alt="<?= e($item['name']) ?>" loading="lazy">
                                    <span class="room-category-badge"><?= e($item['category_name']) ?></span>
                                </div>
                                <div class="p-3 d-flex flex-column flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="diet-mark <?= $item['dietary_type'] === 'Veg' ? 'diet-mark-veg' : 'diet-mark-nonveg' ?>">
                                            <span class="diet-dot"></span><?= e($item['dietary_type']) ?>
                                        </span>
                                        <span class="fs-5 fw-bold text-navy"><?= e(format_price($item['price'])) ?></span>
                                    </div>
                                    <h3 class="h5 font-serif fw-bold text-navy mb-1"><?= e($item['name']) ?></h3>
                                    <p class="small text-muted mb-3 flex-grow-1"><?= e($item['description'] ?? '') ?></p>
                                    <button type="button"
                                            class="btn btn-gold btn-sm fw-semibold w-100 py-2 jsg-add-to-order"
                                            data-id="<?= (int) $item['id'] ?>"
                                            data-name="<?= e($item['name']) ?>"
                                            data-price="<?= e((string) $item['price']) ?>"
                                            data-diet="<?= e($item['dietary_type']) ?>">
                                        <i class="fa-solid fa-plus me-1"></i>Add to Order
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div id="emptyMenuState" class="luxury-card text-center py-5 d-none mt-3">
                    <i class="fa-solid fa-plate-wheat fs-2 text-gold mb-2"></i>
                    <h5 class="font-serif text-navy">No matching dishes found</h5>
                    <p class="small text-muted mb-0">Try selecting "All Dishes" or clearing your search filter.</p>
                </div>
            </div>

            <!-- Right: Sticky Order Summary & Checkout Form -->
            <div class="col-lg-4">
                <div class="luxury-card border-top border-4 border-gold sticky-lg-top" id="orderTrayCard" style="top: 95px;">
                    <div class="d-flex justify-content-between align-items-center pb-2 border-bottom mb-3">
                        <h2 class="h4 font-serif fw-bold text-navy mb-0">
                            <i class="fa-solid fa-bag-shopping text-gold me-2"></i>Your Food Order
                        </h2>
                        <span class="badge bg-navy text-gold rounded-pill px-3 py-2">
                            <span id="foodCartCountBadge">0</span> Items
                        </span>
                    </div>

                    <div id="foodCartItems" class="mb-3" style="max-height: 290px; overflow-y: auto;"></div>

                    <div class="d-flex justify-content-between align-items-center py-2 px-3 bg-beige rounded-3 mb-3">
                        <span class="fw-semibold text-navy">Total Amount</span>
                        <span class="fs-4 font-serif fw-bold text-navy" id="foodCartSubtotal"><?= e(setting('price_currency_symbol', '₹')) ?>0</span>
                    </div>

                    <form id="foodOrderForm" method="post" action="<?= e(url('api/submit-food-order.php')) ?>">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <label class="form-label small fw-semibold text-navy mb-1">Guest / Customer Name <span class="text-danger">*</span></label>
                            <input type="text" name="customer_name" class="form-control form-control-sm" placeholder="Your full name" required maxlength="120">
                        </div>
                        <div class="row g-2 mb-2">
                            <div class="col-5">
                                <label class="form-label small fw-semibold text-navy mb-1">Room No.</label>
                                <input type="text" name="room_number" class="form-control form-control-sm" placeholder="e.g. 104 / Dine-in" maxlength="30">
                            </div>
                            <div class="col-7">
                                <label class="form-label small fw-semibold text-navy mb-1">Mobile Number <span class="text-danger">*</span></label>
                                <input type="tel" name="mobile" class="form-control form-control-sm" placeholder="10-digit mobile" required maxlength="25">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-navy mb-1">Special Instructions</label>
                            <textarea name="special_instructions" class="form-control form-control-sm" rows="2" placeholder="Less spicy, extra butter naan, cutlery needed, etc." maxlength="600"></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100 fw-semibold py-2">
                            <i class="fa-brands fa-whatsapp me-2"></i>Place Order via WhatsApp
                        </button>
                        <div id="foodOrderFeedback"></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
