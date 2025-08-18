<?php
require_once 'includes/header.php';

// Get filter parameters
$category = isset($_GET['category']) ? $_GET['category'] : '';
$min_price = isset($_GET['min_price']) ? floatval($_GET['min_price']) : 0;
$max_price = isset($_GET['max_price']) ? floatval($_GET['max_price']) : 1000;
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'name_asc';

// Get all categories for the filter dropdown
$categories = get_all_categories();

// Get category product counts
$category_counts = [];
foreach ($categories as $cat) {
    $cat_products = get_products_by_category($cat['name']);
    $category_counts[$cat['name']] = is_array($cat_products) ? count($cat_products) : 0;
}

// Get all products count for "All Categories"
$all_products = get_all_products();
$all_products_count = is_array($all_products) ? count($all_products) : 0;

// Get products based on filters
$products = [];
if (!empty($category)) {
    $products = get_products_by_category($category);
} else {
    $products = get_all_products();
}

// Ensure products is an array
if (!is_array($products)) {
    // Convert mysqli_result to array if needed
    $products_array = [];
    if ($products instanceof mysqli_result) {
        while ($row = $products->fetch_assoc()) {
            $products_array[] = $row;
        }
        $products = $products_array;
    } else {
        $products = [];
    }
}

// Filter by price
$filtered_products = [];
foreach ($products as $product) {
    if ($product['price'] >= $min_price && $product['price'] <= $max_price) {
        $filtered_products[] = $product;
    }
}
$products = $filtered_products;

// Sort products
if ($sort == 'price_asc') {
    usort($products, function($a, $b) {
        return $a['price'] - $b['price'];
    });
} elseif ($sort == 'price_desc') {
    usort($products, function($a, $b) {
        return $b['price'] - $a['price'];
    });
} elseif ($sort == 'name_desc') {
    usort($products, function($a, $b) {
        return strcmp($b['name'], $a['name']);
    });
} else { // name_asc is default
    usort($products, function($a, $b) {
        return strcmp($a['name'], $b['name']);
    });
}
?>

