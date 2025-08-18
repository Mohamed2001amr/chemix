<?php
require_once 'includes/header.php';

// Get recent orders (last 5)
$query = "SELECT o.*, u.username FROM orders o 
          JOIN users u ON o.user_id = u.id 
          ORDER BY o.order_date DESC LIMIT 5";
$result = mysqli_query($conn, $query);

$recent_orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $recent_orders[] = $row;
}

// Get stock alerts (products with low stock)
$query = "SELECT * FROM products WHERE stock_quantity <= 10 ORDER BY stock_quantity ASC LIMIT 5";
$result = mysqli_query($conn, $query);

$stock_alerts = [];
while ($row = mysqli_fetch_assoc($result)) {
    $stock_alerts[] = $row;
}

// Get monthly revenue (last 6 months)
$revenue_data = [];
for ($i = 5; $i >= 0; $i--) {
    $start_date = date('Y-m-01', strtotime("-$i months"));
    $end_date = date('Y-m-t', strtotime("-$i months"));
    
    $query = "SELECT SUM(total_price) as total FROM orders 
              WHERE order_date BETWEEN '$start_date' AND '$end_date' 
              AND order_status != 'cancelled'";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);
    
    $month = date('M', strtotime("-$i months"));
    $revenue_data[$month] = $row['total'] ? $row['total'] : 0;
}

// Get total sales, revenue, and average order value
$query = "SELECT COUNT(*) as total_orders, 
          SUM(total_price) as total_revenue 
          FROM orders WHERE order_status != 'cancelled'";
$result = mysqli_query($conn, $query);
$sales_stats = mysqli_fetch_assoc($result);

$total_orders = $sales_stats['total_orders'];
$total_revenue = $sales_stats['total_revenue'];
$avg_order_value = $total_orders > 0 ? $total_revenue / $total_orders : 0;
?>

<style>
/* Dashboard Styles */
.dashboard-welcome {
    background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
    color: #fff;
    border-radius: 10px;
    padding: 25px 30px;
    margin-bottom: 30px;
    box-shadow: 0 5px 15px rgba(var(--primary-color-rgb), 0.2);
}

.dashboard-welcome h2 {
    font-size: 24px;
    margin-bottom: 10px;
    font-weight: 600;
}

.dashboard-welcome p {
    opacity: 0.9;
    margin-bottom: 15px;
}

.dashboard-welcome .date {
    font-size: 14px;
    opacity: 0.8;
}

.admin-dashboard-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.dashboard-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    padding: 25px;
    display: flex;
    align-items: center;
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
}

.dashboard-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}

.dashboard-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(to bottom, var(--primary-color), var(--secondary-color));
}

.dashboard-card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    background: rgba(var(--primary-color-rgb), 0.1);
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 20px;
    color: var(--primary-color);
    font-size: 24px;
}

.dashboard-card-content h3 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 5px;
    color: #333;
}

.dashboard-card-content p {
    color: #777;
    font-size: 15px;
    margin: 0;
}

.admin-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 25px;
    margin-bottom: 30px;
}

.admin-card {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
    overflow: hidden;
    transition: all 0.3s ease;
}

.admin-card:hover {
    box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
}

.admin-card-header {
    padding: 20px 25px;
    background: linear-gradient(to right, rgba(var(--primary-color-rgb), 0.05), transparent);
    border-bottom: 1px solid #f0f0f0;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.admin-card-header h2 {
    font-size: 18px;
    font-weight: 600;
    color: #333;
    margin: 0;
    display: flex;
    align-items: center;
}

.admin-card-header h2 i {
    margin-right: 10px;
    color: var(--primary-color);
}

.admin-card-header .btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
}

.admin-card-header .btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

.admin-card-body {
    padding: 25px;
}

.admin-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}

.admin-table th {
    text-align: left;
    padding: 12px 15px;
    font-weight: 600;
    color: #555;
    font-size: 14px;
    background: rgba(var(--primary-color-rgb), 0.05);
    border-bottom: 1px solid #eee;
}

