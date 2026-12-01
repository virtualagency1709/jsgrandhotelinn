<?php
declare(strict_types=1);

$adminPage = 'rooms';
$adminTitle = 'Room Management';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$pdo = get_pdo();
$allowedCategories = ['AC Rooms', 'Non-AC Rooms', 'Deluxe Rooms', 'Family Rooms'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Security check failed. Please try again.');
        header('Location: ' . url('admin/rooms.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'save_room') {
        $roomId = (int) ($_POST['room_id'] ?? 0);
        $name = clean_str($_POST['name'] ?? '', 150);
        $category = clean_str($_POST['category'] ?? '', 60);
        $shortDesc = clean_str($_POST['short_description'] ?? '', 300);
        $desc = clean_str($_POST['description'] ?? '', 4000);
        $price = max(0.0, (float) ($_POST['price_per_night'] ?? 0));
        $bedInfo = clean_str($_POST['bed_info'] ?? '', 150);
        $maxAdults = max(1, (int) ($_POST['max_adults'] ?? 2));
        $maxChildren = max(0, (int) ($_POST['max_children'] ?? 1));
        $maxGuests = max(1, (int) ($_POST['max_guests'] ?? 2));
        $roomSize = clean_str($_POST['room_size'] ?? '', 60);
        $checkIn = clean_str($_POST['check_in_time'] ?? '12:00 PM', 40);
        $checkOut = clean_str($_POST['check_out_time'] ?? '11:00 AM', 40);
        $totalRooms = max(1, (int) ($_POST['total_rooms'] ?? 5));
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $metaTitle = clean_str($_POST['meta_title'] ?? '', 180);
        $metaDesc = clean_str($_POST['meta_description'] ?? '', 320);

        if ($name === '' || !in_array($category, $allowedCategories, true)) {
            set_flash('danger', 'Room name and valid category are required.');
            header('Location: ' . url('admin/rooms.php'));
            exit;
        }

        if ($roomId > 0) {
            $stmt = $pdo->prepare(
                'UPDATE rooms SET
                    name = :name, category = :cat, short_description = :sdesc, description = :desc,
                    price_per_night = :price, bed_info = :bed, max_adults = :ma, max_children = :mc,
                    max_guests = :mg, room_size = :rsize, check_in_time = :ci, check_out_time = :co,
                    total_rooms = :tr, is_featured = :feat, is_active = :act, sort_order = :sort,
                    meta_title = :mt, meta_description = :md
                 WHERE id = :id'
            );
            $stmt->execute([
                ':name' => $name, ':cat' => $category, ':sdesc' => $shortDesc, ':desc' => $desc,
                ':price' => $price, ':bed' => $bedInfo, ':ma' => $maxAdults, ':mc' => $maxChildren,
                ':mg' => $maxGuests, ':rsize' => $roomSize !== '' ? $roomSize : null,
                ':ci' => $checkIn, ':co' => $checkOut, ':tr' => $totalRooms,
                ':feat' => $isFeatured, ':act' => $isActive, ':sort' => $sortOrder,
                ':mt' => $metaTitle !== '' ? $metaTitle : null,
                ':md' => $metaDesc !== '' ? $metaDesc : null,
                ':id' => $roomId,
            ]);
            $targetRoomId = $roomId;
            set_flash('success', 'Room details updated successfully.');
        } else {
            $slug = slugify($name);
            $chk = $pdo->prepare('SELECT id FROM rooms WHERE slug = :s LIMIT 1');
            $chk->execute([':s' => $slug]);
            if ($chk->fetch()) {
                $slug .= '-' . random_int(100, 999);
            }

            $stmt = $pdo->prepare(
                'INSERT INTO rooms
                 (slug, name, category, short_description, description, price_per_night, bed_info, max_adults, max_children, max_guests, room_size, check_in_time, check_out_time, total_rooms, is_featured, is_active, sort_order, meta_title, meta_description)
                 VALUES
                 (:slug, :name, :cat, :sdesc, :desc, :price, :bed, :ma, :mc, :mg, :rsize, :ci, :co, :tr, :feat, :act, :sort, :mt, :md)'
            );
            $stmt->execute([
                ':slug' => $slug, ':name' => $name, ':cat' => $category, ':sdesc' => $shortDesc, ':desc' => $desc,
                ':price' => $price, ':bed' => $bedInfo, ':ma' => $maxAdults, ':mc' => $maxChildren,
                ':mg' => $maxGuests, ':rsize' => $roomSize !== '' ? $roomSize : null,
                ':ci' => $checkIn, ':co' => $checkOut, ':tr' => $totalRooms,
                ':feat' => $isFeatured, ':act' => $isActive, ':sort' => $sortOrder,
                ':mt' => $metaTitle !== '' ? $metaTitle : null,
                ':md' => $metaDesc !== '' ? $metaDesc : null,
            ]);
            $targetRoomId = (int) $pdo->lastInsertId();
            set_flash('success', 'New room added successfully.');
        }

        // Handle uploaded images (single or multiple)
        if (!empty($_FILES['room_images']['name'][0])) {
            $hasPrimary = (int) $pdo->query("SELECT COUNT(*) FROM room_images WHERE room_id = {$targetRoomId} AND is_primary = 1")->fetchColumn() > 0;
            $countFiles = count($_FILES['room_images']['name']);
            for ($i = 0; $i < $countFiles; $i++) {
                if ($_FILES['room_images']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                    continue;
                }
                $singleFile = [
                    'name'     => $_FILES['room_images']['name'][$i],
                    'type'     => $_FILES['room_images']['type'][$i],
                    'tmp_name' => $_FILES['room_images']['tmp_name'][$i],
                    'error'    => $_FILES['room_images']['error'][$i],
                    'size'     => $_FILES['room_images']['size'][$i],
                ];
                $up = upload_image($singleFile, 'rooms', 'room');
                if ($up['ok']) {
                    $isPrim = (!$hasPrimary && $i === 0) ? 1 : 0;
                    if ($isPrim) {
                        $hasPrimary = true;
                    }
                    $pdo->prepare('INSERT INTO room_images (room_id, image_path, alt_text, is_primary, sort_order) VALUES (:rid, :path, :alt, :prim, :sort)')
                        ->execute([
                            ':rid'  => $targetRoomId,
                            ':path' => $up['path'],
                            ':alt'  => $name . ' at JS Grand Inn Delhi NCR',
                            ':prim' => $isPrim,
                            ':sort' => $i + 1,
                        ]);
                } else {
                    set_flash('warning', $up['error']);
                }
            }
        }

        // Update amenities from textarea (one per line: Name | fa-solid fa-check)
        if (isset($_POST['amenities_lines'])) {
            $lines = preg_split('/\r\n|\r|\n/', (string) $_POST['amenities_lines']) ?: [];
            $pdo->prepare('DELETE FROM room_amenities WHERE room_id = :rid')->execute([':rid' => $targetRoomId]);
            $insAm = $pdo->prepare('INSERT INTO room_amenities (room_id, amenity_name, icon_class, sort_order) VALUES (:rid, :name, :icon, :sort)');
            $idx = 1;
            foreach ($lines as $line) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $parts = array_map('trim', explode('|', $line, 2));
                $amName = clean_str($parts[0], 120);
                $amIcon = clean_str($parts[1] ?? 'fa-solid fa-check', 80);
                if ($amName !== '') {
                    $insAm->execute([':rid' => $targetRoomId, ':name' => $amName, ':icon' => $amIcon ?: 'fa-solid fa-check', ':sort' => $idx++]);
                }
            }
        }

        header('Location: ' . url('admin/rooms.php?edit=' . $targetRoomId));
        exit;
    }

    if ($action === 'delete_room') {
        $roomId = (int) ($_POST['room_id'] ?? 0);
        if ($roomId > 0) {
            $imgs = $pdo->prepare('SELECT image_path FROM room_images WHERE room_id = :rid');
            $imgs->execute([':rid' => $roomId]);
            foreach ($imgs->fetchAll() as $img) {
                delete_uploaded_file($img['image_path']);
            }
            $pdo->prepare('DELETE FROM rooms WHERE id = :id')->execute([':id' => $roomId]);
            set_flash('success', 'Room deleted successfully.');
        }
        header('Location: ' . url('admin/rooms.php'));
        exit;
    }

    if ($action === 'set_primary_image') {
        $imgId = (int) ($_POST['image_id'] ?? 0);
        $roomId = (int) ($_POST['room_id'] ?? 0);
        if ($imgId > 0 && $roomId > 0) {
            $pdo->prepare('UPDATE room_images SET is_primary = 0 WHERE room_id = :rid')->execute([':rid' => $roomId]);
            $pdo->prepare('UPDATE room_images SET is_primary = 1 WHERE id = :id AND room_id = :rid')->execute([':id' => $imgId, ':rid' => $roomId]);
            set_flash('success', 'Primary room photo updated.');
        }
        header('Location: ' . url('admin/rooms.php?edit=' . $roomId));
        exit;
    }

    if ($action === 'delete_image') {
        $imgId = (int) ($_POST['image_id'] ?? 0);
        $roomId = (int) ($_POST['room_id'] ?? 0);
        if ($imgId > 0) {
            $stmt = $pdo->prepare('SELECT image_path FROM room_images WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $imgId]);
            $row = $stmt->fetch();
            if ($row) {
                delete_uploaded_file($row['image_path']);
                $pdo->prepare('DELETE FROM room_images WHERE id = :id')->execute([':id' => $imgId]);
                set_flash('success', 'Room image deleted.');
            }
        }
        header('Location: ' . url('admin/rooms.php?edit=' . $roomId));
        exit;
    }
}

$editId = isset($_GET['edit']) ? (int) $_GET['edit'] : 0;
$editRoom = null;
$editImages = [];
$editAmenitiesText = "Air Conditioning | fa-solid fa-snowflake\nComfortable Bed | fa-solid fa-bed\nClean Attached Bathroom | fa-solid fa-bath\nGeyser / Hot Water | fa-solid fa-temperature-high\nFree Drinking Water Bottle | fa-solid fa-bottle-water\nRoom Service | fa-solid fa-bell-concierge\nDaily Housekeeping | fa-solid fa-broom\nStorage Wardrobe | fa-solid fa-shirt\nTelevision | fa-solid fa-tv";

if ($editId > 0) {
    $stmt = $pdo->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $editId]);
    $editRoom = $stmt->fetch() ?: null;
    if ($editRoom) {
        $imgStmt = $pdo->prepare('SELECT * FROM room_images WHERE room_id = :rid ORDER BY is_primary DESC, sort_order ASC');
        $imgStmt->execute([':rid' => $editId]);
        $editImages = $imgStmt->fetchAll();

        $amStmt = $pdo->prepare('SELECT * FROM room_amenities WHERE room_id = :rid ORDER BY sort_order ASC');
        $amStmt->execute([':rid' => $editId]);
        $amRows = $amStmt->fetchAll();
        if (!empty($amRows)) {
            $editAmenitiesText = implode("\n", array_map(static fn($r) => $r['amenity_name'] . ' | ' . $r['icon_class'], $amRows));
        } else {
            $editAmenitiesText = '';
        }
    }
}

