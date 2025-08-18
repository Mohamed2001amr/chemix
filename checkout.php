<?php
require_once 'includes/header.php';

// Check if cart is empty
if (empty($_SESSION['cart'])) {
    $_SESSION['error_message'] = "Your cart is empty. Please add products before checkout.";
    redirect('cart.php');
    exit();
}

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login or register to proceed with checkout.";
    redirect('login.php?redirect=checkout.php');
    exit();
}

// Get cart summary
$cart_summary = get_cart_summary();

// Process checkout form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $address = isset($_POST['address']) ? sanitize_input($_POST['address']) : '';
    $city = isset($_POST['city']) ? sanitize_input($_POST['city']) : '';
    $state = isset($_POST['state']) ? sanitize_input($_POST['state']) : '';
    $zipcode = isset($_POST['zipcode']) ? sanitize_input($_POST['zipcode']) : '';
    $country = isset($_POST['country']) ? sanitize_input($_POST['country']) : '';
    
    // Validate form data
    $errors = [];
    
    if (empty($address)) {
        $errors[] = "Address is required.";
    }
    
    if (empty($city)) {
        $errors[] = "City is required.";
    }
    
    if (empty($state)) {
        $errors[] = "State/Province is required.";
    }
    
    if (empty($zipcode)) {
        $errors[] = "Postal/Zip Code is required.";
    }
    
    if (empty($country)) {
        $errors[] = "Country is required.";
    }
    
    // If no errors, process the order
    if (empty($errors)) {
        // Format shipping address
        $shipping_address = "$address, $city, $state $zipcode, $country";
        
        // Create order in database
        $user_id = $_SESSION['user_id'];
        $total_price = $cart_summary['total_price'];
        
        global $conn;
        
        // Insert order
        $query = "INSERT INTO orders (user_id, total_price, shipping_address) VALUES ($user_id, $total_price, '$shipping_address')";
        $result = mysqli_query($conn, $query);
        
        if ($result) {
            $order_id = mysqli_insert_id($conn);
            
            // Insert order items
            foreach ($_SESSION['cart'] as $item) {
                $product_id = $item['id'];
                $quantity = $item['quantity'];
                $price = $item['price'];
                
                $query = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES ($order_id, $product_id, $quantity, $price)";
                mysqli_query($conn, $query);
                
                // Update product stock
                $query = "UPDATE products SET stock_quantity = stock_quantity - $quantity WHERE id = $product_id";
                mysqli_query($conn, $query);
            }
            
            // Clear cart
            $_SESSION['cart'] = [];
            
            // Set success message
            $_SESSION['success_message'] = "Order placed successfully! Your order ID is #$order_id.";
            
            // Redirect to order confirmation page
            redirect('order_confirmation.php?id=' . $order_id);
            exit();
        } else {
            $errors[] = "Error processing your order. Please try again.";
        }
    }
}
?>

<div class="container">
    <div class="section-title">
        <h2>Checkout</h2>
    </div>
    
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
            <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-8">
            <div class="checkout-form">
                <form action="checkout.php" method="POST">
                    <h3>Shipping Information</h3>
                    
                    <div class="form-group">
                        <label for="address">Address *</label>
                        <input type="text" id="address" name="address" class="form-control" required>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="city">City *</label>
                                <input type="text" id="city" name="city" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="state">State/Province *</label>
                                <input type="text" id="state" name="state" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="zipcode">Postal/Zip Code *</label>
                                <input type="text" id="zipcode" name="zipcode" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="country">Country *</label>
                                <input type="text" id="country" name="country" class="form-control" required>
                            </div>
                        </div>
                    </div>
                    
                    <h3>Payment Information</h3>
                    <div class="payment-notice">
                        <p><strong>Note:</strong> This is a demo store. No actual payment will be processed.</p>
                    </div>
                    
                    <div class="form-group">
                        <label for="payment-method">Payment Method</label>
                        <select id="payment-method" class="form-control">
                            <option value="credit-card">Credit Card</option>
                            <option value="bank-transfer">Bank Transfer</option>
                            <option value="paypal">PayPal</option>
                        </select>
                    </div>
                    
                    <div class="form-actions">
                        <a href="cart.php" class="btn">Back to Cart</a>
                        <button type="submit" class="btn btn-primary">Place Order</button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="cart-summary">
                <h3>Order Summary</h3>
                
                <div class="order-items">
                    <?php foreach ($_SESSION['cart'] as $item): ?>
                    <div class="order-item">
                        <div class="order-item-name">
                            <span><?php echo htmlspecialchars($item['name']); ?></span>
                            <span>x<?php echo $item['quantity']; ?></span>
                        </div>
                        <div class="order-item-price">
                            $<?php echo number_format($item['price'] * $item['quantity'], 2); ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary-item">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($cart_summary['total_price'], 2); ?></span>
                </div>
                
                <div class="summary-item">
                    <span>Shipping</span>
                    <span>$0.00</span>
                </div>
                
                <div class="summary-item">
                    <span>Tax</span>
                    <span>$0.00</span>
                </div>
                
                <div class="summary-item summary-total">
                    <span>Total</span>
                    <span>$<?php echo number_format($cart_summary['total_price'], 2); ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 