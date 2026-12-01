<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/functions.php';

if (is_admin_logged_in()) {
    header('Location: ' . url('admin/dashboard.php'));
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $error = 'Invalid security token. Please refresh and try again.';
    } else {
        $attempts = (int) ($_SESSION['login_attempts'] ?? 0);
        $lockedUntil = (int) ($_SESSION['login_locked_until'] ?? 0);

        if ($lockedUntil > time()) {
            $wait = $lockedUntil - time();
            $error = "Too many failed login attempts. Please wait {$wait} seconds before trying again.";
        } else {
            $username = clean_str($_POST['username'] ?? '', 80);
            $password = (string) ($_POST['password'] ?? '');

            $pdo = get_pdo();
            $stmt = $pdo->prepare('SELECT * FROM admins WHERE (username = :u OR email = :u) AND is_active = 1 LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_id'] = (int) $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                $_SESSION['admin_full_name'] = $admin['full_name'];
                $_SESSION['admin_role'] = $admin['role'];
                unset($_SESSION['login_attempts'], $_SESSION['login_locked_until']);

                $pdo->prepare('UPDATE admins SET last_login_at = :now WHERE id = :id')
                    ->execute([':now' => date('Y-m-d H:i:s'), ':id' => $admin['id']]);

                header('Location: ' . url('admin/dashboard.php'));
                exit;
            }

            $attempts++;
            $_SESSION['login_attempts'] = $attempts;
            if ($attempts >= 5) {
                $_SESSION['login_locked_until'] = time() + 60;
                $_SESSION['login_attempts'] = 0;
            }
            $error = 'Invalid username or password.';
        }
    }
}

$flashes = get_flashes();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Login | JS Grand Inn</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet" crossorigin="anonymous">
    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #081426 0%, #162b4d 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, sans-serif;
            padding: 20px;
        }
        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 16px;
            border-top: 4px solid #c69c46;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.4);
            padding: 2rem;
        }
        .btn-gold {
            background: linear-gradient(135deg, #c69c46, #d9b664);
            color: #081426;
            font-weight: 600;
            border: none;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="text-center mb-4">
        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2" style="width:54px;height:54px;background:#0f2038;color:#d9b664;">
            <i class="fa-solid fa-crown fs-4"></i>
        </div>
        <h1 class="h4 fw-bold mb-1" style="color:#0f2038;">JS Grand Inn Admin</h1>
        <p class="text-muted small mb-0">Sign in to manage rooms, enquiries &amp; menu</p>
    </div>

    <?php foreach ($flashes as $f): ?>
        <div class="alert alert-<?= e($f['type']) ?> small"><?= e($f['message']) ?></div>
    <?php endforeach; ?>

    <?php if ($error !== ''): ?>
        <div class="alert alert-danger small"><i class="fa-solid fa-triangle-exclamation me-1"></i><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="">
        <?= csrf_field() ?>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Username or Email</label>
            <input type="text" name="username" class="form-control" required autofocus autocomplete="username">
        </div>
        <div class="mb-3">
            <label class="form-label small fw-semibold">Password</label>
            <input type="password" name="password" class="form-control" required autocomplete="current-password">
        </div>
        <button type="submit" class="btn btn-gold w-100 py-2 mb-3">
            <i class="fa-solid fa-right-to-bracket me-2"></i>Sign In
        </button>
    </form>

    <div class="text-center">
        <a href="<?= e(url('index.php')) ?>" class="small text-muted text-decoration-none">
            <i class="fa-solid fa-arrow-left me-1"></i>Back to Hotel Website
        </a>
    </div>
</div>
</body>
</html>
