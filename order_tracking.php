<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Include header
include 'includes/header.php';

$tracking_id = '';
$order = null;
$order_logs = [];
$error = '';

// Check if tracking ID is provided in the form
if (isset($_POST['tracking_id']) && !empty($_POST['tracking_id'])) {
    $tracking_id = clean_input($_POST['tracking_id']);
    
    // Get order by tracking ID
    global $conn;
    $query = "SELECT o.*, u.first_name, u.last_name, u.email, u.phone 
              FROM orders o 
              JOIN users u ON o.user_id = u.id 
              WHERE o.tracking_id = '$tracking_id'";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $order = mysqli_fetch_assoc($result);
        
        // Get order logs
        $query = "SELECT * FROM order_logs WHERE order_id = {$order['id']} ORDER BY created_at ASC";
        $logs_result = mysqli_query($conn, $query);
        
        while ($log = mysqli_fetch_assoc($logs_result)) {
            $order_logs[] = $log;
        }
    } else {
        $error = "No order found with the provided tracking ID.";
    }
}
?>

<!-- Custom CSS for Order Tracking Page -->
<style>
    .tracking-container {
        max-width: 800px;
        margin: 40px auto;
        padding: 20px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    }
    
    .tracking-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .tracking-form {
        max-width: 500px;
        margin: 0 auto 30px;
        padding: 20px;
        background-color: #f8f9fa;
        border-radius: 8px;
    }
    
    .tracking-result {
        margin-top: 30px;
    }
    
    .order-info {
        display: flex;
        justify-content: space-between;
        flex-wrap: wrap;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    
    .order-info-block {
        flex: 1;
        min-width: 200px;
        margin-bottom: 15px;
    }
    
    .order-info-block h4 {
        font-size: 0.9rem;
        text-transform: uppercase;
        color: #6c757d;
        margin-bottom: 8px;
    }
    
    .order-status {
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        display: inline-block;
    }
    
    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .status-processing {
        background-color: #cce5ff;
        color: #004085;
    }
    
    .status-shipped {
        background-color: #d4edda;
        color: #155724;
    }
    
    .status-delivered {
        background-color: #d1e7dd;
        color: #0f5132;
    }
    
    .status-cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .tracking-timeline {
        position: relative;
        margin: 30px 0;
        padding-left: 30px;
    }
    
    .tracking-timeline::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 10px;
        width: 2px;
        background-color: #dee2e6;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 30px;
    }
    
    .timeline-point {
        position: absolute;
        top: 0;
        left: -30px;
        width: 20px;
        height: 20px;
        background-color: #fff;
        border: 2px solid #6c757d;
        border-radius: 50%;
        z-index: 1;
    }
    
    .timeline-point.active {
        background-color: #28a745;
        border-color: #28a745;
    }
    
    .timeline-content {
        position: relative;
        padding-left: 15px;
    }
    
    .timeline-date {
        font-size: 0.8rem;
        color: #6c757d;
        margin-bottom: 5px;
    }
    
    .timeline-title {
        margin-bottom: 5px;
        font-weight: 600;
    }
    
    .timeline-text {
        color: #6c757d;
        font-size: 0.9rem;
    }
    
    @media (max-width: 768px) {
        .order-info {
            flex-direction: column;
        }
        
        .order-info-block {
            margin-bottom: 20px;
        }
    }
</style>

<div class="container tracking-container">
    <div class="tracking-header">
        <h2>Track Your Order</h2>
        <p>Enter your order tracking ID to check the current status of your order</p>
    </div>
    
    <div class="tracking-form">
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <div class="form-group">
                <label for="tracking_id">Order Tracking ID:</label>
                <input type="text" class="form-control" id="tracking_id" name="tracking_id" 
                       value="<?php echo htmlspecialchars($tracking_id); ?>" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Track My Order</button>
        </form>
    </div>
    
    <?php if ($error): ?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error; ?>
        </div>
    <?php endif; ?>
    
    <?php if ($order): ?>
        <div class="tracking-result">
            <div class="order-info">
                <div class="order-info-block">
                    <h4>Order Details</h4>
                    <p><strong>Order #:</strong> <?php echo $order['id']; ?></p>
                    <p><strong>Date Placed:</strong> <?php echo date('M d, Y', strtotime($order['created_at'])); ?></p>
                    <p><strong>Total:</strong> $<?php echo number_format($order['total_amount'], 2); ?></p>
                    <p>
                        <strong>Status:</strong> 
                        <span class="order-status status-<?php echo strtolower($order['order_status']); ?>">
                            <?php echo ucfirst($order['order_status']); ?>
                        </span>
                    </p>
                </div>
                
                <div class="order-info-block">
                    <h4>Customer Information</h4>
                    <p><strong>Name:</strong> <?php echo $order['first_name'] . ' ' . $order['last_name']; ?></p>
                    <p><strong>Email:</strong> <?php echo $order['email']; ?></p>
                    <p><strong>Phone:</strong> <?php echo $order['phone']; ?></p>
                </div>
                
                <div class="order-info-block">
                    <h4>Shipping Information</h4>
                    <p><strong>Address:</strong> <?php echo $order['shipping_address']; ?></p>
                    <p><strong>City:</strong> <?php echo $order['shipping_city']; ?></p>
                    <p><strong>State:</strong> <?php echo $order['shipping_state']; ?></p>
                    <p><strong>Zip:</strong> <?php echo $order['shipping_zip']; ?></p>
                </div>
            </div>
            
            <h3>Tracking History</h3>
            
            <div class="tracking-timeline">
                <?php if (count($order_logs) > 0): ?>
                    <?php foreach ($order_logs as $log): ?>
                        <div class="timeline-item">
                            <div class="timeline-point <?php echo ($log === end($order_logs)) ? 'active' : ''; ?>"></div>
                            <div class="timeline-content">
                                <div class="timeline-date">
                                    <?php echo date('M d, Y - h:i A', strtotime($log['created_at'])); ?>
                                </div>
                                <h5 class="timeline-title">
                                    Order <?php echo ucfirst($log['status']); ?>
                                </h5>
                                <p class="timeline-text"><?php echo $log['notes']; ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="timeline-item">
                        <div class="timeline-point active"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">
                                <?php echo date('M d, Y - h:i A', strtotime($order['created_at'])); ?>
                            </div>
                            <h5 class="timeline-title">
                                Order <?php echo ucfirst($order['order_status']); ?>
                            </h5>
                            <p class="timeline-text">Your order has been placed successfully.</p>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <div class="text-center mt-4">
                <a href="contact.php" class="btn btn-outline-primary">Need Help?</a>
                <?php if ($order['order_status'] === 'pending'): ?>
                    <a href="cancel_order.php?id=<?php echo $order['id']; ?>" class="btn btn-outline-danger ml-2" 
                       onclick="return confirm('Are you sure you want to cancel this order?');">
                        Cancel Order
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?> 