<div class="products-page">
    <div class="container">
        <div class="products-header">
            <h1 class="products-title"><?php echo !empty($category) ? htmlspecialchars($category) : 'All Products'; ?></h1>
            <div class="products-count"><?php echo count($products); ?> products found</div>
        </div>
        
        <div class="products-content">
            <div class="filter-sidebar">
                <div class="filter-header">
                    <h3><i class="fas fa-filter"></i> Filters</h3>
                    <button type="button" class="filter-toggle d-md-none" id="filter-toggle">
                        <i class="fas fa-sliders-h"></i>
                    </button>
                </div>
                
                <div class="filter-body" id="filter-body">
                    <form action="products.php" method="GET" id="filter-form">
                        <?php if (!empty($category)): ?>
                        <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                        <?php endif; ?>
                        
                        <div class="filter-section">
                            <h4>Categories</h4>
                            <ul class="category-list custom-scrollbar">
                                <li>
                                    <a href="products.php" <?php echo empty($category) ? 'class="active"' : ''; ?>>
                                        <span class="category-name">All Categories</span>
                                        <span class="category-count badge"><?php echo $all_products_count; ?></span>
                                    </a>
                                </li>
                                <?php foreach ($categories as $cat): ?>
                                <li>
                                    <a href="products.php?category=<?php echo urlencode($cat['name']); ?>" 
                                       <?php echo $category == $cat['name'] ? 'class="active"' : ''; ?>>
                                        <span class="category-name"><?php echo htmlspecialchars($cat['name']); ?></span>
                                        <span class="category-count badge"><?php echo $category_counts[$cat['name']]; ?></span>
                                    </a>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        
                        <div class="filter-section">
                            <h4>Price Range</h4>
                            <div class="price-slider-container">
                                <div class="price-values">
                                    <span id="price-min-display">$<?php echo number_format($min_price, 2); ?></span>
                                    <span id="price-max-display">$<?php echo number_format($max_price, 2); ?></span>
                                </div>
                                <div class="range-slider">
                                    <input type="range" id="price-min-slider" min="0" max="1000" step="10" value="<?php echo $min_price; ?>" class="slider">
                                    <input type="range" id="price-max-slider" min="0" max="1000" step="10" value="<?php echo $max_price; ?>" class="slider">
                                </div>
                                <input type="hidden" id="min-price" name="min_price" value="<?php echo $min_price; ?>">
                                <input type="hidden" id="max-price" name="max_price" value="<?php echo $max_price; ?>">
                            </div>
                        </div>
                        
                        <div class="filter-section">
                            <h4>Sort By</h4>
                            <select name="sort" id="sort" class="custom-select">
                                <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                                <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                                <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price (Low to High)</option>
                                <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price (High to Low)</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-apply-filter">
                            <i class="fas fa-check"></i> Apply Filters
                        </button>
                        <button type="button" id="reset-filters" class="btn btn-outline-secondary">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </form>
                </div>
            </div>
            
            <div class="products-display">
                <?php if (!empty($products)): ?>
                    <div class="view-options">
                        <div class="sort-mobile d-md-none">
                            <select class="mobile-sort custom-select" onchange="document.getElementById('sort').value=this.value; document.getElementById('filter-form').submit();">
                                <option value="name_asc" <?php echo $sort == 'name_asc' ? 'selected' : ''; ?>>Name (A-Z)</option>
                                <option value="name_desc" <?php echo $sort == 'name_desc' ? 'selected' : ''; ?>>Name (Z-A)</option>
                                <option value="price_asc" <?php echo $sort == 'price_asc' ? 'selected' : ''; ?>>Price (Low to High)</option>
                                <option value="price_desc" <?php echo $sort == 'price_desc' ? 'selected' : ''; ?>>Price (High to Low)</option>
                            </select>
                        </div>
                        <div class="view-switcher">
                            <button class="btn btn-sm btn-outline-secondary view-btn active" data-view="grid">
                                <i class="fas fa-th-large"></i>
                            </button>
                            <button class="btn btn-sm btn-outline-secondary view-btn" data-view="list">
                                <i class="fas fa-list"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="products-grid" id="products-container">
                        <?php foreach ($products as $product): ?>
                        <?php 
                        // Get product image path with fallbacks
                        $image_path = get_product_image_path($product['image_url']);
                        $in_stock = $product['stock_quantity'] > 0;
                        ?>
                        <div class="product-card">
                            <div class="product-badges">
                                <?php if (!$in_stock): ?>
                                <span class="badge badge-sold-out">Out of Stock</span>
                                <?php endif; ?>
                                <?php if (isset($product['is_new']) && $product['is_new']): ?>
                                <span class="badge badge-new">New</span>
                                <?php endif; ?>
                                <?php if (isset($product['discount']) && $product['discount'] > 0): ?>
                                <span class="badge badge-sale">-<?php echo $product['discount']; ?>%</span>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-img">
                                <a href="product.php?id=<?php echo $product['id']; ?>">
                                    <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" loading="lazy">
                                    <?php if (isset($product['secondary_image'])): ?>
                                    <img class="secondary-image" src="<?php echo get_product_image_path($product['secondary_image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?> - Hover Image" loading="lazy">
                                    <?php endif; ?>
                                </a>
                                <div class="product-actions">
                                    <button class="action-btn quick-view" data-product-id="<?php echo $product['id']; ?>" title="Quick View">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                    <?php if ($in_stock): ?>
                                    <button class="action-btn add-to-cart" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, 1)" title="Add to Cart">
                                        <i class="fas fa-cart-plus"></i>
                                    </button>
                                    <?php endif; ?>
                                    <button class="action-btn add-to-wishlist" data-product-id="<?php echo $product['id']; ?>" title="Add to Wishlist">
                                        <i class="far fa-heart"></i>
                                    </button>
                                    <button class="action-btn add-to-compare" data-product-id="<?php echo $product['id']; ?>" title="Compare">
                                        <i class="fas fa-exchange-alt"></i>
                                    </button>
                                </div>
                                <?php if ($in_stock): ?>
                                <div class="product-stock-info">
                                    <div class="stock-bar">
                                        <?php
                                        $stock_percentage = 100;
                                        if (isset($product['stock_quantity']) && isset($product['total_stock'])) {
                                            $stock_percentage = min(100, round(($product['stock_quantity'] / $product['total_stock']) * 100));
                                        }
                                        ?>
                                        <div class="stock-progress" style="width: <?php echo $stock_percentage; ?>%"></div>
                                    </div>
                                    <div class="stock-text">
                                        <strong><?php echo isset($product['stock_quantity']) ? $product['stock_quantity'] : 'Several'; ?></strong> items available
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="product-info">
                                <div class="product-meta">
                                    <div class="product-category"><?php echo htmlspecialchars($product['category']); ?></div>
                                    <?php if (isset($product['brand'])): ?>
                                    <div class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></div>
                                    <?php endif; ?>
                                </div>
                                <h3 class="product-name">
                                    <a href="product.php?id=<?php echo $product['id']; ?>">
                                        <?php echo htmlspecialchars($product['name']); ?>
                                    </a>
                                </h3>
                                <div class="product-rating-price">
                                    <div class="product-price">
                                        <?php if (isset($product['old_price']) && $product['old_price'] > $product['price']): ?>
                                        <span class="old-price">$<?php echo number_format($product['old_price'], 2); ?></span>
                                        <?php endif; ?>
                                        <span class="current-price">$<?php echo number_format($product['price'], 2); ?></span>
                                    </div>
                                    <?php if (isset($product['rating'])): ?>
                                    <div class="product-rating">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <?php if ($i <= round($product['rating'])): ?>
                                                <i class="fas fa-star"></i>
                                            <?php elseif ($i - 0.5 <= $product['rating']): ?>
                                                <i class="fas fa-star-half-alt"></i>
                                            <?php else: ?>
                                                <i class="far fa-star"></i>
                                            <?php endif; ?>
                                        <?php endfor; ?>
                                        <?php if (isset($product['reviews_count'])): ?>
                                        <span class="rating-count">(<?php echo $product['reviews_count']; ?>)</span>
                                        <?php endif; ?>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="product-description d-none d-list-block">
                                    <?php if (isset($product['short_description'])): ?>
                                    <p><?php echo htmlspecialchars($product['short_description']); ?></p>
                                    <?php else: ?>
                                    <p>This premium product offers exceptional quality and value for money. Designed with attention to detail and crafted with care.</p>
                                    <?php endif; ?>
                                    <?php if (isset($product['features']) && is_array($product['features']) && count($product['features']) > 0): ?>
                                    <ul class="product-features">
                                        <?php foreach($product['features'] as $feature): ?>
                                        <li><i class="fas fa-check"></i> <?php echo htmlspecialchars($feature); ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                    <?php endif; ?>
                                </div>
                                <div class="product-countdown d-none d-list-block">
                                    <?php if (isset($product['sale_ends'])): ?>
                                    <div class="countdown" data-end="<?php echo $product['sale_ends']; ?>">
                                        <div class="countdown-item">
                                            <span class="days">00</span>
                                            <span class="countdown-label">Days</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="hours">00</span>
                                            <span class="countdown-label">Hours</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="minutes">00</span>
                                            <span class="countdown-label">Mins</span>
                                        </div>
                                        <div class="countdown-item">
                                            <span class="seconds">00</span>
                                            <span class="countdown-label">Secs</span>
                                        </div>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                <div class="list-actions d-none d-list-flex">
                                    <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn-outline-primary">
                                        <i class="fas fa-info-circle"></i> View Details
                                    </a>
                                    <?php if ($in_stock): ?>
                                    <button class="btn btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, 1)">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                    <?php else: ?>
                                    <button class="btn btn-secondary" disabled>Out of Stock</button>
                                    <?php endif; ?>
                                    <button class="btn btn-icon btn-wishlist" data-product-id="<?php echo $product['id']; ?>">
                                        <i class="far fa-heart"></i>
                                    </button>
                                </div>
                            </div>
                            <?php if ($in_stock && isset($product['discount']) && $product['discount'] > 0): ?>
                            <div class="product-timer">
                                <div class="timer-icon">
                                    <i class="far fa-clock"></i>
                                </div>
                                <div class="timer-text">Limited Time Offer</div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="no-products">
                        <div class="no-products-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>No Products Found</h3>
                        <p>We couldn't find any products matching your criteria.</p>
                        <a href="products.php" class="btn btn-primary">View All Products</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Quick View Modal -->
