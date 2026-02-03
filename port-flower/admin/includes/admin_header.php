<?php
/**
 * Admin Header Include
 */

// Ensure admin is logged in
if (!isAdmin()) {
    redirect('/port-flower/admin/login.php');
}

$adminPage = basename($_SERVER['PHP_SELF'], '.php');
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>
        <?php echo isset($pageTitle) ? escape($pageTitle) . ' | ' : ''; ?>Admin -
        <?php echo SITE_NAME; ?>
    </title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>css/style.css">
    <link rel="stylesheet" href="<?php echo ASSETS_PATH; ?>css/admin.css">
</head>

<body class="admin-body">
    <!-- Admin Sidebar -->
    <aside class="admin-sidebar">
        <div class="admin-logo">
            <a href="/port-flower/admin/">Flower<span>Shop</span></a>
            <span class="admin-badge">Admin</span>
        </div>

        <nav class="admin-nav">
            <a href="/port-flower/admin/" class="admin-nav-link <?php echo $adminPage === 'index' ? 'active' : ''; ?>">
                📊 Dashboard
            </a>
            <a href="/port-flower/admin/categories.php"
                class="admin-nav-link <?php echo $adminPage === 'categories' ? 'active' : ''; ?>">
                📁 Categories
            </a>
            <a href="/port-flower/admin/products.php"
                class="admin-nav-link <?php echo $adminPage === 'products' ? 'active' : ''; ?>">
                🌷 Products
            </a>
            <a href="/port-flower/admin/orders.php"
                class="admin-nav-link <?php echo $adminPage === 'orders' ? 'active' : ''; ?>">
                📦 Orders
            </a>
        </nav>

        <div class="admin-footer">
            <a href="<?php echo SITE_URL; ?>" target="_blank">View Store →</a>
            <a href="<?php echo SITE_URL; ?>api/auth.php?action=logout">Logout</a>
        </div>
    </aside>

    <!-- Admin Main Content -->
    <main class="admin-main">
        <header class="admin-header">
            <h1>
                <?php echo isset($pageTitle) ? escape($pageTitle) : 'Dashboard'; ?>
            </h1>
            <div class="admin-user">
                👤
                <?php echo escape(getCurrentUserName()); ?>
            </div>
        </header>

        <div class="admin-content">