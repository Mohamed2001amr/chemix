<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login to view your order.";
    redirect('login.php');
    exit();
}

// Get order ID from URL
$order_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Get order details
global $conn;
$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$result = mysqli_query($conn, $query);

// If order not found or doesn't belong to current user
if (mysqli_num_rows($result) == 0) {
    $_SESSION['error_message'] = "Order not found.";
    redirect('orders.php');
    exit();
}

// Get order details
$order = mysqli_fetch_assoc($result);

// Get order items
$query = "SELECT oi.*, p.name, p.image_url FROM order_items oi 
          JOIN products p ON oi.product_id = p.id 
          WHERE oi.order_id = $order_id";
$result = mysqli_query($conn, $query);

$order_items = [];
$total_items = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $order_items[] = $row;
    $total_items += $row['quantity'];
}
?>

<div class="container">
    <div class="order-confirmation">
        <div class="confirmation-header">
            <i class="fas fa-check-circle fa-4x"></i>
            <h2>Thank You for Your Order!</h2>
            <p>Your order has been placed successfully. We are processing it now.</p>
        </div>
        
        <div class="order-details">
            <h3>Order Details</h3>
            <div class="order-info">
                <div class="order-info-item">
                    <span>Order ID:</span>
                    <span>#<?php echo $order_id; ?></span>
                </div>
                <div class="order-info-item">
                    <span>Order Date:</span>
                    <span><?php echo date('F j, Y', strtotime($order['order_date'])); ?></span>
                </div>
                <div class="order-info-item">
                    <span>Order Status:</span>
                    <span class="order-status <?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span>
                </div>
                <div class="order-info-item">
                    <span>Total Items:</span>
                    <span><?php echo $total_items; ?></span>
                </div>
                <div class="order-info-item">
                    <span>Total Amount:</span>
                    <span>$<?php echo number_format($order['total_price'], 2); ?></span>
                </div>
                <div class="order-info-item">
                    <span>Shipping Address:</span>
                    <span><?php echo nl2br(htmlspecialchars($order['shipping_address'])); ?></span>
                </div>
            </div>
        </div>
        
        <div class="order-items-list">
            <h3>Items Ordered</h3>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item): ?>
                    <tr>
                        <td>
                            <div class="cart-product">
                                <div class="cart-product-img">
                                    <img src="uploads/products/<?php echo $item['image_url']; ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                </div>
                                <div class="cart-product-info">
                                    <h4><a href="product.php?id=<?php echo $item['product_id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h4>
                                </div>
                            </div>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td><?php echo $item['quantity']; ?></td>
                        <td>$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total:</strong></td>
                        <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
        <div class="confirmation-actions">
            <a href="index.php" class="btn btn-primary">Continue Shopping</a>
            <a href="orders.php" class="btn">View All Orders</a>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 