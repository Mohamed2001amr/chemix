<?php
require_once 'includes/header.php';

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Get cart summary
$cart_summary = get_cart_summary();
?>

<!-- CSS Styles for Cart Page -->
<style>
/* Premium Cart Page Styling */
.cart-page-container {
    padding: 60px 0;
    min-height: 60vh;
    background-color: var(--light-bg);
    position: relative;
}

.cart-page-header {
    text-align: center;
    margin-bottom: 40px;
    position: relative;
}

.cart-page-title {
    font-size: 2.5rem;
    font-weight: 700;
    position: relative;
    display: inline-block;
    color: var(--text-color);
    margin-bottom: 15px;
}

.cart-page-title:after {
    content: '';
    position: absolute;
    width: 80px;
    height: 3px;
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
    bottom: -10px;
    left: 50%;
    transform: translateX(-50%);
}

.cart-steps {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 40px;
}

.cart-step {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 120px;
    position: relative;
}

.cart-step-icon {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background-color: #e9ecef;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #adb5bd;
    margin-bottom: 10px;
    font-size: 1rem;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.cart-step.active .cart-step-icon {
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: white;
    box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
}

.cart-step-text {
    font-size: 0.85rem;
    font-weight: 600;
    color: #adb5bd;
    text-align: center;
    transition: all 0.3s ease;
}

.cart-step.active .cart-step-text {
    color: var(--primary-color);
}

.cart-step-connector {
    width: 100px;
    height: 2px;
    background-color: #e9ecef;
    position: relative;
}

.cart-step.active + .cart-step-connector {
    background: linear-gradient(to right, var(--secondary-color), var(--primary-color));
}

.empty-cart-container {
    text-align: center;
    padding: 60px 30px;
    background-color: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    max-width: 600px;
    margin: 0 auto;
}

.empty-cart-icon {
    font-size: 5rem;
    color: #e9ecef;
    margin-bottom: 20px;
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); opacity: 0.8; }
    50% { transform: scale(1.1); opacity: 1; }
    100% { transform: scale(1); opacity: 0.8; }
}

.empty-cart-title {
    font-size: 1.8rem;
    color: var(--text-color);
    margin-bottom: 10px;
}

.empty-cart-message {
    color: var(--text-light);
    margin-bottom: 30px;
    font-size: 1.1rem;
}

.continue-shopping-btn {
    display: inline-block;
    padding: 12px 30px;
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: white;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
    text-decoration: none;
    box-shadow: 0 5px 15px rgba(106, 17, 203, 0.3);
}

.continue-shopping-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
    color: white;
}

.continue-shopping-btn i {
    margin-right: 10px;
}

.cart-content {
    background-color: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    margin-bottom: 30px;
    overflow: hidden;
}

.cart-items-header {
    background-color: #f8f9fa;
    padding: 20px 25px;
    border-bottom: 1px solid var(--border-color);
}

.cart-items-header h3 {
    margin: 0;
    font-size: 1.2rem;
    color: var(--text-color);
    font-weight: 600;
}

.cart-items-body {
    padding: 0;
}

.cart-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.cart-table th {
    font-size: 0.9rem;
    font-weight: 600;
    color: var(--text-light);
    padding: 15px 20px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
    background-color: white;
}

.cart-table td {
    padding: 20px;
    vertical-align: middle;
    border-bottom: 1px solid var(--border-color);
}

.cart-table tr:last-child td {
    border-bottom: none;
}

.cart-product {
    display: flex;
    align-items: center;
}

.cart-product-img {
    width: 80px;
    height: 80px;
    border-radius: 10px;
    overflow: hidden;
    margin-right: 15px;
    background-color: #f8f9fa;
    border: 1px solid var(--border-color);
}

.cart-product-img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.cart-product-info h4 {
    margin: 0 0 5px;
    font-size: 1rem;
    font-weight: 600;
}

.cart-product-info h4 a {
    color: var(--text-color);
    text-decoration: none;
    transition: color 0.3s ease;
}

.cart-product-info h4 a:hover {
    color: var(--primary-color);
}

.cart-product-category {
    font-size: 0.8rem;
    color: var(--text-light);
    margin: 0;
}

.quantity-selector {
    display: flex;
    align-items: center;
}

.quantity-selector input {
    width: 40px;
    height: 40px;
    text-align: center;
    border: 1px solid var(--border-color);
    border-radius: 5px;
    margin-right: 10px;
    font-weight: 600;
}

