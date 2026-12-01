<?php
declare(strict_types=1);

$adminPage = 'food';
$adminTitle = 'Restaurant Menu & Food Orders';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$pdo = get_pdo();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Security check failed.');
        header('Location: ' . url('admin/food-menu.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'save_category') {
        $catName = clean_str($_POST['cat_name'] ?? '', 100);
        $catSort = (int) ($_POST['cat_sort'] ?? 0);
        if ($catName !== '') {
            $slug = slugify($catName);
            $chk = $pdo->prepare('SELECT id FROM food_categories WHERE slug = :s LIMIT 1');
            $chk->execute([':s' => $slug]);
            if ($chk->fetch()) {
                $pdo->prepare('UPDATE food_categories SET name = :n, sort_order = :so WHERE slug = :s')
                    ->execute([':s' => $slug, ':n' => $catName, ':so' => $catSort]);
            } else {
                $pdo->prepare('INSERT INTO food_categories (slug, name, sort_order, is_active) VALUES (:s, :n, :so, 1)')
                    ->execute([':s' => $slug, ':n' => $catName, ':so' => $catSort]);
            }
            set_flash('success', 'Food category saved.');
        }
        header('Location: ' . url('admin/food-menu.php'));
        exit;
    }

    if ($action === 'save_food_item') {
        $itemId = (int) ($_POST['item_id'] ?? 0);
        $catId = (int) ($_POST['category_id'] ?? 0);
        $name = clean_str($_POST['name'] ?? '', 150);
        $desc = clean_str($_POST['description'] ?? '', 600);
        $price = max(0.0, (float) ($_POST['price'] ?? 0));
        $dietary = in_array($_POST['dietary_type'] ?? '', ['Veg', 'Non-Veg'], true) ? $_POST['dietary_type'] : 'Veg';
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isAvailable = isset($_POST['is_available']) ? 1 : 0;
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);

        if ($name === '' || $catId <= 0) {
            set_flash('danger', 'Dish name and category are required.');
            header('Location: ' . url('admin/food-menu.php'));
            exit;
        }

        $imagePath = null;
        if (!empty($_FILES['food_image']['name']) && $_FILES['food_image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $up = upload_image($_FILES['food_image'], 'food', 'dish');
            if ($up['ok']) {
                $imagePath = $up['path'];
            } else {
                set_flash('warning', $up['error']);
            }
        }

        if ($itemId > 0) {
            if ($imagePath !== null) {
                $old = $pdo->prepare('SELECT image_path FROM food_items WHERE id = :id LIMIT 1');
                $old->execute([':id' => $itemId]);
                $oldRow = $old->fetch();
                if ($oldRow && !empty($oldRow['image_path'])) {
                    delete_uploaded_file($oldRow['image_path']);
                }
                $pdo->prepare(
                    'UPDATE food_items SET category_id = :cid, name = :name, description = :desc, price = :price, dietary_type = :diet, image_path = :img, is_featured = :feat, is_available = :avail, sort_order = :sort WHERE id = :id'
                )->execute([
                    ':cid' => $catId, ':name' => $name, ':desc' => $desc, ':price' => $price,
                    ':diet' => $dietary, ':img' => $imagePath, ':feat' => $isFeatured,
                    ':avail' => $isAvailable, ':sort' => $sortOrder, ':id' => $itemId,
                ]);
            } else {
                $pdo->prepare(
                    'UPDATE food_items SET category_id = :cid, name = :name, description = :desc, price = :price, dietary_type = :diet, is_featured = :feat, is_available = :avail, sort_order = :sort WHERE id = :id'
                )->execute([
                    ':cid' => $catId, ':name' => $name, ':desc' => $desc, ':price' => $price,
                    ':diet' => $dietary, ':feat' => $isFeatured, ':avail' => $isAvailable,
                    ':sort' => $sortOrder, ':id' => $itemId,
                ]);
            }
            set_flash('success', 'Menu item updated successfully.');
        } else {
            $slug = slugify($name) . '-' . random_int(100, 999);
            $pdo->prepare(
                'INSERT INTO food_items (category_id, name, slug, description, price, dietary_type, image_path, is_featured, is_available, sort_order)
                 VALUES (:cid, :name, :slug, :desc, :price, :diet, :img, :feat, :avail, :sort)'
            )->execute([
                ':cid' => $catId, ':name' => $name, ':slug' => $slug, ':desc' => $desc, ':price' => $price,
                ':diet' => $dietary, ':img' => $imagePath ?? 'assets/images/food/veg-thali.jpg',
                ':feat' => $isFeatured, ':avail' => $isAvailable, ':sort' => $sortOrder,
            ]);
            set_flash('success', 'New menu item added.');
        }

        header('Location: ' . url('admin/food-menu.php'));
        exit;
    }

    if ($action === 'delete_food_item') {
        $itemId = (int) ($_POST['item_id'] ?? 0);
        if ($itemId > 0) {
            $old = $pdo->prepare('SELECT image_path FROM food_items WHERE id = :id LIMIT 1');
            $old->execute([':id' => $itemId]);
            $oldRow = $old->fetch();
            if ($oldRow && !empty($oldRow['image_path'])) {
                delete_uploaded_file($oldRow['image_path']);
            }
            $pdo->prepare('DELETE FROM food_items WHERE id = :id')->execute([':id' => $itemId]);
            set_flash('success', 'Menu item deleted.');
        }
        header('Location: ' . url('admin/food-menu.php'));
        exit;
    }

    if ($action === 'update_order_status') {
        $orderId = (int) ($_POST['order_id'] ?? 0);
        $status = clean_str($_POST['status'] ?? 'New', 20);
        if ($orderId > 0 && in_array($status, ['New', 'Preparing', 'Delivered', 'Cancelled'], true)) {
            $pdo->prepare('UPDATE food_orders SET status = :st WHERE id = :id')
                ->execute([':st' => $status, ':id' => $orderId]);
            set_flash('success', 'Food order status updated.');
        }
        header('Location: ' . url('admin/food-menu.php#orders'));
        exit;
    }
}

