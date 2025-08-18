<?php
require_once 'includes/header.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login to view your profile.";
    redirect('login.php?redirect=profile.php');
    exit();
}

// Get user details
global $conn;
$user_id = $_SESSION['user_id'];

$query = "SELECT * FROM users WHERE id = $user_id";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

// Process profile update form
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    // Get form data
    $username = isset($_POST['username']) ? sanitize_input($_POST['username']) : '';
    $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
    $current_password = isset($_POST['current_password']) ? $_POST['current_password'] : '';
    $new_password = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
    
    // Validate form data
    $errors = [];
    
    if (empty($username)) {
        $errors[] = "Username is required.";
    } elseif (strlen($username) < 3) {
        $errors[] = "Username must be at least 3 characters.";
    }
    
    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Please enter a valid email address.";
    }
    
    // Check if username or email already exists (excluding current user)
    $query = "SELECT * FROM users WHERE (username = '$username' OR email = '$email') AND id != $user_id";
    $result = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($result) > 0) {
        $existing_user = mysqli_fetch_assoc($result);
        
        if ($existing_user['username'] === $username) {
            $errors[] = "Username already exists. Please choose another one.";
        }
        
        if ($existing_user['email'] === $email) {
            $errors[] = "Email already registered. Please use another email.";
        }
    }
    
    // Check password if changing
    if (!empty($new_password) || !empty($current_password)) {
        if (empty($current_password)) {
            $errors[] = "Current password is required to set a new password.";
        } elseif (!verify_password($current_password, $user['password'])) {
            $errors[] = "Current password is incorrect.";
        }
        
        if (empty($new_password)) {
            $errors[] = "New password is required.";
        } elseif (strlen($new_password) < 6) {
            $errors[] = "New password must be at least 6 characters.";
        }
        
        if ($new_password !== $confirm_password) {
            $errors[] = "New passwords do not match.";
        }
    }
    
    // If no errors, update profile
    if (empty($errors)) {
        // Prepare update query
        $query = "UPDATE users SET username = '$username', email = '$email'";
        
        // Add password update if changing
        if (!empty($new_password)) {
            $hashed_password = hash_password($new_password);
            $query .= ", password = '$hashed_password'";
        }
        
        $query .= " WHERE id = $user_id";
        
        // Execute query
        $result = mysqli_query($conn, $query);
        
        if ($result) {
            // Update session variables
            $_SESSION['username'] = $username;
            $_SESSION['email'] = $email;
            
            // Set success message
            $_SESSION['success_message'] = "Profile updated successfully.";
            
            // Redirect to refresh page
            redirect('profile.php');
            exit();
        } else {
            $errors[] = "Failed to update profile. Please try again.";
        }
    }
}

// Get recent orders
$query = "SELECT * FROM orders WHERE user_id = $user_id ORDER BY order_date DESC LIMIT 5";
$result = mysqli_query($conn, $query);

$recent_orders = [];
while ($row = mysqli_fetch_assoc($result)) {
    $recent_orders[] = $row;
}

// Count total orders
$query = "SELECT COUNT(*) as total_orders FROM orders WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$total_orders = mysqli_fetch_assoc($result)['total_orders'];

// Calculate total spent
$query = "SELECT SUM(total_price) as total_spent FROM orders WHERE user_id = $user_id";
$result = mysqli_query($conn, $query);
$total_spent = mysqli_fetch_assoc($result)['total_spent'] ?: 0;

// Get cart items count
$cart_summary = get_cart_summary();
$cart_items = $cart_summary['total_items'];

// Determine user level based on orders/spending
$user_level = "Bronze";
if ($total_orders >= 10 || $total_spent >= 500) {
    $user_level = "Silver";
}
if ($total_orders >= 25 || $total_spent >= 1000) {
    $user_level = "Gold";
}
if ($total_orders >= 50 || $total_spent >= 2500) {
    $user_level = "Platinum";
}