.quantity-buttons {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.quantity-buttons button {
    width: 20px;
    height: 20px;
    background-color: #f8f9fa;
    border: 1px solid var(--border-color);
    border-radius: 3px;
    display: flex;
    justify-content: center;
    align-items: center;
    cursor: pointer;
    font-size: 0.7rem;
    color: var(--text-color);
    transition: all 0.2s ease;
}

.quantity-buttons button:hover {
    background-color: var(--primary-color);
    color: white;
    border-color: var(--primary-color);
}

.cart-item-price {
    font-weight: 600;
    color: var(--text-color);
}

.cart-item-subtotal {
    font-weight: 700;
    color: var(--primary-color);
}

.remove-item-btn {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background-color: #fff0f0;
    border: none;
    display: flex;
    justify-content: center;
    align-items: center;
    color: var(--danger-color);
    cursor: pointer;
    transition: all 0.2s ease;
}

.remove-item-btn:hover {
    background-color: var(--danger-color);
    color: white;
    transform: rotate(90deg);
}

.cart-actions {
    display: flex;
    justify-content: space-between;
    padding: 20px;
    border-top: 1px solid var(--border-color);
}

.cart-actions .btn {
    padding: 10px 20px;
    border-radius: 5px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.continue-shopping {
    color: var(--text-color);
    background-color: #f8f9fa;
    border: 1px solid var(--border-color);
}

.continue-shopping:hover {
    background-color: #e9ecef;
}

.clear-cart-btn {
    color: var(--danger-color);
    background-color: #fff0f0;
    border: 1px solid #ffcdd2;
}

.clear-cart-btn:hover {
    background-color: var(--danger-color);
    color: white;
    border-color: var(--danger-color);
}

.cart-summary-container {
    background-color: white;
    border-radius: var(--border-radius);
    box-shadow: var(--box-shadow);
    overflow: hidden;
}

.cart-summary-header {
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: white;
    padding: 20px 25px;
}

.cart-summary-header h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 600;
}

.cart-summary-body {
    padding: 25px;
}

.summary-item {
    display: flex;
    justify-content: space-between;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid var(--border-color);
}

.summary-item:last-of-type {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.summary-item-label {
    color: var(--text-light);
    font-weight: 500;
}

.summary-item-value {
    font-weight: 600;
    color: var(--text-color);
}

.summary-total {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 2px solid var(--border-color);
}

.summary-total .summary-item-label,
.summary-total .summary-item-value {
    font-size: 1.1rem;
    font-weight: 700;
    color: var(--text-color);
}

.summary-total .summary-item-value {
    color: var(--primary-color);
}

.checkout-btn {
    display: block;
    width: 100%;
    padding: 15px;
    background: linear-gradient(45deg, var(--secondary-color), var(--primary-color));
    color: white;
    text-align: center;
    font-weight: 600;
    border-radius: 5px;
    margin-top: 20px;
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
    text-decoration: none;
}

.checkout-btn:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(106, 17, 203, 0.4);
    color: white;
}

.secure-checkout-label {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 15px;
    color: var(--text-light);
    font-size: 0.85rem;
}

.secure-checkout-label i {
    margin-right: 5px;
    color: #28a745;
}

.payment-methods {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-top: 20px;
    gap: 10px;
}

.payment-methods img {
    height: 30px;
    opacity: 0.7;
    transition: opacity 0.3s ease;
}

.payment-methods img:hover {
    opacity: 1;
}

.promo-code-section {
    margin-top: 20px;
    padding-top: 20px;
    border-top: 1px solid var(--border-color);
}

.promo-code-title {
    font-size: 0.9rem;
    color: var(--text-color);
    margin-bottom: 10px;
    font-weight: 600;
}

.promo-code-form {
    display: flex;
}

.promo-code-input {
    flex: 1;
    height: 40px;
    border: 1px solid var(--border-color);
    border-radius: 5px 0 0 5px;
    padding: 0 15px;
    font-size: 0.9rem;
}

.promo-code-btn {
    height: 40px;
    padding: 0 15px;
    background-color: var(--primary-color);
    color: white;
    border: none;
    border-radius: 0 5px 5px 0;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
}

.promo-code-btn:hover {
    background-color: var(--primary-dark);
}

/* Responsive Styling */
@media (max-width: 991px) {
    .cart-steps {
        display: none;
    }
}

@media (max-width: 767px) {
    .cart-table thead {
        display: none;
    }
    
    .cart-table tr {
        display: flex;
        flex-wrap: wrap;
        position: relative;
        padding-right: 30px;
    }
    
    .cart-table td {
        padding: 10px 15px;
        border-bottom: none;
    }
    
    .cart-table td:nth-child(1) {
        flex: 0 0 100%;
    }
    
    .cart-table td:nth-child(2),
    .cart-table td:nth-child(3),
    .cart-table td:nth-child(4) {
        flex: 1;
        text-align: center;
    }
    
    .cart-table td:nth-child(2)::before,
    .cart-table td:nth-child(3)::before,
    .cart-table td:nth-child(4)::before {
        content: attr(data-label);
        display: block;
        font-weight: 600;
        font-size: 0.8rem;
        color: var(--text-light);
        margin-bottom: 5px;
    }
    
    .cart-table td:nth-child(5) {
        position: absolute;
        top: 10px;
        right: 5px;
        padding: 0;
    }
    
    .cart-product {
        flex-direction: column;
        align-items: flex-start;
        text-align: center;
    }
    
    .cart-product-img {
        margin: 0 auto 10px;
    }
    
    .quantity-selector {
        justify-content: center;
    }
    
    .cart-actions {
        flex-direction: column;
        gap: 10px;
    }
    
    .cart-actions .btn {
        width: 100%;
    }
}
</style>

<div class="cart-page-container">
    <div class="container">
        <div class="cart-page-header">
            <h2 class="cart-page-title">Shopping Cart</h2>
            
            <div class="cart-steps">
                <div class="cart-step active">
                    <div class="cart-step-icon">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="cart-step-text">Cart</div>
                </div>
                <div class="cart-step-connector"></div>
                <div class="cart-step">
                    <div class="cart-step-icon">
                        <i class="fas fa-address-card"></i>
                    </div>
                    <div class="cart-step-text">Information</div>
                </div>
                <div class="cart-step-connector"></div>
                <div class="cart-step">
                    <div class="cart-step-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="cart-step-text">Shipping</div>
                </div>
                <div class="cart-step-connector"></div>
                <div class="cart-step">
                    <div class="cart-step-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <div class="cart-step-text">Payment</div>
                </div>
            </div>
        </div>
        
        <?php if (empty($_SESSION['cart'])): ?>
        <div class="empty-cart-container">
            <div class="empty-cart-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <h3 class="empty-cart-title">Your cart is empty</h3>
            <p class="empty-cart-message">You have no items in your shopping cart.<br>Let's go buy something!</p>
            <a href="products.php" class="continue-shopping-btn">
                <i class="fas fa-arrow-left"></i> Continue Shopping
            </a>
        </div>
        <?php else: ?>
        <div class="row">
            <div class="col-lg-8">
                <div class="cart-content">
                    <div class="cart-items-header">
                        <h3>Your Items (<?php echo count($_SESSION['cart']); ?>)</h3>
                    </div>
                    <div class="cart-items-body">
                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($_SESSION['cart'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="cart-product">
                                            <div class="cart-product-img">
                                                <img src="uploads/products/<?php echo $item['image']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                            </div>
                                            <div class="cart-product-info">
                                                <h4><a href="product.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h4>
                                                <p class="cart-product-category"><?php echo isset($item['category']) ? htmlspecialchars($item['category']) : 'Chemical'; ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Price" class="cart-item-price">$<?php echo number_format($item['price'], 2); ?></td>
                                    <td data-label="Quantity">
                                        <div class="quantity-selector">
                                            <input type="number" value="<?php echo $item['quantity']; ?>" min="1" 
                                                   onchange="updateCartQuantity(<?php echo $item['id']; ?>, this.value)">
                                            <div class="quantity-buttons">
                                                <button type="button" class="btn-minus" onclick="if(this.parentNode.previousElementSibling.value > 1) { this.parentNode.previousElementSibling.value--; updateCartQuantity(<?php echo $item['id']; ?>, this.parentNode.previousElementSibling.value); }">
                                                    <i class="fas fa-minus"></i>
                                                </button>
                                                <button type="button" class="btn-plus" onclick="this.parentNode.previousElementSibling.value++; updateCartQuantity(<?php echo $item['id']; ?>, this.parentNode.previousElementSibling.value);">
                                                    <i class="fas fa-plus"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Subtotal" class="cart-item-subtotal" id="subtotal-<?php echo $item['id']; ?>">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                                    <td>
                                        <button type="button" class="remove-item-btn" onclick="removeFromCart(<?php echo $item['id']; ?>)">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <div class="cart-actions">
                            <a href="products.php" class="btn continue-shopping">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button type="button" class="btn clear-cart-btn" onclick="if(confirm('Are you sure you want to clear your cart?')) { window.location.href = 'clear_cart.php'; }">
                                <i class="fas fa-trash"></i> Clear Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="cart-summary-container">
                    <div class="cart-summary-header">
                        <h3>Order Summary</h3>
                    </div>
                    <div class="cart-summary-body">
                        <div class="summary-item">
                            <span class="summary-item-label">Subtotal</span>
                            <span class="summary-item-value">$<?php echo number_format($cart_summary['total_price'], 2); ?></span>
                        </div>
                        
                        <div class="summary-item">
                            <span class="summary-item-label">Shipping</span>
                            <span class="summary-item-value">Calculated at checkout</span>
                        </div>
                        
                        <div class="summary-item">
                            <span class="summary-item-label">Tax</span>
                            <span class="summary-item-value">Calculated at checkout</span>
                        </div>
                        
                        <div class="summary-item summary-total">
                            <span class="summary-item-label">Total</span>
                            <span class="summary-item-value" id="cart-total">$<?php echo number_format($cart_summary['total_price'], 2); ?></span>
                        </div>
                        
                        <a href="checkout.php" class="checkout-btn">
                            Proceed to Checkout <i class="fas fa-arrow-right"></i>
                        </a>
                        
                        <div class="secure-checkout-label">
                            <i class="fas fa-lock"></i> Secure Checkout
                        </div>
                        
                        <div class="payment-methods">
                            <img src="img/payment/visa.png" alt="Visa">
                            <img src="img/payment/mastercard.png" alt="Mastercard">
                            <img src="img/payment/amex.png" alt="American Express">
                            <img src="img/payment/paypal.png" alt="PayPal">
                        </div>
                        
                        <div class="promo-code-section">
                            <div class="promo-code-title">Have a promo code?</div>
                            <div class="promo-code-form">
                                <input type="text" class="promo-code-input" placeholder="Enter promo code">
                                <button class="promo-code-btn">Apply</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- JavaScript for Cart Functionality -->
<script>
function updateCartQuantity(productId, quantity) {
    // Convert quantity to integer
    quantity = parseInt(quantity);
    
    // Validate quantity
    if (quantity <= 0) {
        quantity = 1;
        document.querySelector('input[onchange*="updateCartQuantity(' + productId + '"]').value = 1;
    }
    
    // Use AJAX to update the cart
    fetch('update_cart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'product_id=' + productId + '&quantity=' + quantity
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update subtotal for this product
            document.getElementById('subtotal-' + productId).textContent = '$' + data.item_subtotal.toFixed(2);
            
            // Update cart total
            document.getElementById('cart-total').textContent = '$' + data.cart_total.toFixed(2);
            
            // Show a subtle animation for the updated item
            const updatedRow = document.getElementById('subtotal-' + productId).parentNode;
            updatedRow.style.transition = 'background-color 0.5s';
            updatedRow.style.backgroundColor = 'rgba(106, 17, 203, 0.05)';
            setTimeout(() => {
                updatedRow.style.backgroundColor = '';
            }, 1000);
        } else {
            alert('Failed to update cart.');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating the cart.');
    });
}

function removeFromCart(productId) {
    // Get the row element to animate it
    const row = document.getElementById('subtotal-' + productId).parentNode;
    
    // Animate the row before removing
    row.style.transition = 'all 0.5s';
    row.style.transform = 'translateX(50px)';
    row.style.opacity = '0';
    
    // Use AJAX to remove the item from cart
    setTimeout(() => {
        fetch('remove_from_cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: 'product_id=' + productId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Redirect to reload the page if cart is empty
                if (data.cart_empty) {
                    window.location.reload();
                } else {
                    // Remove the row from the DOM
                    row.remove();
                    
                    // Update cart total
                    document.getElementById('cart-total').textContent = '$' + data.cart_total.toFixed(2);
                    
                    // Update cart item count in header if it exists
                    const cartCountElement = document.querySelector('.cart-count');
                    if (cartCountElement) {
                        cartCountElement.textContent = data.cart_count;
                    }
                }
            } else {
                alert('Failed to remove item from cart.');
                // Reset the animation if failed
                row.style.transform = '';
                row.style.opacity = '';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while removing the item from cart.');
            // Reset the animation if failed
            row.style.transform = '';
            row.style.opacity = '';
        });
    }, 300);
}
</script>

<?php
require_once 'includes/footer.php';
?> 