$categories = $pdo->query('SELECT * FROM food_categories ORDER BY sort_order ASC, id ASC')->fetchAll();
$editItemId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editItem = null;
if ($editItemId > 0) {
    $s = $pdo->prepare('SELECT * FROM food_items WHERE id = :id LIMIT 1');
    $s->execute([':id' => $editItemId]);
    $editItem = $s->fetch() ?: null;
}

$items = $pdo->query(
    'SELECT fi.*, fc.name AS category_name
     FROM food_items fi
     JOIN food_categories fc ON fc.id = fi.category_id
     ORDER BY fc.sort_order ASC, fi.sort_order ASC, fi.id ASC'
)->fetchAll();

$orders = $pdo->query('SELECT * FROM food_orders ORDER BY created_at DESC, id DESC LIMIT 40')->fetchAll();
$orderItemsMap = [];
if (!empty($orders)) {
    $ids = array_column($orders, 'id');
    $ph = implode(',', array_fill(0, count($ids), '?'));
    $oiStmt = $pdo->prepare("SELECT * FROM food_order_items WHERE order_id IN ($ph)");
    $oiStmt->execute($ids);
    foreach ($oiStmt->fetchAll() as $oi) {
        $orderItemsMap[$oi['order_id']][] = $oi;
    }
}
?>

