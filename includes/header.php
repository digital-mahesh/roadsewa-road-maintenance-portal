<?php require_once __DIR__ . '/functions.php'; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar">
    <div class="container nav">
        <a class="brand" href="index.php">
            <span class="brand-mark">नेपाल</span>
            <span>
                <strong>Road Maintenance</strong>
                <small>Request Portal</small>
            </span>
        </a>
        <nav>
            <a href="index.php">Home</a>
            <a href="track.php">Track Request</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <a href="dashboard.php">Dashboard</a>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="admin/dashboard.php">Admin</a>
                <?php endif; ?>
                <a class="nav-button" href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a class="nav-button" href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<?php if ($msg = flash('success')): ?>
<div class="container"><div class="alert success"><?= e($msg) ?></div></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
<div class="container"><div class="alert error"><?= e($msg) ?></div></div>
<?php endif; ?>
<main>
