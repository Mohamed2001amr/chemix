<?php
require_once 'includes/header.php';

// Get product ID from URL
$product_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get product details
$product = get_product_by_id($product_id);

// If product not found, redirect to products page
if (!$product) {
    $_SESSION['error_message'] = "Product not found!";
    redirect('products.php');
    exit();
}

// Check if product is in cart
$in_cart = product_in_cart($product_id);

// Get product image path with fallbacks
$image_path = get_product_image_path($product['image_url']);

// If no image is set, use a default one
if (empty($product['image_url'])) {
    $product['image_url'] = 'default-product.jpg';
}
?>

<div class="container">
    <div class="product-breadcrumb">
        <a href="index.php">Home</a> &gt; 
        <a href="products.php">Products</a> &gt; 
        <a href="products.php?category=<?php echo urlencode($product['category']); ?>"><?php echo htmlspecialchars($product['category']); ?></a> &gt; 
        <span><?php echo htmlspecialchars($product['name']); ?></span>
    </div>
    
    <div class="product-detail">
        <div class="product-images">
            <div class="main-image">
                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-detail-image">
            </div>
            
            <?php if (!empty($product['model3D_url'])): ?>
            <div class="model-viewer-container">
                <div id="model-viewer" data-model="uploads/models/<?php echo $product['model3D_url']; ?>">
                    <!-- Fallback content for no JavaScript -->
                    <noscript>
                        <div class="fallback-content">
                            <div class="fallback-images">
                                <img src="<?php echo $image_path; ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="active-fallback-img">
                            </div>
                            <p class="fallback-message">Enable JavaScript to view 3D model</p>
                        </div>
                    </noscript>
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="product-information">
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
            <div class="product-description">
                <?php echo nl2br(htmlspecialchars($product['description'])); ?>
            </div>
            
            <div class="product-meta">
                <p><i class="fas fa-tag"></i> Category: <?php echo htmlspecialchars($product['category']); ?></p>
                <p><i class="fas fa-box"></i> Stock: <?php echo $product['stock_quantity'] > 0 ? 'In Stock (' . $product['stock_quantity'] . ' available)' : 'Out of Stock'; ?></p>
                <?php if (!empty($product['chemical_formula'])): ?>
                <p><i class="fas fa-flask"></i> Formula: <span class="chemical-formula"><?php echo htmlspecialchars($product['chemical_formula']); ?></span></p>
                <?php endif; ?>
                <?php if (!empty($product['molecular_weight'])): ?>
                <p><i class="fas fa-weight"></i> Molecular Weight: <?php echo htmlspecialchars($product['molecular_weight']); ?> g/mol</p>
                <?php endif; ?>
                <?php if (!empty($product['cas_number'])): ?>
                <p><i class="fas fa-id-card"></i> CAS Number: <?php echo htmlspecialchars($product['cas_number']); ?></p>
                <?php endif; ?>
            </div>
            
            <?php if ($product['stock_quantity'] > 0): ?>
            <form id="add-to-cart-form">
                <div class="quantity-selector">
                    <label for="quantity">Quantity:</label>
                    <input type="number" id="quantity" name="quantity" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>">
                    <div class="quantity-buttons">
                        <button type="button" class="btn-minus"><i class="fas fa-minus"></i></button>
                        <button type="button" class="btn-plus"><i class="fas fa-plus"></i></button>
                    </div>
                </div>
                
                <div class="product-actions-detail">
                    <button type="button" class="btn btn-lg btn-primary" onclick="addToCart(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>', <?php echo $product['price']; ?>, document.getElementById('quantity').value)">
                        <?php echo $in_cart ? 'Add More to Cart' : 'Add to Cart'; ?>
                    </button>
                    <?php if ($in_cart): ?>
                    <a href="cart.php" class="btn btn-lg btn-secondary">View Cart</a>
                    <?php endif; ?>
                </div>
            </form>
            <?php else: ?>
            <div class="out-of-stock-notice">
                <p>This product is currently out of stock. Please check back later.</p>
            </div>
            <?php endif; ?>
            
            <div class="product-additional-info">
                <h3>Safety Information</h3>
                <p>Please review the safety data sheet before handling this chemical product. Always use appropriate personal protective equipment.</p>
                
                <h3>Shipping Information</h3>
                <p>Most orders are processed and shipped within 1-2 business days. For hazardous materials, special shipping regulations may apply.</p>
            </div>
        </div>
    </div>
    
    <?php if (!empty($product['model3D_url'])): ?>
    <div class="model-instructions">
        <h3>3D Model Viewer Instructions</h3>
        <p>You can interact with the 3D model above:</p>
        <ul>
            <li>Click and drag to rotate the model</li>
            <li>Scroll to zoom in and out</li>
            <li>Right-click and drag to pan the view</li>
            <li>Use the controls below the model to reset the view, enable auto-rotation, or toggle wireframe mode</li>
        </ul>
    </div>
    <?php endif; ?>
    
    <div class="section-title">
        <h2>Related Products</h2>
    </div>
    
    <div class="products-grid">
        <?php
        // Get products from the same category
        $related_products = get_products_by_category($product['category']);
        
        // Remove current product and limit to 4 products
        $count = 0;
        foreach($related_products as $related_product) {
            if ($related_product['id'] != $product_id && $count < 4) {
                // Get product image path with fallbacks
                $related_image_path = get_product_image_path($related_product['image_url']);
        ?>
        <div class="product-card">
            <div class="product-img">
                <img src="<?php echo $related_image_path; ?>" alt="<?php echo htmlspecialchars($related_product['name']); ?>" class="product-image">
            </div>
            <div class="product-info">
                <h3><a href="product.php?id=<?php echo $related_product['id']; ?>"><?php echo htmlspecialchars($related_product['name']); ?></a></h3>
                <div class="product-price">$<?php echo number_format($related_product['price'], 2); ?></div>
                <div class="product-category"><?php echo htmlspecialchars($related_product['category']); ?></div>
                <div class="product-actions">
                    <a href="product.php?id=<?php echo $related_product['id']; ?>" class="btn btn-sm">View Details</a>
                    <?php if ($related_product['stock_quantity'] > 0): ?>
                    <button class="btn btn-sm btn-secondary" onclick="addToCart(<?php echo $related_product['id']; ?>, '<?php echo addslashes($related_product['name']); ?>', <?php echo $related_product['price']; ?>, 1)">
                        <i class="fas fa-cart-plus"></i>
                    </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
                $count++;
            }
        }
        
        if ($count == 0) {
            echo '<div class="no-products"><p>No related products found.</p></div>';
        }
        ?>
    </div>
</div>

<!-- Include the model viewer script -->
<script src="js/model-viewer.js"></script>

<!-- Quantity buttons functionality -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const quantityInput = document.getElementById('quantity');
    if (!quantityInput) return;
    
    const minusBtn = document.querySelector('.btn-minus');
    const plusBtn = document.querySelector('.btn-plus');
    
    minusBtn.addEventListener('click', function() {
        let currentValue = parseInt(quantityInput.value);
        if (currentValue > 1) {
            quantityInput.value = currentValue - 1;
        }
    });
    
    plusBtn.addEventListener('click', function() {
        let currentValue = parseInt(quantityInput.value);
        let max = parseInt(quantityInput.getAttribute('max'));
        if (currentValue < max) {
            quantityInput.value = currentValue + 1;
        }
    });
});
</script>

<?php
require_once 'includes/footer.php';
?> 