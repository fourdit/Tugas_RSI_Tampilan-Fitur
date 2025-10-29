<?php
/**
 * ZENERGY - Layout Template
 * Template utama dengan header dan sidebar
 */
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZENERGY - Catatan Listrik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="public/css/style.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <div class="header">
        <div class="logo">
            <img src="public/images/logo.png" alt="ZENERGY Logo" 
                 onerror="this.src='data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' fill=\'none\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Crect width=\'40\' height=\'40\' rx=\'8\' fill=\'%23fd7e14\'/%3E%3Cpath d=\'M20 10L12 22H20L18 30L28 18H20L22 10H20Z\' fill=\'white\'/%3E%3C/svg%3E'">
            <span>ZENERGY</span>
        </div>
        <div class="profile">
            <img src="public/images/profile.jpg" alt="Profile" class="rounded-circle" 
                 onerror="this.src='data:image/svg+xml,%3Csvg width=\'40\' height=\'40\' viewBox=\'0 0 40 40\' fill=\'none\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Ccircle cx=\'20\' cy=\'20\' r=\'20\' fill=\'%23e0e0e0\'/%3E%3Ccircle cx=\'20\' cy=\'16\' r=\'6\' fill=\'%23999\'/%3E%3Cpath d=\'M8 32C8 26 12 22 20 22C28 22 32 26 32 32\' fill=\'%23999\'/%3E%3C/svg%3E'">
            <span>Jiwoo</span>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="sidebar">
        <a href="index.php" class="sidebar-item <?= (!isset($_GET['page']) || $_GET['page'] == '') ? 'active' : '' ?>">
            <i class="bi bi-lightning-charge"></i>
            <span>Catatan Listrik</span>
        </a>
        <div class="sidebar-item">
            <i class="bi bi-bar-chart"></i>
            <span>Fitur Lain</span>
        </div>
        <div class="sidebar-item">
            <i class="bi bi-gear"></i>
            <span>Fitur Lain</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <?php 
        // Display success message
        if (isset($_SESSION['success'])): 
        ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php 
        // Load content
        echo $content; 
        ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/catatan.js"></script>
</body>
</html>