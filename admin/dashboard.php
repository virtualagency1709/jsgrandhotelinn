<?php
declare(strict_types=1);

$adminPage = 'dashboard';
$adminTitle = 'Dashboard Overview';
require_once dirname(__DIR__) . '/includes/admin-header.php';

$pdo = get_pdo();
$stats = $pdo->query(
    "SELECT
        COUNT(*) AS total,
        SUM(status = 'New') AS new_count,
        SUM(status = 'Contacted') AS contacted_count,
        SUM(status = 'Confirmed') AS confirmed_count,
        SUM(status = 'Cancelled') AS cancelled_count
     FROM bookings"
)->fetch();

$recentBookings = $pdo->query(
    'SELECT * FROM bookings ORDER BY created_at DESC, id DESC LIMIT 8'
)->fetchAll();

$recentOrders = $pdo->query(
    'SELECT * FROM food_orders ORDER BY created_at DESC, id DESC LIMIT 5'
)->fetchAll();

$statusBadgeMap = [
    'New'       => 'bg-warning text-dark',
    'Contacted' => 'bg-info text-dark',
    'Confirmed' => 'bg-success',
    'Cancelled' => 'bg-danger',
];
?>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Total Enquiries</div>
                <div class="fs-2 fw-bold text-dark"><?= (int) ($stats['total'] ?? 0) ?></div>
            </div>
            <div class="kpi-icon bg-primary-subtle text-primary"><i class="fa-solid fa-clipboard-list"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">New Enquiries</div>
                <div class="fs-2 fw-bold text-warning"><?= (int) ($stats['new_count'] ?? 0) ?></div>
            </div>
            <div class="kpi-icon bg-warning-subtle text-warning"><i class="fa-solid fa-bell"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Confirmed Bookings</div>
                <div class="fs-2 fw-bold text-success"><?= (int) ($stats['confirmed_count'] ?? 0) ?></div>
            </div>
            <div class="kpi-icon bg-success-subtle text-success"><i class="fa-solid fa-circle-check"></i></div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="kpi-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted fw-semibold">Cancelled Enquiries</div>
                <div class="fs-2 fw-bold text-danger"><?= (int) ($stats['cancelled_count'] ?? 0) ?></div>
            </div>
            <div class="kpi-icon bg-danger-subtle text-danger"><i class="fa-solid fa-ban"></i></div>
        </div>
    </div>
</div>

<!-- Quick Shortcuts -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6"><a href="<?= e(url('admin/rooms.php')) ?>" class="btn btn-outline-dark w-100 py-2 fw-semibold"><i class="fa-solid fa-bed me-2 text-warning"></i>Manage Rooms</a></div>
    <div class="col-md-3 col-6"><a href="<?= e(url('admin/food-menu.php')) ?>" class="btn btn-outline-dark w-100 py-2 fw-semibold"><i class="fa-solid fa-utensils me-2 text-warning"></i>Manage Menu</a></div>
    <div class="col-md-3 col-6"><a href="<?= e(url('admin/bookings.php')) ?>" class="btn btn-outline-dark w-100 py-2 fw-semibold"><i class="fa-solid fa-calendar-check me-2 text-warning"></i>All Enquiries</a></div>
    <div class="col-md-3 col-6"><a href="<?= e(url('admin/settings.php')) ?>" class="btn btn-outline-dark w-100 py-2 fw-semibold"><i class="fa-solid fa-gear me-2 text-warning"></i>Site Settings</a></div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Recent Room Booking Enquiries</h2>
                <a href="<?= e(url('admin/bookings.php')) ?>" class="btn btn-sm btn-dark">Manage All</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Enquiry ID</th>
                            <th>Guest</th>
                            <th>Dates</th>
                            <th>Room</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($recentBookings)): ?>
                            <tr><td colspan="5" class="text-center text-muted py-4">No booking enquiries received yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($recentBookings as $b): ?>
                                <tr>
                                    <td class="fw-semibold"><?= e($b['enquiry_code']) ?></td>
                                    <td>
                                        <div><?= e($b['guest_name']) ?></div>
                                        <small class="text-muted"><?= e($b['mobile']) ?></small>
                                    </td>
                                    <td><?= e($b['check_in_date']) ?> &rarr; <?= e($b['check_out_date']) ?></td>
                                    <td><?= e($b['room_category']) ?> (<?= (int) $b['num_rooms'] ?>)</td>
                                    <td><span class="badge <?= e($statusBadgeMap[$b['status']] ?? 'bg-secondary') ?>"><?= e($b['status']) ?></span></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card p-3 p-lg-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="h6 fw-bold mb-0">Recent Food Orders</h2>
                <a href="<?= e(url('admin/food-menu.php#orders')) ?>" class="btn btn-sm btn-outline-dark">View Orders</a>
            </div>
            <?php if (empty($recentOrders)): ?>
                <p class="small text-muted mb-0 py-3 text-center">No food orders placed yet.</p>
            <?php else: ?>
                <div class="list-group list-group-flush small">
                    <?php foreach ($recentOrders as $ord): ?>
                        <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold"><?= e($ord['order_code']) ?> &bull; <?= e($ord['customer_name']) ?></div>
                                <div class="text-muted">Room: <?= e($ord['room_number'] ?: 'N/A') ?> &bull; <?= e($ord['status']) ?></div>
                            </div>
                            <strong class="text-dark"><?= e(format_price($ord['total_amount'])) ?></strong>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once dirname(__DIR__) . '/includes/admin-footer.php'; ?>
