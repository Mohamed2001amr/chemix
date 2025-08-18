<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login to view your orders.";
    redirect('login.php?redirect=orders.php');
    exit();
}

// Get user ID
$user_id = $_SESSION['user_id'];

// Get filter parameters
$status_filter = isset($_GET['status']) ? $_GET['status'] : '';
$date_range = isset($_GET['date_range']) ? $_GET['date_range'] : '';
$sort_by = isset($_GET['sort']) ? $_GET['sort'] : 'newest';

// Build query based on filters
$where_clause = "WHERE user_id = $user_id";

if (!empty($status_filter) && in_array($status_filter, ['pending', 'processing', 'completed', 'cancelled'])) {
    $where_clause .= " AND order_status = '$status_filter'";
}

if (!empty($date_range)) {
    switch ($date_range) {
        case 'last_month':
            $where_clause .= " AND order_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
            break;
        case 'last_3months':
            $where_clause .= " AND order_date >= DATE_SUB(NOW(), INTERVAL 3 MONTH)";
            break;
        case 'last_6months':
            $where_clause .= " AND order_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH)";
            break;
        case 'last_year':
            $where_clause .= " AND order_date >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
            break;
    }
}

// Set order by clause
$order_by = "ORDER BY order_date DESC"; // Default
if ($sort_by == 'oldest') {
    $order_by = "ORDER BY order_date ASC";
} elseif ($sort_by == 'price_high') {
    $order_by = "ORDER BY total_price DESC";
} elseif ($sort_by == 'price_low') {
    $order_by = "ORDER BY total_price ASC";
}

// Get all orders with filters
global $conn;
$query = "SELECT * FROM orders $where_clause $order_by";
$result = mysqli_query($conn, $query);

$orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $orders[] = $row;
}

// Get order stats
$stats = [
    'total' => 0,
    'pending' => 0,
    'processing' => 0,
    'completed' => 0,
    'cancelled' => 0,
    'total_spent' => 0
];

$query = "SELECT 
            COUNT(*) as total,
            SUM(CASE WHEN order_status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN order_status = 'processing' THEN 1 ELSE 0 END) as processing,
            SUM(CASE WHEN order_status = 'completed' THEN 1 ELSE 0 END) as completed,
            SUM(CASE WHEN order_status = 'cancelled' THEN 1 ELSE 0 END) as cancelled,
            SUM(total_price) as total_spent
          FROM orders WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);

if ($result && mysqli_num_rows($result) > 0) {
    $stats = mysqli_fetch_assoc($result);
}