<div class="modal fade" id="quickViewModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <div class="modal-body">
                <div class="quick-view-content">
                    <!-- Content will be loaded dynamically -->
                    <div class="quick-view-loading">
                        <div class="spinner-border text-primary" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Price range slider functionality
document.addEventListener('DOMContentLoaded', function() {
    // Price slider
    const minSlider = document.getElementById('price-min-slider');
    const maxSlider = document.getElementById('price-max-slider');
    const minInput = document.getElementById('min-price');
    const maxInput = document.getElementById('max-price');
    const minDisplay = document.getElementById('price-min-display');
    const maxDisplay = document.getElementById('price-max-display');
    
    if (minSlider && maxSlider) {
        minSlider.addEventListener('input', function() {
            if (parseInt(minSlider.value) > parseInt(maxSlider.value)) {
                minSlider.value = maxSlider.value;
            }
            minInput.value = minSlider.value;
            minDisplay.textContent = '$' + parseFloat(minSlider.value).toFixed(2);
        });
        
        maxSlider.addEventListener('input', function() {
            if (parseInt(maxSlider.value) < parseInt(minSlider.value)) {
                maxSlider.value = minSlider.value;
            }
            maxInput.value = maxSlider.value;
            maxDisplay.textContent = '$' + parseFloat(maxSlider.value).toFixed(2);
        });
    }
    
    // Reset filters
    const resetBtn = document.getElementById('reset-filters');
    if (resetBtn) {
        resetBtn.addEventListener('click', function() {
            window.location.href = 'products.php';
        });
    }
    
    // Filter toggle for mobile
    const filterToggle = document.getElementById('filter-toggle');
    const filterBody = document.getElementById('filter-body');
    if (filterToggle && filterBody) {
        filterToggle.addEventListener('click', function() {
            filterBody.classList.toggle('show-filter');
        });
    }
    
    // View switcher (grid/list)
    const viewButtons = document.querySelectorAll('.view-btn');
    const productsContainer = document.getElementById('products-container');
    if (viewButtons.length && productsContainer) {
        viewButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const view = this.getAttribute('data-view');
                
                // Remove active class from all buttons
                viewButtons.forEach(btn => btn.classList.remove('active'));
                
                // Add active class to clicked button
                this.classList.add('active');
                
                // Update container class
                productsContainer.classList.remove('products-grid', 'products-list');
                productsContainer.classList.add('products-' + view);
                
                // Save preference in localStorage
                localStorage.setItem('product_view_preference', view);
            });
        });
        
        // Check if user has a preference
        const savedView = localStorage.getItem('product_view_preference');
        if (savedView) {
            const targetBtn = document.querySelector(`.view-btn[data-view="${savedView}"]`);
            if (targetBtn) {
                targetBtn.click();
            }
        }
    }
    
    // Quick view functionality
    const quickViewButtons = document.querySelectorAll('.quick-view');
    if (quickViewButtons.length) {
        quickViewButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const productId = this.getAttribute('data-product-id');
                const modal = document.getElementById('quickViewModal');
                const content = modal.querySelector('.quick-view-content');
                
                // Show loading spinner
                content.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="sr-only">Loading...</span></div>';
                
                // Open modal
                $('#quickViewModal').modal('show');
                
                // Fetch product details via AJAX
                fetch('ajax/quick-view.php?id=' + productId)
                    .then(response => response.text())
                    .then(html => {
                        content.innerHTML = html;
                        
                        // Initialize any sliders or functionality inside the modal
                        if (typeof initQuickViewFunctionality === 'function') {
                            initQuickViewFunctionality();
                        }
                    })
                    .catch(error => {
                        content.innerHTML = '<div class="alert alert-danger">Error loading product details</div>';
                    });
            });
        });
    }
    
    // Initialize sort select change handler
    const sortSelect = document.getElementById('sort');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            document.getElementById('filter-form').submit();
        });
    }
    
    // Wishlist functionality
    const wishlistButtons = document.querySelectorAll('.add-to-wishlist, .btn-wishlist');
    if (wishlistButtons.length) {
        wishlistButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                // Toggle heart icon
                const heartIcon = this.querySelector('i');
                if (heartIcon.classList.contains('far')) {
                    heartIcon.classList.remove('far');
                    heartIcon.classList.add('fas');
                    
                    // Animation effect
                    this.classList.add('wishlist-added');
                    setTimeout(() => {
                        this.classList.remove('wishlist-added');
                    }, 1000);
                    
                    // Show toast notification
                    showToast('Product added to wishlist', 'success');
                } else {
                    heartIcon.classList.remove('fas');
                    heartIcon.classList.add('far');
                    
                    // Show toast notification
                    showToast('Product removed from wishlist', 'info');
                }
                
                // Save to wishlist via AJAX
                fetch('ajax/wishlist.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=${heartIcon.classList.contains('fas') ? 'add' : 'remove'}&product_id=${productId}`
                })
                .catch(error => {
                    console.error('Wishlist error:', error);
                });
            });
        });
    }
    
    // Compare functionality
    const compareButtons = document.querySelectorAll('.add-to-compare');
    if (compareButtons.length) {
        compareButtons.forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-product-id');
                
                // You can implement compare functionality here
                showToast('Product added to compare list', 'success');
                
                // Save to compare via AJAX
                fetch('ajax/compare.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `action=add&product_id=${productId}`
                })
                .catch(error => {
                    console.error('Compare error:', error);
                });
            });
        });
    }
    
    // Countdown timer functionality
    const countdowns = document.querySelectorAll('.countdown');
    if (countdowns.length) {
        countdowns.forEach(function(countdownElement) {
            const endDate = new Date(countdownElement.getAttribute('data-end')).getTime();
            
            // Update the countdown every second
            const countdownTimer = setInterval(function() {
                // Get current timestamp
                const now = new Date().getTime();
                
                // Find the distance between now and the countdown date
                const distance = endDate - now;
                
                // If the countdown is finished, clear the interval
                if (distance < 0) {
                    clearInterval(countdownTimer);
                    countdownElement.innerHTML = '<div class="expired">This offer has expired!</div>';
                    return;
                }
                
                // Time calculations for days, hours, minutes and seconds
                const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                const seconds = Math.floor((distance % (1000 * 60)) / 1000);
                
                // Display the result
                countdownElement.querySelector('.days').textContent = days.toString().padStart(2, '0');
                countdownElement.querySelector('.hours').textContent = hours.toString().padStart(2, '0');
                countdownElement.querySelector('.minutes').textContent = minutes.toString().padStart(2, '0');
                countdownElement.querySelector('.seconds').textContent = seconds.toString().padStart(2, '0');
            }, 1000);
        });
    }
    
    // Helper function for showing toast notifications
    function showToast(message, type = 'info') {
        // Check if toast container exists, if not create it
        let toastContainer = document.querySelector('.toast-container');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.className = 'toast-container';
            document.body.appendChild(toastContainer);
        }
        
        // Create toast element
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        toast.innerHTML = `
            <div class="toast-content">
                <i class="fas ${type === 'success' ? 'fa-check-circle' : type === 'error' ? 'fa-exclamation-circle' : 'fa-info-circle'}"></i>
                <div class="toast-message">${message}</div>
            </div>
            <div class="toast-progress"></div>
        `;
        
        // Add toast to container
        toastContainer.appendChild(toast);
        
        // Show toast with animation
        setTimeout(() => {
            toast.classList.add('show');
        }, 10);
        
        // Auto remove toast after 3 seconds
        const toastTimeout = setTimeout(() => {
            toast.classList.remove('show');
            toast.addEventListener('transitionend', function() {
                toast.remove();
            });
        }, 3000);
        
        // Allow clicking to dismiss
        toast.addEventListener('click', function() {
            clearTimeout(toastTimeout);
            toast.classList.remove('show');
            toast.addEventListener('transitionend', function() {
                toast.remove();
            });
        });
    }
    
    // Add to cart animation
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    if (addToCartButtons.length) {
        addToCartButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                // Add visual feedback
                this.classList.add('added');
                setTimeout(() => {
                    this.classList.remove('added');
                }, 1500);
            });
        });
    }
});

