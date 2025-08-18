<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login to view order details.";
    redirect('login.php?redirect=orders.php');
    exit();
}

// Get order ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid order ID.";
    redirect('orders.php');
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch order details from the database
global $conn;
$query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error_message'] = "Order not found or you don't have permission to view it.";
    redirect('orders.php');
    exit();
}

$order = mysqli_fetch_assoc($result);

// Get order items
$query = "SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = $order_id";
$result = mysqli_query($conn, $query);

$items = [];
while ($row = mysqli_fetch_assoc($result)) {
    $items[] = $row;
}

// Fetch user shipping address
$query = "SELECT * FROM user_addresses WHERE user_id = $user_id AND is_default = 1";
$result = mysqli_query($conn, $query);
$address = mysqli_fetch_assoc($result);

// Get order timeline
$timeline = [
    'ordered' => $order['order_date'],
    'processed' => null,
    'shipped' => null,
    'delivered' => null
];

if ($order['order_status'] == 'processing') {
    $timeline['processed'] = date('Y-m-d H:i:s', strtotime($order['order_date'] . ' +1 day'));
} elseif ($order['order_status'] == 'completed') {
    $timeline['processed'] = date('Y-m-d H:i:s', strtotime($order['order_date'] . ' +1 day'));
    $timeline['shipped'] = date('Y-m-d H:i:s', strtotime($order['order_date'] . ' +2 days'));
    $timeline['delivered'] = date('Y-m-d H:i:s', strtotime($order['order_date'] . ' +4 days'));
}

// Calculate order metrics
$total_items = 0;
$subtotal = 0;
foreach ($items as $item) {
    $total_items += $item['quantity'];
    $subtotal += $item['price'] * $item['quantity'];
}

$shipping_fee = 10.00; // Default shipping fee
$tax_rate = 0.05; // 5% tax
$tax_amount = $subtotal * $tax_rate;
$total = $subtotal + $shipping_fee + $tax_amount;