// Custom CSS for Orders page
echo '<style>
    .orders-container {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: var(--box-shadow);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .orders-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 20px 30px;
        position: relative;
    }
    
    .orders-header h3 {
        margin: 0;
        font-size: 22px;
    }
    
    .orders-header p {
        margin: 5px 0 0;
        opacity: 0.9;
    }
    
    .orders-stats {
        display: flex;
        flex-wrap: wrap;
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
    }
    
    .stat-item {
        flex: 1;
        min-width: 120px;
        text-align: center;
        padding: 10px;
        border-right: 1px solid #eee;
    }
    
    .stat-item:last-child {
        border-right: none;
    }
    
    .stat-value {
        font-size: 24px;
        font-weight: bold;
        margin-bottom: 5px;
        color: var(--primary-color);
        display: block;
    }
    
    .stat-label {
        font-size: 14px;
        color: #666;
    }
    
    .stat-item.pending .stat-value { color: #ffc107; }
    .stat-item.processing .stat-value { color: #17a2b8; }
    .stat-item.completed .stat-value { color: #28a745; }
    .stat-item.cancelled .stat-value { color: #dc3545; }
    
    .orders-filters {
        display: flex;
        flex-wrap: wrap;
        padding: 15px 20px;
        background-color: #fff;
        border-bottom: 1px solid #eee;
        align-items: center;
    }
    
    .filter-group {
        margin-right: 15px;
        margin-bottom: 10px;
    }
    
    .filter-group label {
        font-size: 14px;
        color: #666;
        margin-right: 5px;
    }
    
    .filter-group select {
        padding: 6px 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        background-color: #fff;
    }
    
    .filter-submit {
        margin-left: auto;
    }
    
    .orders-list {
        padding: 20px;
    }
    
    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .orders-table th, 
    .orders-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    
    .orders-table th {
        background-color: #f8f9fa;
        font-weight: 600;
        color: #333;
    }
    
    .orders-table tbody tr:hover {
        background-color: #f8f9fa;
    }
    
    .order-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .order-status.pending {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .order-status.processing {
        background-color: #d1ecf1;
        color: #0c5460;
    }
    
    .order-status.completed {
        background-color: #d4edda;
        color: #155724;
    }
    
    .order-status.cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .order-item-count {
        background-color: #f0f0f0;
        color: #666;
        font-size: 12px;
        border-radius: 12px;
        padding: 3px 8px;
        margin-left: 5px;
    }
    
    .no-orders {
        text-align: center;
        padding: 50px 20px;
    }
    
    .no-orders i {
        font-size: 48px;
        color: #ccc;
        margin-bottom: 15px;
    }
    
    .no-orders h3 {
        margin-bottom: 10px;
        color: #666;
    }
    
    .no-orders p {
        margin-bottom: 20px;
        color: #888;
    }
    
    .pagination {
        display: flex;
        justify-content: center;
        margin-top: 20px;
    }
    
    .pagination a, .pagination span {
        display: inline-block;
        padding: 5px 10px;
        margin: 0 3px;
        border: 1px solid #ddd;
        border-radius: 3px;
        color: var(--primary-color);
        text-decoration: none;
    }
    
    .pagination a:hover {
        background-color: #f8f9fa;
    }
    
    .pagination .active {
        background-color: var(--primary-color);
        color: white;
        border-color: var(--primary-color);
    }
    
    .back-link {
        margin-top: 20px;
    }
    
    @media (max-width: 768px) {
        .orders-stats {
            flex-direction: column;
        }
        
        .stat-item {
            border-right: none;
            border-bottom: 1px solid #eee;
        }
        
        .stat-item:last-child {
            border-bottom: none;
        }
        
        .orders-filters {
            flex-direction: column;
            align-items: stretch;
        }
        
        .filter-group {
            margin-right: 0;
            margin-bottom: 10px;
        }
        
        .filter-submit {
            margin-left: 0;
            margin-top: 10px;
        }
        
        .orders-table {
            display: block;
            overflow-x: auto;
        }
    }
</style>';
?>

<div class="container">
    <div class="section-title">
        <h2>Order History</h2>
    </div>
    
    <div class="orders-container">
        <!-- Orders Header -->
        <div class="orders-header">
            <h3>My Orders</h3>
            <p>View and track all your orders in one place</p>
        </div>
        
        <!-- Order Statistics -->
        <div class="orders-stats">
            <div class="stat-item">
                <span class="stat-value"><?php echo $stats['total']; ?></span>
                <span class="stat-label">Total Orders</span>
            </div>
            <div class="stat-item pending">
                <span class="stat-value"><?php echo $stats['pending']; ?></span>
                <span class="stat-label">Pending</span>
            </div>
            <div class="stat-item processing">
                <span class="stat-value"><?php echo $stats['processing']; ?></span>
                <span class="stat-label">Processing</span>
            </div>
            <div class="stat-item completed">
                <span class="stat-value"><?php echo $stats['completed']; ?></span>
                <span class="stat-label">Completed</span>
            </div>
            <div class="stat-item cancelled">
                <span class="stat-value"><?php echo $stats['cancelled']; ?></span>
                <span class="stat-label">Cancelled</span>
            </div>
            <div class="stat-item">
                <span class="stat-value">$<?php echo number_format($stats['total_spent'], 2); ?></span>
                <span class="stat-label">Total Spent</span>
            </div>
        </div>
        
        <!-- Order Filters -->
        <div class="orders-filters">
            <form action="orders.php" method="GET" id="filter-form">
                <div class="filter-group">
                    <label for="status">Status:</label>
                    <select name="status" id="status" onchange="document.getElementById('filter-form').submit()">
                        <option value="" <?php echo $status_filter == '' ? 'selected' : ''; ?>>All Status</option>
                        <option value="pending" <?php echo $status_filter == 'pending' ? 'selected' : ''; ?>>Pending</option>
                        <option value="processing" <?php echo $status_filter == 'processing' ? 'selected' : ''; ?>>Processing</option>
                        <option value="completed" <?php echo $status_filter == 'completed' ? 'selected' : ''; ?>>Completed</option>
                        <option value="cancelled" <?php echo $status_filter == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="date_range">Date Range:</label>
                    <select name="date_range" id="date_range" onchange="document.getElementById('filter-form').submit()">
                        <option value="" <?php echo $date_range == '' ? 'selected' : ''; ?>>All Time</option>
                        <option value="last_month" <?php echo $date_range == 'last_month' ? 'selected' : ''; ?>>Last Month</option>
                        <option value="last_3months" <?php echo $date_range == 'last_3months' ? 'selected' : ''; ?>>Last 3 Months</option>
                        <option value="last_6months" <?php echo $date_range == 'last_6months' ? 'selected' : ''; ?>>Last 6 Months</option>
                        <option value="last_year" <?php echo $date_range == 'last_year' ? 'selected' : ''; ?>>Last Year</option>
                    </select>
                </div>
                
                <div class="filter-group">
                    <label for="sort">Sort By:</label>
                    <select name="sort" id="sort" onchange="document.getElementById('filter-form').submit()">
                        <option value="newest" <?php echo $sort_by == 'newest' ? 'selected' : ''; ?>>Newest First</option>
                        <option value="oldest" <?php echo $sort_by == 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                        <option value="price_high" <?php echo $sort_by == 'price_high' ? 'selected' : ''; ?>>Price (High to Low)</option>
                        <option value="price_low" <?php echo $sort_by == 'price_low' ? 'selected' : ''; ?>>Price (Low to High)</option>
                    </select>
                </div>
                
                <?php if (!empty($status_filter) || !empty($date_range) || $sort_by != 'newest'): ?>
                <div class="filter-submit">
                    <a href="orders.php" class="btn btn-sm">Clear Filters</a>
                </div>
                <?php endif; ?>
            </form>
        </div>
        
        <!-- Orders List -->
        <div class="orders-list">
            <?php if (empty($orders)): ?>
            <div class="no-orders">
                <i class="fas fa-shopping-bag"></i>
                <h3>No orders found</h3>
                <?php if (!empty($status_filter) || !empty($date_range)): ?>
                <p>Try changing your filters or <a href="orders.php">view all orders</a>.</p>
                <?php else: ?>
                <p>You haven't placed any orders yet.</p>
                <a href="products.php" class="btn btn-primary">Start Shopping</a>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order #</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Items</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): 
                        // Get number of items in order
                        $order_id = $order['id'];
                        $query = "SELECT SUM(quantity) as total_items FROM order_items WHERE order_id = $order_id";
                        $result = mysqli_query($conn, $query);
                        $items_row = mysqli_fetch_assoc($result);
                        $total_items = $items_row ? $items_row['total_items'] : 0;
                    ?>
                    <tr>
                        <td><strong>#<?php echo $order['id']; ?></strong></td>
                        <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?><br>
                            <span style="font-size: 12px; color: #666;"><?php echo date('g:i A', strtotime($order['order_date'])); ?></span>
                        </td>
                        <td><span class="order-status <?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                        <td><strong>$<?php echo number_format($order['total_price'], 2); ?></strong></td>
                        <td><?php echo $total_items; ?> <span class="order-item-count">item<?php echo $total_items != 1 ? 's' : ''; ?></span></td>
                        <td>
                            <a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm btn-primary">View Details</a>
                            <?php if ($order['order_status'] == 'pending'): ?>
                            <a href="#" class="btn btn-sm btn-danger" onclick="if(confirm('Are you sure you want to cancel this order?')) { window.location.href = 'cancel_order.php?id=<?php echo $order['id']; ?>'; }">Cancel</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="back-link">
        <a href="profile.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back to Profile</a>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 