// Enhance default addToCart function with animation
const originalAddToCart = window.addToCart || function() {};
window.addToCart = function(id, name, price, quantity) {
    // Call original function if it exists
    if (typeof originalAddToCart === 'function') {
        originalAddToCart(id, name, price, quantity);
    }
    
    // Add floating animation from clicked element to cart icon
    const cartIcon = document.querySelector('.cart-icon') || document.querySelector('.shopping-cart');
    if (cartIcon) {
        // Create floating element
        const floatingItem = document.createElement('div');
        floatingItem.className = 'floating-cart-item';
        floatingItem.innerHTML = '<i class="fas fa-shopping-basket"></i>';
        
        // Position the element at click position
        const rect = event.target.getBoundingClientRect();
        floatingItem.style.top = `${rect.top + window.scrollY}px`;
        floatingItem.style.left = `${rect.left + window.scrollX}px`;
        
        // Add to document
        document.body.appendChild(floatingItem);
        
        // Get the cart position
        const cartRect = cartIcon.getBoundingClientRect();
        const cartX = cartRect.left + cartRect.width / 2 + window.scrollX;
        const cartY = cartRect.top + cartRect.height / 2 + window.scrollY;
        
        // Animate to cart
        setTimeout(() => {
            floatingItem.style.transform = `translate(${cartX - rect.left}px, ${cartY - rect.top}px) scale(0.1)`;
            floatingItem.style.opacity = '0';
        }, 10);
        
        // Remove after animation
        setTimeout(() => {
            floatingItem.remove();
            
            // Show item added notification
            if (typeof showToast === 'function') {
                showToast(`Added ${name} to your cart`, 'success');
            }
            
            // Add shake animation to cart
            cartIcon.classList.add('shake');
            setTimeout(() => {
                cartIcon.classList.remove('shake');
            }, 500);
        }, 800);
    }
};
</script>

