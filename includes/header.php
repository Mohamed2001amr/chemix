<?php
// Start session and include functions before any output
session_start();
require_once 'includes/functions.php';

// Get cart summary if cart exists
$cart_summary = get_cart_summary();

// Make sure there are no extra spaces, line breaks or BOM before the opening PHP tag
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chemix - Professional Chemical Supplies</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Add Three.js for 3D model viewer -->
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/build/three.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/examples/js/controls/OrbitControls.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/three@0.132.2/examples/js/loaders/GLTFLoader.js"></script>
    
    <style>
    /* Enhanced Header Styles */
    header {
        background: #fff;
        box-shadow: 0 2px 15px rgba(0, 0, 0, 0.08);
        position: sticky;
        top: 0;
        z-index: 1000;
        transition: all 0.3s ease;
    }
    
    header .container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 0;
    }
    
    .logo a {
        display: block;
    }
    
    .site-logo {
        height: 45px;
        transition: all 0.3s ease;
    }

    /* Main Navigation */
    .main-nav {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 10px;
    }
    
    .main-nav li {
        position: relative;
    }
    
    .main-nav a {
        text-decoration: none;
        color: #333;
        font-weight: 500;
        padding: 8px 16px;
        display: block;
        transition: all 0.3s ease;
        border-radius: 4px;
        font-size: 15px;
    }
    
    .main-nav a:hover {
        color: var(--primary-color);
        background-color: rgba(var(--primary-color-rgb), 0.05);
    }
    
    .main-nav li.active a {
        color: var(--primary-color);
        font-weight: 600;
    }

    /* Dropdown Styles */
    .dropdown {
        position: relative;
    }
    
    .dropdown-content {
        position: absolute;
        background: #fff;
        min-width: 200px;
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        padding: 10px 0;
        z-index: 1001;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.3s ease;
        overflow: hidden;
        top: 100%;
        left: 0;
        border: 1px solid rgba(0, 0, 0, 0.05);
    }
    
    .dropdown:hover .dropdown-content {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }
    
    .dropdown-content a {
        color: #555;
        padding: 10px 20px;
        display: block;
        font-weight: 400;
        font-size: 14px;
        transition: all 0.2s;
        text-align: left;
    }
    
    .dropdown-content a:hover {
        background-color: rgba(var(--primary-color-rgb), 0.05);
        color: var(--primary-color);
        padding-left: 24px;
    }
    
    .dropdown i.fa-caret-down {
        margin-left: 2px;
        font-size: 14px;
        transition: transform 0.3s ease;
    }
    
    .dropdown:hover i.fa-caret-down {
        transform: rotate(180deg);
    }

    /* User Actions Area */
    .user-actions {
        display: flex;
        align-items: center;
        gap: 20px;
    }
    
    /* Cart Styles */
    .cart {
        position: relative;
    }
    
    .cart-icon {
        position: relative;
        font-size: 20px;
        color: #555;
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        transition: all 0.3s ease;
        background: rgba(var(--primary-color-rgb), 0.05);
    }
    
    .cart-icon:hover {
        background: rgba(var(--primary-color-rgb), 0.1);
        color: var(--primary-color);
        transform: translateY(-2px);
    }
    
    .cart-count {
        position: absolute;
        top: -5px;
        right: -5px;
        background: var(--primary-color);
        color: white;
        font-size: 11px;
        font-weight: 600;
        height: 18px;
        width: 18px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
    }

    /* User Menu */
    .user-menu {
        display: flex;
        align-items: center;
        gap: 15px;
    }
    
    .user-icon {
        display: flex;
        align-items: center;
        color: #333;
        text-decoration: none;
        transition: all 0.3s ease;
        font-weight: 500;
        font-size: 15px;
        padding: 8px 16px;
        border-radius: 4px;
    }
    
    .user-icon i {
        margin-right: 8px;
        font-size: 16px;
    }
    
    .user-icon:hover {
        color: var(--primary-color);
        background: rgba(var(--primary-color-rgb), 0.05);
    }
    
    /* Login/Register buttons */
    .login-btn, .register-btn {
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 500;
        font-size: 14px;
        text-decoration: none;
        transition: all 0.3s ease;
        text-align: center;
    }
    
    .login-btn {
        color: var(--primary-color);
        background-color: rgba(var(--primary-color-rgb), 0.1);
    }
    
    .login-btn:hover {
        background-color: rgba(var(--primary-color-rgb), 0.15);
        transform: translateY(-2px);
    }
    
    .register-btn {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        box-shadow: 0 4px 10px rgba(var(--primary-color-rgb), 0.25);
    }
    
    .register-btn:hover {
        box-shadow: 0 6px 15px rgba(var(--primary-color-rgb), 0.3);
        transform: translateY(-2px);
    }
    
    /* Responsive Styles */
    .mobile-menu-toggle {
        display: none;
        cursor: pointer;
        width: 40px;
        height: 40px;
        border-radius: 4px;
        align-items: center;
        justify-content: center;
        background: rgba(var(--primary-color-rgb), 0.05);
    }
    
    .mobile-menu-toggle i {
        font-size: 20px;
        color: #555;
    }
    
    /* Alert Messages */
    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        border-left: 4px solid transparent;
    }
    
    .alert i {
        margin-right: 10px;
        font-size: 20px;
    }
    
    .alert.alert-success {
        background-color: rgba(var(--primary-color-rgb), 0.1);
        color: var(--primary-color);
        border-color: var(--primary-color);
    }
    
    .alert.alert-danger {
        background-color: #ffebee;
        color: #d32f2f;
        border-color: #d32f2f;
    }

    /* Highlight current page */
    <?php 
    $current_page = basename($_SERVER['PHP_SELF']);
    switch ($current_page) {
        case 'index.php':
            echo '.main-nav li:nth-child(1) a { color: var(--primary-color); font-weight: 600; }';
            break;
        case 'products.php':
            echo '.main-nav li:nth-child(2) a { color: var(--primary-color); font-weight: 600; }';
            break;
        case 'about.php':
            echo '.main-nav li:nth-child(4) a { color: var(--primary-color); font-weight: 600; }';
            break;
        case 'contact.php':
            echo '.main-nav li:nth-child(5) a { color: var(--primary-color); font-weight: 600; }';
            break;
    }
    ?>
    
    /* Responsive Design */
    @media (max-width: 992px) {
        .main-nav {
            position: fixed;
            flex-direction: column;
            background: white;
            top: 75px;
            left: 0;
            right: 0;
            height: calc(100vh - 75px);
            padding: 20px;
            z-index: 1000;
            transform: translateX(-100%);
            transition: all 0.3s ease-in-out;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .main-nav.active {
            transform: translateX(0);
        }
        
        .mobile-menu-toggle {
            display: flex;
        }
        
        .dropdown-content {
            position: static;
            opacity: 1;
            visibility: visible;
            box-shadow: none;
            padding-left: 20px;
            transform: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            width: 100%;
            border: none;
        }
        
        .dropdown.active .dropdown-content {
            max-height: 300px;
        }
        
        .user-menu {
            margin-left: auto;
        }
    }
    
    @media (max-width: 768px) {
        .user-menu {
            gap: 10px;
        }
        
        .login-btn, .register-btn {
            padding: 6px 12px;
            font-size: 13px;
        }
        
        .user-icon span {
            display: none;
        }
    }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <div class="mobile-menu-toggle">
                <i class="fas fa-bars"></i>
            </div>
            
            <div class="logo">
                <a href="index.php">
                    <img src="img/logo.png" alt="Chemix Logo" class="site-logo">
                </a>
            </div>
            
            <nav>
                <ul class="main-nav">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="products.php">Products</a></li>
                    <li class="dropdown">
                        <a href="javascript:void(0)">Categories <i class="fas fa-caret-down"></i></a>
                        <div class="dropdown-content">
                            <?php 
                            $categories = get_all_categories();
                            foreach($categories as $category): 
                            ?>
                                <a href="products.php?category=<?php echo urlencode($category['name']); ?>"><?php echo $category['name']; ?></a>
                            <?php endforeach; ?>
                        </div>
                    </li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="contact.php">Contact</a></li>
                </ul>
            </nav>
            
            <div class="user-actions">
                <div class="cart">
                    <a href="cart.php" class="cart-icon" title="Shopping Cart">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count"><?php echo $cart_summary['total_items']; ?></span>
                    </a>
                </div>
                
                <div class="user-menu">
                    <?php if(is_logged_in()): ?>
                        <div class="dropdown">
                            <a href="javascript:void(0)" class="user-icon">
                                <i class="fas fa-user-circle"></i>
                                <span><?php echo $_SESSION['username']; ?></span>
                            </a>
                            <div class="dropdown-content">
                                <a href="profile.php"><i class="fas fa-user-cog"></i> My Profile</a>
                                <a href="orders.php"><i class="fas fa-shopping-bag"></i> My Orders</a>
                                <?php if(is_admin()): ?>
                                    <a href="admin/index.php"><i class="fas fa-tachometer-alt"></i> Admin Panel</a>
                                <?php endif; ?>
                                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                            </div>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="login-btn">Login</a>
                        <a href="register.php" class="register-btn">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <div class="container main-container">
        <?php
        // Display session messages if exists
        if(isset($_SESSION['error_message'])) {
            echo '<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>' . display_error($_SESSION['error_message']) . '</div>';
            unset($_SESSION['error_message']);
        }
        
        if(isset($_SESSION['success_message'])) {
            echo '<div class="alert alert-success"><i class="fas fa-check-circle"></i>' . display_success($_SESSION['success_message']) . '</div>';
            unset($_SESSION['success_message']);
        }
        ?>
    </div>
    
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Mobile menu toggle
        const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
        const mainNav = document.querySelector('.main-nav');
        
        if (mobileMenuToggle) {
            mobileMenuToggle.addEventListener('click', function() {
                mainNav.classList.toggle('active');
                this.querySelector('i').classList.toggle('fa-bars');
                this.querySelector('i').classList.toggle('fa-times');
            });
        }
        
        // Dropdown toggle for mobile
        const dropdowns = document.querySelectorAll('.dropdown');
        if (window.innerWidth <= 992) {
            dropdowns.forEach(dropdown => {
                const dropdownLink = dropdown.querySelector('a');
                dropdownLink.addEventListener('click', function(e) {
                    if (window.innerWidth <= 992) {
                        e.preventDefault();
                        dropdown.classList.toggle('active');
                    }
                });
            });
        }
        
        // Shrink header on scroll
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.style.boxShadow = '0 4px 20px rgba(0, 0, 0, 0.1)';
            } else {
                header.style.boxShadow = '0 2px 15px rgba(0, 0, 0, 0.08)';
            }
        });
    });
    </script>
</body>
</html> 