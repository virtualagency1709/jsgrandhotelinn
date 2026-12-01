<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';
require_admin();

$pdo = get_pdo();
$allowedStatuses = ['New', 'Contacted', 'Confirmed', 'Cancelled'];

// Handle CSV Export BEFORE rendering HTML headers
if (isset($_GET['export']) && $_GET['export'] === 'csv') {
    $search = clean_str($_GET['q'] ?? '', 80);
    $status = clean_str($_GET['status'] ?? '', 20);
    $dateFrom = clean_str($_GET['date_from'] ?? '', 20);
    $dateTo = clean_str($_GET['date_to'] ?? '', 20);

    $where = [];
    $params = [];
    if ($search !== '') {
        $where[] = '(enquiry_code LIKE :q OR guest_name LIKE :q OR mobile LIKE :q OR email LIKE :q)';
        $params[':q'] = '%' . $search . '%';
    }
    if (in_array($status, $allowedStatuses, true)) {
        $where[] = 'status = :st';
        $params[':st'] = $status;
    }
    if (is_valid_date($dateFrom)) {
        $where[] = 'DATE(created_at) >= :df';
        $params[':df'] = $dateFrom;
    }
    if (is_valid_date($dateTo)) {
        $where[] = 'DATE(created_at) <= :dt';
        $params[':dt'] = $dateTo;
    }

    $sql = 'SELECT enquiry_code, guest_name, mobile, email, check_in_date, check_out_date, adults, children, room_category, num_rooms, special_requirements, status, admin_notes, created_at FROM bookings';
    if (!empty($where)) {
        $sql .= ' WHERE ' . implode(' AND ', $where);
    }
    $sql .= ' ORDER BY created_at DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="js-grand-inn-enquiries-' . date('Y-m-d') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Enquiry ID', 'Guest Name', 'Mobile', 'Email', 'Check-in', 'Check-out', 'Adults', 'Children', 'Room Category', 'Rooms', 'Special Requirements', 'Status', 'Admin Notes', 'Submitted At']);
    foreach ($rows as $row) {
        fputcsv($out, $row);
    }
    fclose($out);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        set_flash('danger', 'Security check failed.');
        header('Location: ' . url('admin/bookings.php'));
        exit;
    }

    $action = $_POST['action'] ?? '';
    if ($action === 'update_booking') {
        $id = (int) ($_POST['booking_id'] ?? 0);
        $status = clean_str($_POST['status'] ?? 'New', 20);
        $notes = clean_str($_POST['admin_notes'] ?? '', 1000);
        if ($id > 0 && in_array($status, $allowedStatuses, true)) {
            $pdo->prepare('UPDATE bookings SET status = :st, admin_notes = :notes WHERE id = :id')
                ->execute([':st' => $status, ':notes' => $notes !== '' ? $notes : null, ':id' => $id]);
            set_flash('success', 'Booking enquiry status updated.');
        }
        header('Location: ' . url('admin/bookings.php'));
        exit;
    }

    if ($action === 'update_contact_status') {
        $id = (int) ($_POST['contact_id'] ?? 0);
        $status = clean_str($_POST['status'] ?? 'Read', 20);
        if ($id > 0 && in_array($status, ['New', 'Read', 'Replied'], true)) {
            $pdo->prepare('UPDATE contact_enquiries SET status = :st WHERE id = :id')
                ->execute([':st' => $status, ':id' => $id]);
            set_flash('success', 'Contact message status updated.');
        }
        header('Location: ' . url('admin/bookings.php#contact-messages'));
        exit;
    }
}

$adminPage = 'bookings';
$adminTitle = 'Booking & Contact Enquiries';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$search = clean_str($_GET['q'] ?? '', 80);
$status = clean_str($_GET['status'] ?? '', 20);
$dateFrom = clean_str($_GET['date_from'] ?? '', 20);
$dateTo = clean_str($_GET['date_to'] ?? '', 20);

$where = [];
$params = [];
if ($search !== '') {
    $where[] = '(enquiry_code LIKE :q OR guest_name LIKE :q OR mobile LIKE :q OR email LIKE :q)';
    $params[':q'] = '%' . $search . '%';
}
if (in_array($status, $allowedStatuses, true)) {
    $where[] = 'status = :st';
    $params[':st'] = $status;
}
if (is_valid_date($dateFrom)) {
    $where[] = 'DATE(created_at) >= :df';
    $params[':df'] = $dateFrom;
}
if (is_valid_date($dateTo)) {
    $where[] = 'DATE(created_at) <= :dt';
    $params[':dt'] = $dateTo;
}

$sql = 'SELECT * FROM bookings';
if (!empty($where)) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY created_at DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll();

$contacts = $pdo->query('SELECT * FROM contact_enquiries ORDER BY created_at DESC, id DESC LIMIT 50')->fetchAll();

$badgeMap = [
    'New'       => 'bg-warning text-dark',
    'Contacted' => 'bg-info text-dark',
    'Confirmed' => 'bg-success',
    'Cancelled' => 'bg-danger',
];
?>

