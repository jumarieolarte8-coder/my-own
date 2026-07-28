<?php
// Always start the session at the very top of header
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if we are inside the admin folder to adjust link paths dynamically
$isAdminFolder = strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false;
$basePath = $isAdminFolder ? '../' : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="<?= $basePath ?>style.css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <nav class="navbar navbar-expand-lg" style="background-color: rgba(254, 94, 83, 0.99);">
        <div class="container-fluid">

            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= isset($_SESSION['role']) && $_SESSION['role'] === 'admin' ? $basePath . 'admin/dashboard.php' : $basePath . 'index.php' ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basePath ?>logout.php">Logout</a>
                    </li>
                <?php endif; ?>
            </ul>
            <ul class="navbar-nav">
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basePath ?>register.php">Register</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= $basePath ?>login.php">Login</a>
                    </li>
                <?php endif; ?>
            </ul>

        </div>
    </nav>