// Custom CSS for Order Details page
echo '<style>
    .order-detail-container {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: var(--box-shadow);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .order-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 20px 30px;
        position: relative;
    }
    
    .order-header h3 {
        margin: 0;
        font-size: 22px;
        display: flex;
        align-items: center;
    }
    
    .order-header p {
        margin: 5px 0 0;
        opacity: 0.9;
    }
    
    .order-id {
        display: inline-block;
        background-color: rgba(255, 255, 255, 0.2);
        padding: 3px 8px;
        border-radius: 4px;
        margin-left: 10px;
        font-size: 16px;
    }
    
    .order-meta {
        display: flex;
        flex-wrap: wrap;
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
    }
    
    .order-meta-item {
        flex: 1;
        min-width: 150px;
        padding: 10px 20px;
        border-right: 1px solid #eee;
    }
    
    .order-meta-item:last-child {
        border-right: none;
    }
    
    .meta-label {
        font-size: 12px;
        color: #666;
        margin-bottom: 5px;
        display: block;
    }
    
    .meta-value {
        font-size: 16px;
        font-weight: 600;
        color: #333;
    }
    
    .order-status-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        text-transform: uppercase;
    }
    
    .order-status-badge.pending {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .order-status-badge.processing {
        background-color: #d1ecf1;
        color: #0c5460;
    }
    
    .order-status-badge.completed {
        background-color: #d4edda;
        color: #155724;
    }
    
    .order-status-badge.cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .order-content {
        display: flex;
        flex-wrap: wrap;
    }
    
    .order-items {
        flex: 2;
        min-width: 60%;
        padding: 20px;
        border-right: 1px solid #eee;
    }
    
    .order-summary {
        flex: 1;
        min-width: 30%;
        padding: 20px;
        background-color: #fafafa;
    }
    
    .order-items h4,
    .order-summary h4,
    .shipping-info h4 {
        font-size: 18px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        color: #333;
    }
    
    .order-item {
        display: flex;
        margin-bottom: 15px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
    }
    
    .order-item:last-child {
        margin-bottom: 0;
        padding-bottom: 0;
        border-bottom: none;
    }
    
    .item-image {
        width: 80px;
        height: 80px;
        border-radius: 4px;
        overflow: hidden;
        margin-right: 15px;
    }
    
    .item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .item-details {
        flex: 1;
    }
    
    .item-name {
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    
    .item-price,
    .item-quantity {
        font-size: 14px;
        color: #666;
        margin-bottom: 2px;
    }
    
    .item-total {
        font-size: 16px;
        font-weight: 600;
        color: var(--primary-color);
        margin-top: 5px;
    }
    
    .summary-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
        font-size: 14px;
        color: #666;
    }
    
    .summary-row.total {
        font-size: 18px;
        font-weight: 600;
        color: #333;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #ddd;
    }
    
    .shipping-info {
        width: 100%;
        padding: 20px;
        border-top: 1px solid #eee;
    }
    
    .address-grid {
        display: flex;
        flex-wrap: wrap;
        margin: 0 -10px;
    }
    
    .address-box {
        flex: 1;
        min-width: 250px;
        margin: 0 10px;
        padding: 15px;
        background-color: #f8f9fa;
        border-radius: 4px;
        border: 1px solid #eee;
    }
    
    .address-box h5 {
        font-size: 16px;
        margin-bottom: 10px;
        color: #333;
    }
    
    .address-box p {
        font-size: 14px;
        margin-bottom: 5px;
        color: #666;
    }
    
    .action-buttons {
        margin-top: 20px;
        display: flex;
        gap: 10px;
    }
    
    .track-order {
        margin-top: 30px;
    }
    
    .track-order h4 {
        font-size: 18px;
        margin-bottom: 15px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        color: #333;
    }
    
    .timeline {
        position: relative;
        padding-left: 30px;
        margin-top: 20px;
    }
    
    .timeline:before {
        content: "";
        position: absolute;
        top: 0;
        bottom: 0;
        left: 15px;
        width: 2px;
        background-color: #ddd;
    }
    
    .timeline-item {
        position: relative;
        margin-bottom: 25px;
    }
    
    .timeline-item:last-child {
        margin-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -30px;
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background-color: #fff;
        border: 2px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1;
    }
    
    .timeline-marker.active {
        border-color: var(--primary-color);
        background-color: var(--primary-color);
        color: white;
    }
    
    .timeline-marker i {
        font-size: 14px;
    }
    
    .timeline-content {
        padding-left: 10px;
        padding-bottom: 5px;
    }
    
    .timeline-title {
        font-weight: 600;
        margin-bottom: 5px;
        color: #333;
    }
    
    .timeline-date {
        font-size: 12px;
        color: #666;
    }
    
    @media (max-width: 768px) {
        .order-content {
            flex-direction: column;
        }
        
        .order-items,
        .order-summary {
            width: 100%;
            border-right: none;
            border-bottom: 1px solid #eee;
        }
        
        .order-meta-item {
            width: 50%;
            border-right: none;
            border-bottom: 1px solid #eee;
        }
        
        .address-grid {
            flex-direction: column;
        }
        
        .address-box {
            margin-bottom: 10px;
        }
    }
</style>';

?>

<div class="container">
    <div class="section-title">
        <h2>Order Details</h2>
    </div>
    
    <div class="order-detail-container">
        <!-- Order Header -->
        <div class="order-header">
            <h3>Order <span class="order-id">#<?php echo $order['id']; ?></span></h3>
            <p>Placed on <?php echo date('F j, Y', strtotime($order['order_date'])); ?> at <?php echo date('g:i A', strtotime($order['order_date'])); ?></p>
        </div>
        
        <!-- Order Meta Information -->
        <div class="order-meta">
            <div class="order-meta-item">
                <span class="meta-label">Status</span>
                <span class="meta-value">
                    <span class="order-status-badge <?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span>
                </span>
            </div>
            <div class="order-meta-item">
                <span class="meta-label">Total Items</span>
                <span class="meta-value"><?php echo $total_items; ?> items</span>
            </div>
            <div class="order-meta-item">
                <span class="meta-label">Order Total</span>
                <span class="meta-value">$<?php echo number_format($order['total_price'], 2); ?></span>
            </div>
            <div class="order-meta-item">
                <span class="meta-label">Payment Method</span>
                <span class="meta-value">Credit Card</span>
            </div>
        </div>
        
        <!-- Order Content -->
        <div class="order-content">
            <!-- Order Items -->
            <div class="order-items">
                <h4>Order Items</h4>
                <?php foreach ($items as $item): ?>
                <div class="order-item">
                    <div class="item-image">
                        <img src="img/products/<?php echo !empty($item['image']) ? $item['image'] : 'default-product.jpg'; ?>" alt="<?php echo $item['name']; ?>">
                    </div>
                    <div class="item-details">
                        <div class="item-name"><?php echo $item['name']; ?></div>
                        <div class="item-price">Unit Price: $<?php echo number_format($item['price'], 2); ?></div>
                        <div class="item-quantity">Quantity: <?php echo $item['quantity']; ?></div>
                        <div class="item-total">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Order Summary -->
            <div class="order-summary">
                <h4>Order Summary</h4>
                <div class="summary-row">
                    <span>Subtotal</span>
                    <span>$<?php echo number_format($subtotal, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Shipping Fee</span>
                    <span>$<?php echo number_format($shipping_fee, 2); ?></span>
                </div>
                <div class="summary-row">
                    <span>Tax (5%)</span>
                    <span>$<?php echo number_format($tax_amount, 2); ?></span>
                </div>
                <div class="summary-row total">
                    <span>Total</span>
                    <span>$<?php echo number_format($order['total_price'], 2); ?></span>
                </div>
                
                <?php if ($order['order_status'] == 'pending'): ?>
                <div class="action-buttons">
                    <a href="#" class="btn btn-sm btn-danger" onclick="if(confirm('Are you sure you want to cancel this order?')) { window.location.href = 'cancel_order.php?id=<?php echo $order['id']; ?>'; }">Cancel Order</a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Shipping Information -->
        <div class="shipping-info">
            <h4>Shipping Information</h4>
            <div class="address-grid">
                <div class="address-box">
                    <h5>Shipping Address</h5>
                    <?php if ($address): ?>
                    <p><strong><?php echo $address['name']; ?></strong></p>
                    <p><?php echo $address['address_line1']; ?></p>
                    <?php if (!empty($address['address_line2'])): ?>
                    <p><?php echo $address['address_line2']; ?></p>
                    <?php endif; ?>
                    <p><?php echo $address['city']; ?>, <?php echo $address['state']; ?> <?php echo $address['zip_code']; ?></p>
                    <p><?php echo $address['country']; ?></p>
                    <p>Phone: <?php echo $address['phone']; ?></p>
                    <?php else: ?>
                    <p>No address information available</p>
                    <?php endif; ?>
                </div>
                <div class="address-box">
                    <h5>Billing Address</h5>
                    <?php if ($address): ?>
                    <p><strong><?php echo $address['name']; ?></strong></p>
                    <p><?php echo $address['address_line1']; ?></p>
                    <?php if (!empty($address['address_line2'])): ?>
                    <p><?php echo $address['address_line2']; ?></p>
                    <?php endif; ?>
                    <p><?php echo $address['city']; ?>, <?php echo $address['state']; ?> <?php echo $address['zip_code']; ?></p>
                    <p><?php echo $address['country']; ?></p>
                    <p>Phone: <?php echo $address['phone']; ?></p>
                    <?php else: ?>
                    <p>No address information available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Order Tracking -->
        <div class="track-order">
            <h4>Order Tracking</h4>
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-marker active">
                        <i class="fas fa-check"></i>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Order Placed</div>
                        <div class="timeline-date"><?php echo date('F j, Y, g:i A', strtotime($timeline['ordered'])); ?></div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-marker <?php echo $timeline['processed'] ? 'active' : ''; ?>">
                        <?php if ($timeline['processed']): ?>
                        <i class="fas fa-check"></i>
                        <?php else: ?>
                        <i class="fas fa-hourglass-half"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Processing</div>
                        <div class="timeline-date">
                            <?php if ($timeline['processed']): ?>
                            <?php echo date('F j, Y, g:i A', strtotime($timeline['processed'])); ?>
                            <?php else: ?>
                            Pending
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-marker <?php echo $timeline['shipped'] ? 'active' : ''; ?>">
                        <?php if ($timeline['shipped']): ?>
                        <i class="fas fa-check"></i>
                        <?php else: ?>
                        <i class="fas fa-shipping-fast"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Shipped</div>
                        <div class="timeline-date">
                            <?php if ($timeline['shipped']): ?>
                            <?php echo date('F j, Y, g:i A', strtotime($timeline['shipped'])); ?>
                            <?php else: ?>
                            Pending
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-marker <?php echo $timeline['delivered'] ? 'active' : ''; ?>">
                        <?php if ($timeline['delivered']): ?>
                        <i class="fas fa-check"></i>
                        <?php else: ?>
                        <i class="fas fa-home"></i>
                        <?php endif; ?>
                    </div>
                    <div class="timeline-content">
                        <div class="timeline-title">Delivered</div>
                        <div class="timeline-date">
                            <?php if ($timeline['delivered']): ?>
                            <?php echo date('F j, Y, g:i A', strtotime($timeline['delivered'])); ?>
                            <?php else: ?>
                            Pending
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="action-buttons">
        <a href="orders.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Orders</a>
        <a href="#" class="btn btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Print Order</a>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 