<div class="row g-4 mb-4">
    <!-- Left Column: Dish Form + Category Form -->
    <div class="col-lg-4">
        <div class="admin-card p-3 p-lg-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0"><?= $editItem ? 'Edit Menu Dish' : 'Add Menu Dish' ?></h2>
                <?php if ($editItem): ?>
                    <a href="<?= e(url('admin/food-menu.php')) ?>" class="btn btn-sm btn-outline-secondary">+ Add New</a>
                <?php endif; ?>
            </div>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save_food_item">
                <input type="hidden" name="item_id" value="<?= (int) ($editItem['id'] ?? 0) ?>">

                <div class="mb-2">
                    <label class="form-label small fw-semibold">Dish Name *</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= e($editItem['name'] ?? '') ?>" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Category *</label>
                        <select name="category_id" class="form-select form-select-sm" required>
                            <?php foreach ($categories as $c): ?>
                                <option value="<?= (int) $c['id'] ?>" <?= (int) ($editItem['category_id'] ?? 0) === (int) $c['id'] ? 'selected' : '' ?>>
                                    <?= e($c['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Dietary Type *</label>
                        <select name="dietary_type" class="form-select form-select-sm">
                            <option value="Veg" <?= ($editItem['dietary_type'] ?? 'Veg') === 'Veg' ? 'selected' : '' ?>>Veg</option>
                            <option value="Non-Veg" <?= ($editItem['dietary_type'] ?? '') === 'Non-Veg' ? 'selected' : '' ?>>Non-Veg</option>
                        </select>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Price (<?= e(setting('price_currency_symbol', '₹')) ?>) *</label>
                        <input type="number" step="0.01" name="price" class="form-control form-control-sm" value="<?= e((string) ($editItem['price'] ?? '150')) ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= (int) ($editItem['sort_order'] ?? 0) ?>">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Description</label>
                    <textarea name="description" class="form-control form-control-sm" rows="2"><?= e($editItem['description'] ?? '') ?></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Dish Photo (JPG, PNG, WebP)</label>
                    <input type="file" name="food_image" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp">
                </div>
                <div class="d-flex gap-3 mb-3 small">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="dishFeat" <?= ($editItem['is_featured'] ?? 0) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="dishFeat">Featured</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_available" id="dishAvail" <?= ($editItem['is_available'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="dishAvail">Available</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <i class="fa-solid fa-floppy-disk me-2 text-warning"></i><?= $editItem ? 'Update Dish' : 'Add Dish' ?>
                </button>
            </form>
        </div>

        <div class="admin-card p-3 p-lg-4">
            <h3 class="h6 fw-bold mb-3">Add / Update Menu Category</h3>
            <form method="post" class="row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save_category">
                <div class="col-8">
                    <input type="text" name="cat_name" class="form-control form-control-sm" placeholder="e.g. Desserts" required>
                </div>
                <div class="col-4">
                    <input type="number" name="cat_sort" class="form-control form-control-sm" value="6" placeholder="Order">
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-sm btn-outline-dark w-100">Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Right Column: Menu Items Table -->
    <div class="col-lg-8">
        <div class="admin-card p-3 p-lg-4">
            <h2 class="h6 fw-bold mb-3">Restaurant Menu Items (<?= count($items) ?>)</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Dish</th>
                            <th>Category</th>
                            <th>Type</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(asset_url($it['image_path'] ?: 'assets/images/food/veg-thali.jpg')) ?>" alt="" class="rounded" style="width:42px;height:34px;object-fit:cover;">
                                        <div class="fw-semibold"><?= e($it['name']) ?></div>
                                    </div>
                                </td>
                                <td><?= e($it['category_name']) ?></td>
                                <td>
                                    <span class="badge <?= $it['dietary_type'] === 'Veg' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' ?>">
                                        <?= e($it['dietary_type']) ?>
                                    </span>
                                </td>
                                <td class="fw-bold"><?= e(format_price($it['price'])) ?></td>
                                <td><span class="badge <?= $it['is_available'] ? 'bg-success' : 'bg-secondary' ?>"><?= $it['is_available'] ? 'Available' : 'Off' ?></span></td>
                                <td class="text-end">
                                    <a href="<?= e(url('admin/food-menu.php?edit=' . (int) $it['id'])) ?>" class="btn btn-sm btn-outline-dark me-1">Edit</a>
                                    <form method="post" class="d-inline jsg-confirm-delete" data-confirm="Delete <?= e($it['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_food_item">
                                        <input type="hidden" name="item_id" value="<?= (int) $it['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Food Orders Section -->
<div class="admin-card p-3 p-lg-4" id="orders">
    <h2 class="h6 fw-bold mb-3">Recent Guest Food Orders (<?= count($orders) ?>)</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order Ref</th>
                    <th>Customer &amp; Room</th>
                    <th>Ordered Items</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-4">No food orders received yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($orders as $ord): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($ord['order_code']) ?></div>
                                <small class="text-muted"><?= e(date('d M Y, h:i A', strtotime($ord['created_at']))) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($ord['customer_name']) ?></div>
                                <div>Room: <strong><?= e($ord['room_number'] ?: 'Dine-in') ?></strong> &bull; <?= e($ord['mobile']) ?></div>
                                <?php if (!empty($ord['special_instructions'])): ?>
                                    <small class="text-muted fst-italic">"<?= e($ord['special_instructions']) ?>"</small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php foreach ($orderItemsMap[$ord['id']] ?? [] as $line): ?>
                                    <div><?= e($line['item_name']) ?> &times; <?= (int) $line['quantity'] ?></div>
                                <?php endforeach; ?>
                            </td>
                            <td class="fw-bold"><?= e(format_price($ord['total_amount'])) ?></td>
                            <td>
                                <form method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_order_status">
                                    <input type="hidden" name="order_id" value="<?= (int) $ord['id'] ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <?php foreach (['New', 'Preparing', 'Delivered', 'Cancelled'] as $st): ?>
                                            <option value="<?= e($st) ?>" <?= $ord['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-dark">Save</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
