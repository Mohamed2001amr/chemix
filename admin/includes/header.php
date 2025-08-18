<?php
session_start();
require_once '../includes/functions.php';

// Check if user is logged in and is admin
if (!is_logged_in() || !is_admin()) {
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
    redirect('login.php');
    exit();
}

// Get some basic stats
global $conn;

// Count products
$query = "SELECT COUNT(*) as total FROM products";
$result = mysqli_query($conn, $query);
$products_count = mysqli_fetch_assoc($result)['total'];

// Count orders
$query = "SELECT COUNT(*) as total FROM orders";
$result = mysqli_query($conn, $query);
$orders_count = mysqli_fetch_assoc($result)['total'];

// Count users
$query = "SELECT COUNT(*) as total FROM users WHERE user_type = 'customer'";
$result = mysqli_query($conn, $query);
$users_count = mysqli_fetch_assoc($result)['total'];

// Get current page for highlighting active sidebar item
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Chemical Hub</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="admin-page">
    <div class="admin-container">
        <div class="admin-sidebar">
            <div class="admin-brand">
                <h2>Chemical Hub</h2>
                <p>Admin Panel</p>
            </div>
            
            <div class="admin-nav">
                <a href="index.php" class="admin-nav-item <?php echo $current_page == 'index.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="products.php" class="admin-nav-item <?php echo $current_page == 'products.php' || $current_page == 'add_product.php' || $current_page == 'edit_product.php' ? 'active' : ''; ?>">
                    <i class="fas fa-box"></i> Products <span class="badge"><?php echo $products_count; ?></span>
                </a>
                <a href="categories.php" class="admin-nav-item <?php echo $current_page == 'categories.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tags"></i> Categories
                </a>
                <a href="orders.php" class="admin-nav-item <?php echo $current_page == 'orders.php' || $current_page == 'view_order.php' ? 'active' : ''; ?>">
                    <i class="fas fa-shopping-cart"></i> Orders <span class="badge"><?php echo $orders_count; ?></span>
                </a>
                <a href="users.php" class="admin-nav-item <?php echo $current_page == 'users.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users"></i> Users <span class="badge"><?php echo $users_count; ?></span>
                </a>
                <a href="settings.php" class="admin-nav-item <?php echo $current_page == 'settings.php' ? 'active' : ''; ?>">
                    <i class="fas fa-cog"></i> Settings
                </a>
            </div>
            
            <div class="admin-user">
                <div class="admin-user-info">
                    <i class="fas fa-user-circle"></i>
                    <div>
                        <h4><?php echo $_SESSION['username']; ?></h4>
                        <p>Administrator</p>
                    </div>
                </div>
                <div class="admin-actions">
                    <a href="../index.php" target="_blank" class="admin-action-btn" title="View Website">
                        <i class="fas fa-globe"></i>
                    </a>
                    <a href="logout.php" class="admin-action-btn" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="admin-content">
            <div class="admin-header">
                <div class="admin-header-title">
                    <button class="toggle-sidebar">
                        <i class="fas fa-bars"></i>
                    </button>
                    <?php 
                    // Set page title based on current page
                    switch ($current_page) {
                        case 'index.php':
                            echo '<h1>Dashboard</h1>';
                            break;
                        case 'products.php':
                            echo '<h1>Products</h1>';
                            break;
                        case 'add_product.php':
                            echo '<h1>Add Product</h1>';
                            break;
                        case 'edit_product.php':
                            echo '<h1>Edit Product</h1>';
                            break;
                        case 'categories.php':
                            echo '<h1>Categories</h1>';
                            break;
                        case 'orders.php':
                            echo '<h1>Orders</h1>';
                            break;
                        case 'view_order.php':
                            echo '<h1>Order Details</h1>';
                            break;
                        case 'users.php':
                            echo '<h1>Users</h1>';
                            break;
                        case 'settings.php':
                            echo '<h1>Settings</h1>';
                            break;
                        default:
                            echo '<h1>Admin Panel</h1>';
                    }
                    ?>
                </div>
                
                <div class="admin-header-actions">
                    <div class="admin-search">
                        <form action="search.php" method="GET">
                            <input type="text" name="q" placeholder="Search...">
                            <button type="submit"><i class="fas fa-search"></i></button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="admin-main">
                <?php
                // Display session messages if exists
                if(isset($_SESSION['error_message'])) {
                    echo '<div class="alert alert-danger">' . $_SESSION['error_message'] . '</div>';
                    unset($_SESSION['error_message']);
                }
                
                if(isset($_SESSION['success_message'])) {
                    echo '<div class="alert alert-success">' . $_SESSION['success_message'] . '</div>';
                    unset($_SESSION['success_message']);
                }
                ?>
            </div>
        </div>
    </div>
</body>
</html> 