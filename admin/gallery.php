<?php
declare(strict_types=1);

$adminPage = 'gallery';
$adminTitle = 'Photo Gallery Management';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$pdo = get_pdo();
$allowedCats = ['Rooms', 'Exterior & Lobby', 'Restaurant', 'Facilities'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Security check failed.');
        header('Location: ' . url('admin/gallery.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'upload_photo') {
        $title = clean_str($_POST['title'] ?? '', 150);
        $category = in_array($_POST['category'] ?? '', $allowedCats, true) ? $_POST['category'] : 'Rooms';
        $altText = clean_str($_POST['alt_text'] ?? '', 200);
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;
        $sortOrder = (int) ($_POST['sort_order'] ?? 0);

        if ($title === '') {
            set_flash('danger', 'Please provide a photo title.');
            header('Location: ' . url('admin/gallery.php'));
            exit;
        }

        $up = upload_image($_FILES['photo'] ?? [], 'gallery', 'gal');
        if ($up['ok']) {
            $pdo->prepare(
                'INSERT INTO gallery (title, category, image_path, alt_text, is_featured, sort_order)
                 VALUES (:t, :c, :p, :a, :f, :s)'
            )->execute([
                ':t' => $title,
                ':c' => $category,
                ':p' => $up['path'],
                ':a' => $altText !== '' ? $altText : $title . ' at JS Grand Inn Delhi NCR',
                ':f' => $isFeatured,
                ':s' => $sortOrder,
            ]);
            set_flash('success', 'Gallery photo uploaded successfully.');
        } else {
            set_flash('danger', $up['error']);
        }
        header('Location: ' . url('admin/gallery.php'));
        exit;
    }

    if ($action === 'delete_photo') {
        $id = (int) ($_POST['photo_id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare('SELECT image_path FROM gallery WHERE id = :id LIMIT 1');
            $stmt->execute([':id' => $id]);
            $row = $stmt->fetch();
            if ($row) {
                delete_uploaded_file($row['image_path']);
                $pdo->prepare('DELETE FROM gallery WHERE id = :id')->execute([':id' => $id]);
                set_flash('success', 'Gallery photo deleted.');
            }
        }
        header('Location: ' . url('admin/gallery.php'));
        exit;
    }
}

$photos = $pdo->query('SELECT * FROM gallery ORDER BY sort_order ASC, id DESC')->fetchAll();
?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="admin-card p-3 p-lg-4">
            <h2 class="h6 fw-bold mb-3">Upload New Gallery Photo</h2>
            <form method="post" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="upload_photo">
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Photo Title *</label>
                    <input type="text" name="title" class="form-control form-control-sm" required placeholder="e.g. Deluxe Room Interior">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Category</label>
                    <select name="category" class="form-select form-select-sm">
                        <?php foreach ($allowedCats as $cat): ?>
                            <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">SEO Alt Text</label>
                    <input type="text" name="alt_text" class="form-control form-control-sm" placeholder="Descriptive text for search engines">
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-semibold">Select Image (JPG, PNG, WebP) *</label>
                    <input type="file" name="photo" class="form-control form-control-sm" accept="image/jpeg,image/png,image/webp" required>
                </div>
                <div class="row g-2 mb-3 align-items-center">
                    <div class="col-6">
                        <label class="form-label small fw-semibold mb-0">Sort Order</label>
                        <input type="number" name="sort_order" class="form-control form-control-sm" value="10">
                    </div>
                    <div class="col-6 pt-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_featured" id="galFeat" checked>
                            <label class="form-check-label small" for="galFeat">Show on Home</label>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark w-100 fw-semibold">
                    <i class="fa-solid fa-cloud-arrow-up me-2 text-warning"></i>Upload Photo
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="admin-card p-3 p-lg-4">
            <h2 class="h6 fw-bold mb-3">Current Gallery (<?= count($photos) ?> Photos)</h2>
            <div class="row g-3">
                <?php foreach ($photos as $p): ?>
                    <div class="col-sm-6 col-md-4">
                        <div class="border rounded-3 overflow-hidden bg-light h-100 d-flex flex-column">
                            <img src="<?= e(asset_url($p['image_path'])) ?>" alt="<?= e($p['alt_text']) ?>" style="height:140px;width:100%;object-fit:cover;">
                            <div class="p-2 d-flex flex-column flex-grow-1">
                                <span class="badge bg-dark text-warning align-self-start mb-1"><?= e($p['category']) ?></span>
                                <div class="small fw-semibold mb-2"><?= e($p['title']) ?></div>
                                <form method="post" class="mt-auto jsg-confirm-delete" data-confirm="Delete photo <?= e($p['title']) ?>?">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete_photo">
                                    <input type="hidden" name="photo_id" value="<?= (int) $p['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                        <i class="fa-solid fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