// Add custom CSS for the profile page
echo '<style>
    .profile-container {
        background-color: var(--white);
        border-radius: 8px;
        box-shadow: var(--box-shadow);
        overflow: hidden;
        margin-bottom: 30px;
    }
    
    .profile-header {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 30px;
        position: relative;
    }
    
    .profile-avatar {
        width: 120px;
        height: 120px;
        background-color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 5px solid rgba(255,255,255,0.3);
        margin: 0 auto 15px;
    }
    
    .profile-avatar i {
        font-size: 70px;
        color: var(--primary-color);
    }
    
    .profile-user-info {
        text-align: center;
    }
    
    .profile-user-info h2 {
        margin-bottom: 5px;
        font-size: 24px;
    }
    
    .profile-user-info p {
        margin-bottom: 5px;
        opacity: 0.9;
    }
    
    .user-level {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        background-color: rgba(255,255,255,0.2);
        font-weight: bold;
        margin-top: 10px;
    }
    
    .user-level.bronze { background-color: #CD7F32; }
    .user-level.silver { background-color: #C0C0C0; }
    .user-level.gold { background-color: #FFD700; color: #333; }
    .user-level.platinum { background-color: #E5E4E2; color: #333; }
    
    .profile-dashboard {
        display: flex;
        flex-wrap: wrap;
        padding: 20px;
        background-color: #f8f9fa;
        border-bottom: 1px solid #eee;
    }
    
    .dashboard-stat {
        flex: 1;
        min-width: 150px;
        padding: 15px;
        text-align: center;
        border-right: 1px solid #eee;
    }
    
    .dashboard-stat:last-child {
        border-right: none;
    }
    
    .dashboard-stat h3 {
        font-size: 28px;
        margin-bottom: 5px;
        color: var(--primary-color);
    }
    
    .dashboard-stat p {
        margin: 0;
        color: #666;
        font-size: 14px;
    }
    
    .profile-tabs {
        display: flex;
        border-bottom: 1px solid #eee;
        background-color: var(--white);
    }
    
    .profile-tab {
        padding: 15px 20px;
        cursor: pointer;
        transition: var(--transition);
        border-bottom: 3px solid transparent;
        font-weight: 500;
    }
    
    .profile-tab.active {
        border-bottom: 3px solid var(--primary-color);
        color: var(--primary-color);
    }
    
    .profile-tab:hover {
        background-color: #f8f9fa;
    }
    
    .profile-content {
        padding: 30px;
    }
    
    .profile-section {
        margin-bottom: 30px;
    }
    
    .profile-section:last-child {
        margin-bottom: 0;
    }
    
    .profile-section h3 {
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 1px solid #eee;
        color: var(--primary-color);
    }
    
    .tab-content {
        display: none;
    }
    
    .tab-content.active {
        display: block;
    }
    
    .orders-table {
        width: 100%;
        border-collapse: collapse;
    }
    
    .orders-table th, .orders-table td {
        padding: 12px 15px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }
    
    .orders-table th {
        background-color: #f8f9fa;
        font-weight: 600;
    }
    
    .order-status {
        display: inline-block;
        padding: 4px 8px;
        border-radius: 4px;
        font-size: 12px;
        font-weight: 500;
    }
    
    .order-status.pending {
        background-color: #fff3cd;
        color: #856404;
    }
    
    .order-status.processing {
        background-color: #cce5ff;
        color: #004085;
    }
    
    .order-status.completed {
        background-color: #d4edda;
        color: #155724;
    }
    
    .order-status.cancelled {
        background-color: #f8d7da;
        color: #721c24;
    }
    
    .form-control {
        margin-bottom: 20px;
    }
    
    .password-strength {
        height: 5px;
        border-radius: 2px;
        margin-top: 5px;
        transition: var(--transition);
    }
    
    .password-strength.weak { background-color: #f8d7da; width: 30%; }
    .password-strength.medium { background-color: #fff3cd; width: 60%; }
    .password-strength.strong { background-color: #d4edda; width: 100%; }
    
    .no-orders {
        text-align: center;
        padding: 30px;
        background-color: #f8f9fa;
        border-radius: 4px;
    }
    
    .no-orders p {
        margin-bottom: 15px;
        color: #666;
    }
    
    @media (max-width: 768px) {
        .profile-dashboard {
            flex-direction: column;
        }
        
        .dashboard-stat {
            border-right: none;
            border-bottom: 1px solid #eee;
            padding: 10px;
        }
        
        .dashboard-stat:last-child {
            border-bottom: none;
        }
        
        .profile-tabs {
            overflow-x: auto;
            white-space: nowrap;
        }
    }
</style>';
?>

<div class="container">
    <div class="section-title">
        <h2>My Account</h2>
    </div>
    
    <div class="profile-container">
        <!-- Profile Header with User Info -->
        <div class="profile-header">
            <div class="profile-avatar">
                <i class="fas fa-user-circle"></i>
            </div>
            <div class="profile-user-info">
                <h2><?php echo htmlspecialchars($user['username']); ?></h2>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($user['email']); ?></p>
                <p><i class="fas fa-calendar-alt"></i> Member since <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                <div class="user-level <?php echo strtolower($user_level); ?>">
                    <?php echo $user_level; ?> Member
                </div>
            </div>
        </div>
        
        <!-- Dashboard Statistics -->
        <div class="profile-dashboard">
            <div class="dashboard-stat">
                <h3><?php echo $total_orders; ?></h3>
                <p>Orders Placed</p>
            </div>
            <div class="dashboard-stat">
                <h3>$<?php echo number_format($total_spent, 2); ?></h3>
                <p>Total Spent</p>
            </div>
            <div class="dashboard-stat">
                <h3><?php echo $cart_items; ?></h3>
                <p>Items in Cart</p>
            </div>
            <div class="dashboard-stat">
                <h3><?php echo ucfirst($user['user_type']); ?></h3>
                <p>Account Type</p>
            </div>
        </div>
        
        <!-- Profile Tabs -->
        <div class="profile-tabs">
            <div class="profile-tab active" data-tab="account">Account Information</div>
            <div class="profile-tab" data-tab="orders">Order History</div>
            <div class="profile-tab" data-tab="security">Security Settings</div>
        </div>
        
        <!-- Profile Content -->
        <div class="profile-content">
            <!-- Account Information Tab -->
            <div class="tab-content active" id="account-tab">
                <div class="profile-section">
                    <h3>Personal Information</h3>
                    
                    <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <?php endif; ?>
                    
                    <form action="profile.php" method="POST">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username">Username</label>
                                    <input type="text" id="username" name="username" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="email">Email Address</label>
                                    <input type="email" id="email" name="email" class="form-control" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Information</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Order History Tab -->
            <div class="tab-content" id="orders-tab">
                <div class="profile-section">
                    <h3>Recent Orders</h3>
                    
                    <?php if (empty($recent_orders)): ?>
                    <div class="no-orders">
                        <p>You haven't placed any orders yet.</p>
                        <a href="products.php" class="btn btn-primary">Start Shopping</a>
                    </div>
                    <?php else: ?>
                    <div class="recent-orders">
                        <table class="orders-table">
                            <thead>
                                <tr>
                                    <th>Order #</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr>
                                    <td>#<?php echo $order['id']; ?></td>
                                    <td><?php echo date('M j, Y', strtotime($order['order_date'])); ?></td>
                                    <td><span class="order-status <?php echo $order['order_status']; ?>"><?php echo ucfirst($order['order_status']); ?></span></td>
                                    <td>$<?php echo number_format($order['total_price'], 2); ?></td>
                                    <td><a href="order_details.php?id=<?php echo $order['id']; ?>" class="btn btn-sm">View Details</a></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        
                        <?php if ($total_orders > 5): ?>
                        <div class="view-all text-center" style="margin-top: 20px;">
                            <a href="orders.php" class="btn btn-primary">View All Orders</a>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Security Settings Tab -->
            <div class="tab-content" id="security-tab">
                <div class="profile-section">
                    <h3>Change Password</h3>
                    
                    <form action="profile.php" method="POST">
                        <input type="hidden" name="username" value="<?php echo htmlspecialchars($user['username']); ?>">
                        <input type="hidden" name="email" value="<?php echo htmlspecialchars($user['email']); ?>">
                        
                        <div class="form-group">
                            <label for="current_password">Current Password</label>
                            <input type="password" id="current_password" name="current_password" class="form-control" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="new_password">New Password</label>
                            <input type="password" id="new_password" name="new_password" class="form-control" required>
                            <div class="password-strength weak"></div>
                            <div class="form-text">Password must be at least 6 characters.</div>
                        </div>
                        
                        <div class="form-group">
                            <label for="confirm_password">Confirm New Password</label>
                            <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Password</button>
                        </div>
                    </form>
                </div>
                
                <div class="profile-section">
                    <h3>Account Security</h3>
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <p><i class="fas fa-shield-alt"></i> Your account is secure. Last login: <?php echo date('F j, Y h:i A'); ?></p>
                            </div>
                            
                            <p>For account security:</p>
                            <ul>
                                <li>Use a strong, unique password</li>
                                <li>Don't share your login credentials</li>
                                <li>Log out when using shared computers</li>
                                <li>Update your password regularly</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Tab functionality
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('.profile-tab');
    const tabContents = document.querySelectorAll('.tab-content');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function() {
            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Hide all tab contents
            tabContents.forEach(content => content.classList.remove('active'));
            
            // Show the corresponding tab content
            const tabId = this.getAttribute('data-tab');
            document.getElementById(tabId + '-tab').classList.add('active');
        });
    });
    
    // Password strength meter
    const passwordInput = document.getElementById('new_password');
    const strengthIndicator = document.querySelector('.password-strength');
    
    if (passwordInput && strengthIndicator) {
        passwordInput.addEventListener('input', function() {
            const value = this.value;
            
            // Remove all classes
            strengthIndicator.classList.remove('weak', 'medium', 'strong');
            
            if (value.length === 0) {
                return;
            }
            
            if (value.length < 6) {
                strengthIndicator.classList.add('weak');
            } else if (value.length < 10) {
                strengthIndicator.classList.add('medium');
            } else {
                strengthIndicator.classList.add('strong');
            }
        });
    }
});
</script>

<?php
require_once 'includes/footer.php';
?> 