.admin-table td {
    padding: 12px 15px;
    border-bottom: 1px solid #eee;
    color: #666;
    font-size: 14px;
    vertical-align: middle;
}

.admin-table tr:last-child td {
    border-bottom: none;
}

.admin-table tr:hover td {
    background: rgba(var(--primary-color-rgb), 0.02);
}

.status-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 500;
    text-align: center;
}

.status-badge.pending {
    background-color: #fff8e1;
    color: #ffa000;
}

.status-badge.processing {
    background-color: #e3f2fd;
    color: #1976d2;
}

.status-badge.shipped {
    background-color: #e8f5e9;
    color: #388e3c;
}

.status-badge.delivered {
    background-color: #e8f5e9;
    color: #388e3c;
}

.status-badge.cancelled {
    background-color: #ffebee;
    color: #d32f2f;
}

.stock-badge {
    display: inline-block;
    padding: 5px 10px;
    border-radius: 50px;
    font-size: 12px;
    font-weight: 500;
}

.stock-badge.out-of-stock {
    background-color: #ffebee;
    color: #d32f2f;
}

.stock-badge.critical {
    background-color: #fff8e1;
    color: #ffa000;
}

.stock-badge.low {
    background-color: #e8f5e9;
    color: #388e3c;
}

.no-records {
    text-align: center;
    padding: 30px 0;
    color: #888;
}

.no-records p {
    margin: 0;
    font-size: 15px;
}

.chart-container {
    height: 250px;
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    padding: 20px 0;
}

.chart-bars {
    display: flex;
    align-items: flex-end;
    justify-content: space-around;
    width: 100%;
    height: 100%;
}

.chart-bar {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 15%;
}

.bar-value {
    font-size: 12px;
    margin-bottom: 8px;
    color: #666;
    font-weight: 500;
}

.bar {
    width: 100%;
    background: linear-gradient(to top, var(--primary-color), var(--secondary-color));
    border-radius: 5px 5px 0 0;
    transition: height 0.5s ease;
    min-height: 5px;
}

.bar-label {
    margin-top: 8px;
    font-size: 13px;
    color: #666;
}

.stats-container {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stats-item {
    background: rgba(var(--primary-color-rgb), 0.05);
    border-radius: 8px;
    padding: 15px;
    text-align: center;
}

.stats-title {
    font-size: 14px;
    color: #666;
    margin-bottom: 10px;
}

.stats-value {
    font-size: 20px;
    font-weight: 700;
    color: var(--primary-color);
}

.quick-actions {
    margin-top: 20px;
}

.quick-actions h3 {
    font-size: 16px;
    margin-bottom: 15px;
    color: #555;
    font-weight: 600;
    padding-bottom: 8px;
    border-bottom: 1px solid #eee;
}

.quick-action-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.quick-action-buttons .btn {
    background: var(--primary-color);
    color: white;
    border: none;
    padding: 10px 15px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
}

.quick-action-buttons .btn i {
    margin-right: 8px;
}

.quick-action-buttons .btn:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
}

