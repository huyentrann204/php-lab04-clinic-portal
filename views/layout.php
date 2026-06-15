<?php
/** @var string $view */
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>

<!doctype html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Lab04 Clinic Appointment</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<nav class="navbar">
    <strong>Clinic Appointment Portal</strong>
    
    <a href="/" class="<?= ($currentPath === '/') ? 'active' : '' ?>">Home</a>
    <a href="/appointments" class="<?= ($currentPath === '/appointments') ? 'active' : '' ?>">Appointments</a>
    <a href="/appointments/create" class="<?= ($currentPath === '/appointments/create') ? 'active' : '' ?>">Create Appointment</a>
    <a href="/dashboard" class="<?= ($currentPath === '/dashboard') ? 'active' : '' ?>">Dashboard</a>
    <a href="/login" class="<?= ($currentPath === '/login') ? 'active' : '' ?>">Login</a>

    <form method="post" action="/logout" class="inline-form">
        <button type="submit" class="link-button <?= ($currentPath === '/logout') ? 'active' : '' ?>">Logout</button>
    </form>
</nav>

<main class="container">
    <?php if ($success = flash_get('success')): ?>
        <div class="alert success"><?= h($success) ?></div>
    <?php endif; ?>

    <?php if ($error = flash_get('error')): ?>
        <div class="alert error"><?= h($error) ?></div>
    <?php endif; ?>

    <?php require view_path($view); ?>
</main>

</body>
</html>