<style>
/* Premium Product Page Styling */
.products-page {
    background-color: #f8f9fa;
    padding: 40px 0;
}

.products-header {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
    padding-bottom: 20px;
}

.products-header:after {
    content: '';
    position: absolute;
    width: 80px;
    height: 3px;
    background: linear-gradient(to right, #6a11cb 0%, #2575fc 100%);
    bottom: 0;
    left: 50%;
    transform: translateX(-50%);
}

.products-title {
    font-size: 2.5rem;
    font-weight: 700;
    color: #333;
    margin-bottom: 10px;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.products-count {
    color: #777;
    font-size: 1rem;
}

.products-content {
    display: grid;
    grid-template-columns: 280px 1fr;
    gap: 30px;
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    overflow: hidden;
}

/* Filter Sidebar */
.filter-sidebar {
    background-color: #fff;
    border-right: 1px solid #eee;
    padding: 0;
    height: 100%;
}

.filter-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    background: linear-gradient(to right, #6a11cb 0%, #2575fc 100%);
    color: #fff;
}

.filter-header h3 {
    margin: 0;
    font-size: 1.1rem;
    font-weight: 600;
}

.filter-toggle {
    background: transparent;
    border: none;
    color: #fff;
    font-size: 1.1rem;
    cursor: pointer;
}

.filter-body {
    padding: 20px;
    max-height: 800px;
    overflow-y: auto;
}

.filter-section {
    margin-bottom: 25px;
    border-bottom: 1px solid #eee;
    padding-bottom: 20px;
}

.filter-section:last-child {
    border-bottom: none;
}

.filter-section h4 {
    font-size: 1rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: #333;
    position: relative;
    padding-left: 15px;
}

.filter-section h4:before {
    content: '';
    position: absolute;
    left: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 5px;
    height: 15px;
    background: linear-gradient(to bottom, #6a11cb 0%, #2575fc 100%);
    border-radius: 5px;
}

.category-list {
    list-style: none;
    padding: 0;
    margin: 0;
    max-height: 250px;
    overflow-y: auto;
}

.category-list.custom-scrollbar::-webkit-scrollbar {
    width: 5px;
}

.category-list.custom-scrollbar::-webkit-scrollbar-thumb {
    background: linear-gradient(to bottom, #6a11cb 0%, #2575fc 100%);
    border-radius: 10px;
}

.category-list li {
    margin-bottom: 10px;
}

.category-list a {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    color: #666;
    text-decoration: none;
    transition: all 0.3s;
    border-radius: 5px;
}

.category-list a:hover {
    background-color: #f8f9fa;
    color: #333;
    transform: translateX(5px);
}

.category-list a.active {
    background: linear-gradient(to right, rgba(106, 17, 203, 0.1), rgba(37, 117, 252, 0.1));
    color: #2575fc;
    font-weight: 600;
    border-right: 3px solid #2575fc;
}

.category-count {
    background: #eee;
    color: #666;
    border-radius: 20px;
    padding: 3px 8px;
    font-size: 0.75rem;
    font-weight: 600;
    min-width: 25px;
    text-align: center;
}

.price-slider-container {
    padding: 10px 5px;
}

.price-values {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    color: #666;
    font-weight: 600;
}

.range-slider {
    position: relative;
    height: 5px;
    margin: 25px 0;
}

.slider {
    position: absolute;
    top: 0;
    height: 5px;
    width: 100%;
    background: none;
    pointer-events: none;
    -webkit-appearance: none;
}

.slider::-webkit-slider-thumb {
    -webkit-appearance: none;
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #2575fc;
    cursor: pointer;
    pointer-events: auto;
    box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.2);
}

.slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: #2575fc;
    cursor: pointer;
    pointer-events: auto;
    box-shadow: 0 0 0 4px rgba(37, 117, 252, 0.2);
}

.range-slider:before {
    content: '';
    position: absolute;
    width: 100%;
    height: 5px;
    background: #eee;
    border-radius: 5px;
    top: 50%;
    transform: translateY(-50%);
    left: 0;
}

.custom-select {
    display: block;
    width: 100%;
    padding: 10px 15px;
    border: 1px solid #ddd;
    border-radius: 5px;
    background-color: #fff;
    font-size: 0.9rem;
    color: #333;
    cursor: pointer;
    transition: border-color 0.3s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%232575fc' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: calc(100% - 10px) center;
    background-size: 12px;
}

.custom-select:focus {
    outline: none;
    border-color: #2575fc;
}

.btn-apply-filter {
    width: 100%;
    padding: 12px;
    border-radius: 5px;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    margin-bottom: 10px;
    background: linear-gradient(to right, #6a11cb 0%, #2575fc 100%);
    border: none;
    transition: all 0.3s;
}

.btn-apply-filter:hover {
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.btn-outline-secondary {
    width: 100%;
    padding: 10px;
    border-radius: 5px;
    font-weight: 600;
    border: 1px solid #ddd;
    background: transparent;
    color: #666;
    transition: all 0.3s;
}

.btn-outline-secondary:hover {
    background-color: #f8f9fa;
    color: #333;
}

/* Products Display */
.products-display {
    padding: 20px;
}

.view-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding-bottom: 20px;
    margin-bottom: 20px;
    border-bottom: 1px solid #eee;
}

.view-switcher {
    display: flex;
    gap: 10px;
}

.view-btn {
    width: 40px;
    height: 40px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 5px;
    border: 1px solid #ddd;
    background-color: #fff;
    color: #666;
    cursor: pointer;
    transition: all 0.3s;
}

.view-btn:hover {
    border-color: #2575fc;
    color: #2575fc;
}

.view-btn.active {
    background-color: #2575fc;
    border-color: #2575fc;
    color: #fff;
}

.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
}

.products-list {
    display: grid;
    grid-template-columns: 1fr;
    gap: 20px;
}

.product-card {
    background-color: #fff;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
    transition: all 0.3s;
    position: relative;
}

.product-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
}

.products-list .product-card {
    display: grid;
    grid-template-columns: 250px 1fr;
    height: auto;
}

.product-badges {
    position: absolute;
    top: 10px;
    left: 10px;
    z-index: 10;
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.badge {
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-sold-out {
    background-color: rgba(255, 0, 0, 0.1);
    color: #ff0000;
}

.badge-new {
    background-color: rgba(0, 128, 0, 0.1);
    color: #008000;
}

.badge-sale {
    background-color: rgba(255, 165, 0, 0.1);
    color: #ff8c00;
}

.product-img {
    position: relative;
    height: 240px;
    overflow: hidden;
}

.products-list .product-img {
    height: 100%;
}

.product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.5s;
}

.product-card:hover .product-img img {
    transform: scale(1.05);
}

.product-actions {
    position: absolute;
    bottom: -50px;
    left: 0;
    right: 0;
    display: flex;
    justify-content: center;
    gap: 10px;
    padding: 10px;
    background-color: rgba(255, 255, 255, 0.9);
    transition: bottom 0.3s;
}

.product-card:hover .product-actions {
    bottom: 0;
}

.action-btn {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #fff;
    color: #333;
    border: none;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    cursor: pointer;
    transition: all 0.3s;
}

.action-btn:hover {
    background-color: #2575fc;
    color: #fff;
    transform: translateY(-3px);
}

.product-info {
    padding: 20px;
}

.products-list .product-info {
    padding: 25px;
    display: flex;
    flex-direction: column;
}

.product-meta {
    margin-bottom: 10px;
}

.product-category {
    font-size: 0.8rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.product-brand {
    font-size: 0.8rem;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 1px;
}

.product-name {
    font-size: 1.1rem;
    font-weight: 600;
    margin-bottom: 10px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.products-list .product-name {
    font-size: 1.3rem;
    white-space: normal;
}

.product-name a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s;
}

.product-name a:hover {
    color: #2575fc;
}

.product-rating-price {
    margin-bottom: 15px;
    display: flex;
    align-items: center;
    gap: 10px;
}

.old-price {
    text-decoration: line-through;
    color: #999;
    font-size: 0.9rem;
}

.current-price {
    font-size: 1.1rem;
    font-weight: 700;
    color: #2575fc;
}

.product-rating {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    color: #ffc107;
}

.rating-count {
    color: #888;
    font-size: 0.8rem;
    margin-left: 5px;
}

.d-none {
    display: none;
}

.products-list .d-list-block {
    display: block;
}

.products-list .d-list-flex {
    display: flex;
    gap: 10px;
    margin-top: auto;
}

.list-actions {
    margin-top: 20px;
}

.no-products {
    text-align: center;
    padding: 50px 20px;
}

.no-products-icon {
    font-size: 3rem;
    color: #ddd;
    margin-bottom: 20px;
}

.no-products h3 {
    font-size: 1.5rem;
    margin-bottom: 10px;
    color: #333;
}

.no-products p {
    color: #777;
    margin-bottom: 20px;
}

/* Quick View Modal */
.modal-content {
    border: none;
    border-radius: 10px;
    overflow: hidden;
}

.modal-content .close {
    position: absolute;
    right: 20px;
    top: 20px;
    z-index: 10;
    font-size: 1.5rem;
    background-color: #fff;
    width: 35px;
    height: 35px;
    border-radius: 50%;
    opacity: 0.8;
    display: flex;
    justify-content: center;
    align-items: center;
    box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    transition: all 0.3s;
}

.modal-content .close:hover {
    opacity: 1;
}

.quick-view-loading {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 50px;
}

/* Responsive Adjustments */
@media (max-width: 992px) {
    .products-content {
        grid-template-columns: 230px 1fr;
    }
    
    .products-list .product-card {
        grid-template-columns: 200px 1fr;
    }
}

@media (max-width: 768px) {
    .products-content {
        grid-template-columns: 1fr;
    }
    
    .filter-sidebar {
        border-right: none;
        border-bottom: 1px solid #eee;
    }
    
    .filter-body {
        display: none;
        max-height: none;
    }
    
    .filter-body.show-filter {
        display: block;
    }
    
    .products-list .product-card {
        grid-template-columns: 1fr;
    }
    
    .products-list .product-img {
        height: 240px;
    }
}

/* Animation for product cards */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.product-card {
    animation: fadeIn 0.5s ease forwards;
}

.product-card:nth-child(2) {
    animation-delay: 0.1s;
}

.product-card:nth-child(3) {
    animation-delay: 0.2s;
}

.product-card:nth-child(4) {
    animation-delay: 0.3s;
}

.product-card:nth-child(5) {
    animation-delay: 0.4s;
}

.product-card:nth-child(n+6) {
    animation-delay: 0.5s;
}

/* Toast notifications */
.toast-container {
    position: fixed;
    bottom: 20px;
    right: 20px;
    z-index: 9999;
    display: flex;
    flex-direction: column;
    gap: 10px;
}

.toast {
    min-width: 300px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.15);
    overflow: hidden;
    transform: translateX(100%);
    opacity: 0;
    transition: all 0.3s ease;
}

.toast.show {
    transform: translateX(0);
    opacity: 1;
}

.toast-content {
    display: flex;
    align-items: center;
    padding: 15px;
    gap: 10px;
}

.toast-success {
    border-left: 4px solid #28a745;
}

.toast-error {
    border-left: 4px solid #dc3545;
}

.toast-info {
    border-left: 4px solid #17a2b8;
}

.toast i {
    font-size: 1.2rem;
}

.toast-success i {
    color: #28a745;
}

.toast-error i {
    color: #dc3545;
}

.toast-info i {
    color: #17a2b8;
}

.toast-message {
    flex: 1;
    font-size: 0.9rem;
    color: #333;
}

.toast-progress {
    height: 3px;
    background: linear-gradient(to right, #6a11cb, #2575fc);
    width: 100%;
    animation: toast-progress 3s linear forwards;
}

@keyframes toast-progress {
    0% {
        width: 100%;
    }
    100% {
        width: 0%;
    }
}

/* Floating Cart Animation */
.floating-cart-item {
    position: absolute;
    width: 50px;
    height: 50px;
    background-color: #2575fc;
    color: white;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
    transition: all 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

/* Cart icon shake animation */
@keyframes shake {
    0% { transform: translateX(0); }
    25% { transform: translateX(-5px); }
    50% { transform: translateX(5px); }
    75% { transform: translateX(-5px); }
    100% { transform: translateX(0); }
}

.shake {
    animation: shake 0.5s ease-in-out;
}

/* Add to cart button effect */
.add-to-cart.added {
    background-color: #28a745 !important;
    color: white !important;
}

/* Add to wishlist effect */
@keyframes heart-beat {
    0% { transform: scale(1); }
    15% { transform: scale(1.3); }
    30% { transform: scale(1); }
    45% { transform: scale(1.3); }
    60% { transform: scale(1); }
}

.wishlist-added {
    animation: heart-beat 1s ease-in-out;
}

/* Secondary image on hover */
.product-img {
    position: relative;
}

.product-img img {
    transition: opacity 0.5s ease;
}

.product-img .secondary-image {
    position: absolute;
    top: 0;
    left: 0;
    opacity: 0;
}

.product-card:hover .product-img .secondary-image {
    opacity: 1;
}

.product-card:hover .product-img img:not(.secondary-image) {
    opacity: 0;
}

/* Stock information styling */
.product-stock-info {
    position: absolute;
    bottom: 60px;
    left: 0;
    right: 0;
    background-color: rgba(255, 255, 255, 0.9);
    padding: 5px 10px;
    font-size: 0.8rem;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.3s;
}

.product-card:hover .product-stock-info {
    opacity: 1;
    transform: translateY(0);
}

.stock-bar {
    height: 4px;
    background-color: #f1f1f1;
    border-radius: 2px;
    margin-bottom: 5px;
    overflow: hidden;
}

.stock-progress {
    height: 100%;
    background: linear-gradient(to right, #ff7676, #f44336);
    border-radius: 2px;
}

.stock-text {
    color: #666;
    text-align: center;
}

.stock-text strong {
    color: #333;
}

/* Countdown styling */
.countdown {
    display: flex;
    gap: 5px;
    margin-top: 15px;
    margin-bottom: 15px;
}

.countdown-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    background: linear-gradient(to bottom right, #6a11cb, #2575fc);
    color: white;
    padding: 5px 8px;
    border-radius: 5px;
    min-width: 50px;
}

.countdown-item span {
    font-size: 1.2rem;
    font-weight: bold;
}

.countdown-label {
    font-size: 0.7rem;
    opacity: 0.9;
}

.expired {
    color: #dc3545;
    font-weight: bold;
}

/* Product timer */
.product-timer {
    position: absolute;
    bottom: 10px;
    left: 10px;
    background-color: rgba(255, 165, 0, 0.1);
    color: #ff8c00;
    padding: 5px 10px;
    border-radius: 15px;
    font-size: 0.75rem;
    display: flex;
    align-items: center;
    gap: 5px;
}

/* Product features list */
.product-features {
    list-style: none;
    padding-left: 0;
    margin-top: 10px;
}

.product-features li {
    margin-bottom: 5px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.product-features li i {
    color: #28a745;
    margin-top: 3px;
}
</style>

<?php
require_once 'includes/footer.php';
?> 