@media (max-width: 992px) {
    .admin-row {
        grid-template-columns: 1fr;
    }
    
    .stats-container {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .admin-dashboard-cards {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    }
    
    .stats-container {
        grid-template-columns: 1fr;
    }
    
    .admin-card-header {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .admin-card-header .btn {
        margin-top: 10px;
    }
    
    .admin-table {
        display: block;
        overflow-x: auto;
    }
}
</style>

<div class="admin-dashboard">
    <div class="dashboard-welcome">
        <h2>Welcome back, <?php echo $_SESSION['username']; ?>!</h2>
        <p>Here's what's happening with your chemical products and orders today.</p>
        <div class="date"><?php echo date('l, F j, Y'); ?></div>
    </div>

    <div class="admin-dashboard-cards">
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="fas fa-box"></i>
            </div>
            <div class="dashboard-card-content">
                <h3><?php echo $products_count; ?></h3>
                <p>Total Products</p>
            </div>
        </div>
        
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="fas fa-shopping-cart"></i>
            </div>
            <div class="dashboard-card-content">
                <h3><?php echo $total_orders; ?></h3>
                <p>Total Orders</p>
            </div>
        </div>
        
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="dashboard-card-content">
                <h3><?php echo $users_count; ?></h3>
                <p>Total Customers</p>
            </div>
        </div>
        
        <div class="dashboard-card">
            <div class="dashboard-card-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="dashboard-card-content">
                <h3>$<?php echo number_format($total_revenue, 2); ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>
    
    <div class="admin-row">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-shopping-bag"></i> Recent Orders</h2>
                <a href="orders.php" class="btn">View All Orders</a>
            </div>
            <div class="admin-card-body">
                <?php if (empty($recent_orders)): ?>
                <div class="no-records">
                    <p>No orders found.</p>
                </div>
                <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_orders as $order): ?>
                        <tr>
                            <td>#<?php echo $order['id']; ?></td>
                            <td><?php echo htmlspecialchars($order['username']); ?></td>
                            <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                            <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                            <td><span class="status-badge <?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                            <td><a href="view_order.php?id=<?php echo $order['id']; ?>" class="btn btn-sm">Details</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-exclamation-triangle"></i> Stock Alerts</h2>
                <a href="products.php" class="btn">View All Products</a>
            </div>
            <div class="admin-card-body">
                <?php if (empty($stock_alerts)): ?>
                <div class="no-records">
                    <p>No stock alerts found.</p>
                </div>
                <?php else: ?>
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($stock_alerts as $product): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td>$<?php echo number_format($product['price'], 2); ?></td>
                            <td>
                                <?php if ($product['stock_quantity'] == 0): ?>
                                <span class="stock-badge out-of-stock">Out of Stock</span>
                                <?php elseif ($product['stock_quantity'] <= 5): ?>
                                <span class="stock-badge critical"><?php echo $product['stock_quantity']; ?> left</span>
                                <?php else: ?>
                                <span class="stock-badge low"><?php echo $product['stock_quantity']; ?> left</span>
                                <?php endif; ?>
                            </td>
                            <td><a href="edit_product.php?id=<?php echo $product['id']; ?>" class="btn btn-sm">Update Stock</a></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="admin-row">
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-chart-bar"></i> Monthly Revenue</h2>
            </div>
            <div class="admin-card-body">
                <div class="chart-container">
                    <div class="chart-bars">
                        <?php foreach ($revenue_data as $month => $revenue): 
                            // Calculate percentage height (max 100%)
                            $max_revenue = max($revenue_data);
                            $height_percent = $max_revenue > 0 ? ($revenue / $max_revenue) * 100 : 0;
                        ?>
                        <div class="chart-bar">
                            <div class="bar-value">$<?php echo number_format($revenue, 0); ?></div>
                            <div class="bar" style="height: <?php echo $height_percent; ?>%"></div>
                            <div class="bar-label"><?php echo $month; ?></div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="admin-card">
            <div class="admin-card-header">
                <h2><i class="fas fa-chart-pie"></i> Sales Statistics</h2>
            </div>
            <div class="admin-card-body">
                <div class="stats-container">
                    <div class="stats-item">
                        <div class="stats-title">Total Orders</div>
                        <div class="stats-value"><?php echo $total_orders; ?></div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-title">Total Revenue</div>
                        <div class="stats-value">$<?php echo number_format($total_revenue, 2); ?></div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-title">Average Order Value</div>
                        <div class="stats-value">$<?php echo number_format($avg_order_value, 2); ?></div>
                    </div>
                    
                    <div class="stats-item">
                        <div class="stats-title">Products in Catalog</div>
                        <div class="stats-value"><?php echo $products_count; ?></div>
                    </div>
                </div>
                
                <div class="quick-actions">
                    <h3>Quick Actions</h3>
                    <div class="quick-action-buttons">
                        <a href="add_product.php" class="btn"><i class="fas fa-plus"></i> Add New Product</a>
                        <a href="export.php?type=orders" class="btn"><i class="fas fa-file-export"></i> Export Orders</a>
                        <a href="reports.php" class="btn"><i class="fas fa-chart-line"></i> Generate Reports</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 