$roomsList = $pdo->query(
    'SELECT r.*,
        (SELECT image_path FROM room_images ri WHERE ri.room_id = r.id ORDER BY is_primary DESC, sort_order ASC LIMIT 1) AS thumb
     FROM rooms r
     ORDER BY r.sort_order ASC, r.id ASC'
)->fetchAll();
?>

<div class="row g-4">
    <!-- Add / Edit Room Form -->
    <div class="col-lg-5">
        <div class="admin-card p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0"><?= $editRoom ? 'Edit Room: ' . e($editRoom['name']) : 'Add New Room' ?></h2>
                <?php if ($editRoom): ?>
                    <a href="<?= e(url('admin/rooms.php')) ?>" class="btn btn-sm btn-outline-secondary">+ Add New</a>
                <?php endif; ?>
            </div>

            <form method="post" action="" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="save_room">
                <input type="hidden" name="room_id" value="<?= (int) ($editRoom['id'] ?? 0) ?>">

                <div class="mb-2">
                    <label class="form-label small fw-semibold">Room Name *</label>
                    <input type="text" name="name" class="form-control form-control-sm" value="<?= e($editRoom['name'] ?? '') ?>" required>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Category *</label>
                        <select name="category" class="form-select form-select-sm" required>
                            <?php foreach ($allowedCategories as $cat): ?>
                                <option value="<?= e($cat) ?>" <?= ($editRoom['category'] ?? '') === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Price Per Night (<?= e(setting('price_currency_symbol', '₹')) ?>) *</label>
                        <input type="number" step="0.01" name="price_per_night" class="form-control form-control-sm" value="<?= e((string) ($editRoom['price_per_night'] ?? '1999')) ?>" required>
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Bed Info *</label>
                        <input type="text" name="bed_info" class="form-control form-control-sm" value="<?= e($editRoom['bed_info'] ?? '1 Queen Size Bed') ?>" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Room Size (optional)</label>
                        <input type="text" name="room_size" class="form-control form-control-sm" value="<?= e($editRoom['room_size'] ?? '') ?>" placeholder="e.g. 240 sq. ft.">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Max Adults</label>
                        <input type="number" name="max_adults" class="form-control form-control-sm" min="1" value="<?= (int) ($editRoom['max_adults'] ?? 2) ?>">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Max Children</label>
                        <input type="number" name="max_children" class="form-control form-control-sm" min="0" value="<?= (int) ($editRoom['max_children'] ?? 1) ?>">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Max Guests</label>
                        <input type="number" name="max_guests" class="form-control form-control-sm" min="1" value="<?= (int) ($editRoom['max_guests'] ?? 3) ?>">
                    </div>
                </div>
                <div class="row g-2 mb-2">
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Check-in</label>
                        <input type="text" name="check_in_time" class="form-control form-control-sm" value="<?= e($editRoom['check_in_time'] ?? '12:00 PM') ?>">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Check-out</label>
                        <input type="text" name="check_out_time" class="form-control form-control-sm" value="<?= e($editRoom['check_out_time'] ?? '11:00 AM') ?>">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-semibold">Total Rooms</label>
                        <input type="number" name="total_rooms" class="form-control form-control-sm" min="1" value="<?= (int) ($editRoom['total_rooms'] ?? 5) ?>">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Short Description *</label>
                    <input type="text" name="short_description" class="form-control form-control-sm" value="<?= e($editRoom['short_description'] ?? '') ?>" required maxlength="300">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Full Description *</label>
                    <textarea name="description" class="form-control form-control-sm" rows="3" required><?= e($editRoom['description'] ?? '') ?></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Room Amenities (one per line: <code>Name | fa-icon</code>)</label>
                    <textarea name="amenities_lines" class="form-control form-control-sm font-monospace" rows="4" style="font-size:0.75rem;"><?= e($editAmenitiesText) ?></textarea>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Upload Room Images (JPG, PNG, WebP)</label>
                    <input type="file" name="room_images[]" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" multiple>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-semibold">SEO Meta Title</label>
                        <input type="text" name="meta_title" class="form-control form-control-sm" value="<?= e($editRoom['meta_title'] ?? '') ?>">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= (int) ($editRoom['sort_order'] ?? 0) ?>">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">SEO Meta Description</label>
                        <input type="text" name="meta_description" class="form-control form-control-sm" value="<?= e($editRoom['meta_description'] ?? '') ?>">
                    </div>
                </div>
                <div class="d-flex gap-4 mb-3 small">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="chkFeatured" <?= ($editRoom['is_featured'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chkFeatured">Featured on Home</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" id="chkActive" <?= ($editRoom['is_active'] ?? 1) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="chkActive">Active / Visible</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <i class="fa-solid fa-floppy-disk me-2 text-warning"></i><?= $editRoom ? 'Update Room' : 'Create Room' ?>
                </button>
            </form>

            <?php if ($editRoom && !empty($editImages)): ?>
                <hr class="my-4">
                <h3 class="h6 fw-bold mb-2">Uploaded Room Photos</h3>
                <div class="row g-2">
                    <?php foreach ($editImages as $img): ?>
                        <div class="col-6">
                            <div class="border rounded p-1 bg-light">
                                <img src="<?= e(asset_url($img['image_path'])) ?>" alt="" class="img-fluid rounded mb-1" style="height:85px;width:100%;object-fit:cover;">
                                <div class="d-flex gap-1">
                                    <?php if (!$img['is_primary']): ?>
                                        <form method="post" class="flex-grow-1">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="action" value="set_primary_image">
                                            <input type="hidden" name="room_id" value="<?= (int) $editRoom['id'] ?>">
                                            <input type="hidden" name="image_id" value="<?= (int) $img['id'] ?>">
                                            <button class="btn btn-outline-primary btn-sm w-100 py-0" style="font-size:0.72rem;">Set Primary</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-success flex-grow-1 d-flex align-items-center justify-content-center" style="font-size:0.7rem;">Primary</span>
                                    <?php endif; ?>
                                    <form method="post" class="jsg-confirm-delete" data-confirm="Delete this room image?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_image">
                                        <input type="hidden" name="room_id" value="<?= (int) $editRoom['id'] ?>">
                                        <input type="hidden" name="image_id" value="<?= (int) $img['id'] ?>">
                                        <button class="btn btn-outline-danger btn-sm py-0 px-2" style="font-size:0.72rem;"><i class="fa-solid fa-trash"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Rooms List Table -->
    <div class="col-lg-7">
        <div class="admin-card p-3 p-lg-4">
            <h2 class="h6 fw-bold mb-3">All Rooms (<?= count($roomsList) ?>)</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Room</th>
                            <th>Category</th>
                            <th>Tariff / Night</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($roomsList as $r): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="<?= e(asset_url($r['thumb'] ?: 'assets/images/rooms/ac-room-1.jpg')) ?>" alt="" class="rounded" style="width:48px;height:36px;object-fit:cover;">
                                        <div>
                                            <div class="fw-bold"><?= e($r['name']) ?></div>
                                            <small class="text-muted"><?= e($r['bed_info']) ?> &bull; Max <?= (int) $r['max_guests'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td><?= e($r['category']) ?></td>
                                <td class="fw-bold"><?= e(format_price($r['price_per_night'])) ?></td>
                                <td>
                                    <span class="badge <?= $r['is_active'] ? 'bg-success' : 'bg-secondary' ?>"><?= $r['is_active'] ? 'Active' : 'Hidden' ?></span>
                                </td>
                                <td class="text-end">
                                    <a href="<?= e(url('admin/rooms.php?edit=' . (int) $r['id'])) ?>" class="btn btn-sm btn-outline-dark me-1">Edit</a>
                                    <form method="post" class="d-inline jsg-confirm-delete" data-confirm="Delete room <?= e($r['name']) ?>?">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="action" value="delete_room">
                                        <input type="hidden" name="room_id" value="<?= (int) $r['id'] ?>">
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

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
