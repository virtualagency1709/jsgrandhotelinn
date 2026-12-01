<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';
require_admin();

$adminUser = current_admin();
$adminPage = $adminPage ?? 'dashboard';
$adminTitle = $adminTitle ?? 'Admin Dashboard';

$pdo = get_pdo();
$newBookingsCount = (int) $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'New'")->fetchColumn();
$newOrdersCount = (int) $pdo->query("SELECT COUNT(*) FROM food_orders WHERE status = 'New'")->fetchColumn();
$newContactsCount = (int) $pdo->query("SELECT COUNT(*) FROM contact_enquiries WHERE status = 'New'")->fetchColumn();
$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($adminTitle) ?> | JS Grand Inn Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="<?= e(asset_url('assets/css/admin.css')) ?>?v=1.0.0" rel="stylesheet">
</head>
<body class="admin-body">

<aside class="admin-sidebar p-3 d-flex flex-column" id="adminSidebar">
    <div class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-white border-opacity-10">
        <span class="rounded-circle border border-warning d-inline-flex align-items-center justify-content-center text-warning" style="width:38px;height:38px;">
            <i class="fa-solid fa-crown"></i>
        </span>
        <div class="lh-1">
            <div class="fw-bold text-white">JS Grand Inn</div>
            <small class="text-warning" style="font-size:0.7rem;">ADMIN PANEL</small>
        </div>
    </div>

    <nav class="nav flex-column admin-nav gap-1 flex-grow-1">
        <a class="nav-link <?= $adminPage === 'dashboard' ? 'active' : '' ?>" href="<?= e(url('admin/dashboard.php')) ?>">
            <i class="fa-solid fa-gauge-high fa-fw"></i> Dashboard
        </a>
        <a class="nav-link <?= $adminPage === 'bookings' ? 'active' : '' ?>" href="<?= e(url('admin/bookings.php')) ?>">
            <i class="fa-solid fa-calendar-check fa-fw"></i> Booking Enquiries
            <?php if ($newBookingsCount > 0): ?>
                <span class="badge bg-warning text-dark ms-auto"><?= $newBookingsCount ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $adminPage === 'rooms' ? 'active' : '' ?>" href="<?= e(url('admin/rooms.php')) ?>">
            <i class="fa-solid fa-bed fa-fw"></i> Room Management
        </a>
        <a class="nav-link <?= $adminPage === 'food' ? 'active' : '' ?>" href="<?= e(url('admin/food-menu.php')) ?>">
            <i class="fa-solid fa-utensils fa-fw"></i> Restaurant &amp; Orders
            <?php if ($newOrdersCount > 0): ?>
                <span class="badge bg-info text-dark ms-auto"><?= $newOrdersCount ?></span>
            <?php endif; ?>
        </a>
        <a class="nav-link <?= $adminPage === 'gallery' ? 'active' : '' ?>" href="<?= e(url('admin/gallery.php')) ?>">
            <i class="fa-solid fa-images fa-fw"></i> Photo Gallery
        </a>
        <a class="nav-link <?= $adminPage === 'settings' ? 'active' : '' ?>" href="<?= e(url('admin/settings.php')) ?>">
            <i class="fa-solid fa-gear fa-fw"></i> Website Settings
        </a>
        <hr class="border-white border-opacity-10 my-2">
        <a class="nav-link" href="<?= e(url('index.php')) ?>" target="_blank" rel="noopener">
            <i class="fa-solid fa-arrow-up-right-from-square fa-fw"></i> View Public Site
        </a>
        <a class="nav-link text-danger-emphasis" href="<?= e(url('admin/logout.php')) ?>">
            <i class="fa-solid fa-right-from-bracket fa-fw"></i> Logout
        </a>
    </nav>

    <div class="pt-3 border-top border-white border-opacity-10 small text-white-50">
        Signed in as <strong class="text-white"><?= e($adminUser['username']) ?></strong>
        <?php if ($newContactsCount > 0): ?>
            <div class="mt-1 text-warning"><i class="fa-solid fa-envelope me-1"></i><?= $newContactsCount ?> new contact message(s)</div>
        <?php endif; ?>
    </div>
</aside>

<div class="admin-main">
    <header class="bg-white border-bottom px-3 px-lg-4 py-3 d-flex justify-content-between align-items-center sticky-top">
        <div class="d-flex align-items-center gap-3">
            <button type="button" class="btn btn-outline-dark btn-sm d-lg-none" id="adminSidebarToggle" aria-label="Toggle Menu">
                <i class="fa-solid fa-bars"></i>
            </button>
            <h1 class="h5 mb-0 fw-bold text-dark"><?= e($adminTitle) ?></h1>
        </div>
        <div class="d-flex align-items-center gap-2 small">
            <span class="badge bg-light text-dark border d-none d-sm-inline-block">
                <i class="fa-solid fa-user-shield me-1 text-warning"></i><?= e($adminUser['full_name']) ?>
            </span>
            <a href="<?= e(url('admin/logout.php')) ?>" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>
    </header>

    <main class="p-3 p-lg-4 flex-grow-1">
        <?php if (defined('IS_VERCEL_DEMO_DB') && IS_VERCEL_DEMO_DB): ?>
            <div class="alert alert-warning small shadow-sm">
                <strong>Vercel Temporary Preview Mode:</strong> No external MySQL database is configured yet, so temporary <code>/tmp</code> SQLite storage is active (changes do not persist across serverless restarts). Set <code>JSG_DB_HOST</code>, <code>JSG_DB_PORT</code>, <code>JSG_DB_NAME</code>, <code>JSG_DB_USER</code>, and <code>JSG_DB_PASS</code> in Vercel Environment Variables or host on cPanel/Hostinger for persistent MySQL storage.
            </div>
        <?php endif; ?>
        <?php foreach ($flashes as $flash): ?>
            <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
                <?= e($flash['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endforeach; ?>