<!-- Search & Filter Bar -->
<div class="admin-card p-3 mb-4">
    <form method="get" action="" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold mb-1">Search Guest / Ref / Mobile</label>
            <input type="text" name="q" class="form-control form-control-sm" value="<?= e($search) ?>" placeholder="JSG-... / Name / Phone">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">All Statuses</option>
                <?php foreach ($allowedStatuses as $st): ?>
                    <option value="<?= e($st) ?>" <?= $status === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">From Date</label>
            <input type="date" name="date_from" class="form-control form-control-sm" value="<?= e($dateFrom) ?>">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">To Date</label>
            <input type="date" name="date_to" class="form-control form-control-sm" value="<?= e($dateTo) ?>">
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-sm btn-dark flex-grow-1"><i class="fa-solid fa-filter me-1"></i>Filter</button>
            <a href="<?= e(url('admin/bookings.php')) ?>" class="btn btn-sm btn-outline-secondary">Reset</a>
            <a href="<?= e(url('admin/bookings.php?' . http_build_query(['q' => $search, 'status' => $status, 'date_from' => $dateFrom, 'date_to' => $dateTo, 'export' => 'csv']))) ?>" class="btn btn-sm btn-success" title="Export CSV">
                <i class="fa-solid fa-file-csv me-1"></i>CSV
            </a>
        </div>
    </form>
</div>

<!-- Room Enquiries Table -->
<div class="admin-card p-3 p-lg-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h6 fw-bold mb-0">Room Booking Enquiries (<?= count($bookings) ?>)</h2>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Enquiry ID</th>
                    <th>Guest Info</th>
                    <th>Stay Dates</th>
                    <th>Room &amp; Guests</th>
                    <th>Status</th>
                    <th>Update Status / Notes</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($bookings)): ?>
                    <tr><td colspan="6" class="text-center text-muted py-4">No enquiries match your filter criteria.</td></tr>
                <?php else: ?>
                    <?php foreach ($bookings as $b): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($b['enquiry_code']) ?></div>
                                <small class="text-muted"><?= e(date('d M Y, h:i A', strtotime($b['created_at']))) ?></small>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($b['guest_name']) ?></div>
                                <div><a href="tel:<?= e($b['mobile']) ?>" class="text-decoration-none"><?= e($b['mobile']) ?></a></div>
                                <?php if (!empty($b['email'])): ?>
                                    <small class="text-muted"><?= e($b['email']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><strong>In:</strong> <?= e($b['check_in_date']) ?></div>
                                <div><strong>Out:</strong> <?= e($b['check_out_date']) ?></div>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($b['room_category']) ?> (<?= (int) $b['num_rooms'] ?>)</div>
                                <div class="text-muted"><?= (int) $b['adults'] ?> Adults, <?= (int) $b['children'] ?> Children</div>
                                <?php if (!empty($b['special_requirements'])): ?>
                                    <div class="text-muted fst-italic mt-1">"<?= e($b['special_requirements']) ?>"</div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge <?= e($badgeMap[$b['status']] ?? 'bg-secondary') ?>"><?= e($b['status']) ?></span>
                            </td>
                            <td style="min-width:250px;">
                                <form method="post" class="d-grid gap-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_booking">
                                    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                                    <div class="input-group input-group-sm">
                                        <select name="status" class="form-select">
                                            <?php foreach ($allowedStatuses as $st): ?>
                                                <option value="<?= e($st) ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <button type="submit" class="btn btn-dark">Save</button>
                                    </div>
                                    <input type="text" name="admin_notes" class="form-control form-control-sm" value="<?= e($b['admin_notes'] ?? '') ?>" placeholder="Internal note...">
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Contact Us Messages -->
<div class="admin-card p-3 p-lg-4" id="contact-messages">
    <h2 class="h6 fw-bold mb-3">Contact Us Enquiries (<?= count($contacts) ?>)</h2>
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Sender</th>
                    <th>Subject &amp; Message</th>
                    <th>Received</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($contacts)): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">No contact messages yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($contacts as $c): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?= e($c['name']) ?></div>
                                <div><?= e($c['mobile']) ?></div>
                                <?php if (!empty($c['email'])): ?><small class="text-muted"><?= e($c['email']) ?></small><?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= e($c['subject']) ?></div>
                                <div class="text-muted"><?= e($c['message']) ?></div>
                            </td>
                            <td><?= e(date('d M Y, h:i A', strtotime($c['created_at']))) ?></td>
                            <td>
                                <form method="post" class="d-flex gap-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="update_contact_status">
                                    <input type="hidden" name="contact_id" value="<?= (int) $c['id'] ?>">
                                    <select name="status" class="form-select form-select-sm">
                                        <?php foreach (['New', 'Read', 'Replied'] as $st): ?>
                                            <option value="<?= e($st) ?>" <?= $c['status'] === $st ? 'selected' : '' ?>><?= e($st) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <button class="btn btn-sm btn-outline-dark">Save</button>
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
