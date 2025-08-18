<?php
// Include database connection
require_once 'db_connection.php';

// Function to sanitize user inputs
function sanitize_input($data) {
    global $conn;
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    $data = mysqli_real_escape_string($conn, $data);
    return $data;
}

// Function to execute safe prepared SQL statement
function execute_query($sql, $types, $params) {
    global $conn;
    
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        error_log("Prepare failed: " . mysqli_error($conn) . " for query: " . $sql);
        return false;
    }
    
    if (!empty($params)) {
        mysqli_stmt_bind_param($stmt, $types, ...$params);
    }
    
    $result = mysqli_stmt_execute($stmt);
    if (!$result) {
        error_log("Execute failed: " . mysqli_stmt_error($stmt) . " for query: " . $sql);
        mysqli_stmt_close($stmt);
        return false;
    }
    
    // For INSERT, UPDATE, DELETE operations
    if (stripos(trim($sql), 'INSERT') === 0 || 
        stripos(trim($sql), 'UPDATE') === 0 || 
        stripos(trim($sql), 'DELETE') === 0) {
        $affected_rows = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        return ($affected_rows > 0);
    }
    
    // For SELECT operations
    $result = mysqli_stmt_get_result($stmt);
    mysqli_stmt_close($stmt);
    
    return $result;
}

// Function to implement rate limiting for login attempts
function check_login_attempts($ip_address) {
    // Store login attempts in the session for simplicity
    // In production, you should use a database table
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    
    // Clean old attempts (older than 30 minutes)
    $current_time = time();
    foreach ($_SESSION['login_attempts'] as $ip => $attempts) {
        foreach ($attempts as $timestamp => $count) {
            if ($current_time - $timestamp > 1800) { // 30 minutes
                unset($_SESSION['login_attempts'][$ip][$timestamp]);
            }
        }
        
        // If no attempts left for IP, remove the IP entry
        if (empty($_SESSION['login_attempts'][$ip])) {
            unset($_SESSION['login_attempts'][$ip]);
        }
    }
    
    // Check attempts in the last 15 minutes
    $recent_attempts = 0;
    if (isset($_SESSION['login_attempts'][$ip_address])) {
        foreach ($_SESSION['login_attempts'][$ip_address] as $timestamp => $count) {
            if ($current_time - $timestamp < 900) { // 15 minutes
                $recent_attempts += $count;
            }
        }
    }
    
    // If too many attempts, block and return false
    if ($recent_attempts >= 5) {
        return false;
    }
    
    return true;
}

// Function to record a failed login attempt
function record_failed_attempt($ip_address) {
    $current_time = time();
    
    if (!isset($_SESSION['login_attempts'])) {
        $_SESSION['login_attempts'] = [];
    }
    
    if (!isset($_SESSION['login_attempts'][$ip_address])) {
        $_SESSION['login_attempts'][$ip_address] = [];
    }
    
    if (!isset($_SESSION['login_attempts'][$ip_address][$current_time])) {
        $_SESSION['login_attempts'][$ip_address][$current_time] = 0;
    }
    
    $_SESSION['login_attempts'][$ip_address][$current_time]++;
}

// Function to get user by email - with prepared statement
function get_user_by_email($email) {
    $sql = "SELECT * FROM users WHERE email = ?";
    $result = execute_query($sql, "s", [$email]);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Function to get user by username or email - with prepared statement
function get_user_by_username_or_email($username, $email) {
    // First check if username exists
    $sql = "SELECT * FROM users WHERE username = ?";
    $result = execute_query($sql, "s", [$username]);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    // Then check if email exists
    $sql = "SELECT * FROM users WHERE email = ?";
    $result = execute_query($sql, "s", [$email]);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']);
}

// Function to check if user is admin
function is_admin() {
    return (isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin');
}

// Function to redirect to a page
function redirect($url) {
    // Check if headers have already been sent
    if (!headers_sent()) {
        // If headers haven't been sent, use regular PHP redirect
        header("Location: $url");
        exit();
    } else {
        // If headers have been sent, use JavaScript redirect as fallback
        echo "<script>window.location.href='" . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . "';</script>";
        // Also provide a manual link in case JavaScript is disabled
        echo '<noscript>';
        echo '<meta http-equiv="refresh" content="0;url=' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
        echo '<p>Please click <a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">here</a> if you are not redirected automatically.</p>';
        echo '</noscript>';
        exit();
    }
}

// Function to display error messages
function display_error($message) {
    return "<div class='alert alert-danger'>$message</div>";
}

// Function to display success messages
function display_success($message) {
    return "<div class='alert alert-success'>$message</div>";
}

// Function to get products by category
function get_products_by_category($category) {
    $sql = "SELECT * FROM products WHERE category = ?";
    return execute_query($sql, "s", [$category]);
}

// Function to get a single product by ID
function get_product_by_id($id) {
    $sql = "SELECT * FROM products WHERE id = ?";
    $result = execute_query($sql, "i", [$id]);
    
    if ($result && mysqli_num_rows($result) > 0) {
        return mysqli_fetch_assoc($result);
    }
    
    return null;
}

// Function to get all products with optional limit
function get_all_products($limit = null) {
    global $conn;
    
    if ($limit) {
        $sql = "SELECT * FROM products LIMIT ?";
        $result = execute_query($sql, "i", [$limit]);
    } else {
        $sql = "SELECT * FROM products";
        $result = execute_query($sql, "", []);
    }
    
    $products = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $products[] = $row;
        }
    }
    
    return $products;
}

// Function to get all categories
function get_all_categories() {
    $sql = "SELECT * FROM categories";
    $result = execute_query($sql, "", []);
    
    $categories = [];
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $categories[] = $row;
        }
    }
    
    return $categories;
}

// Function to hash password
function hash_password($password) {
    return password_hash($password, PASSWORD_DEFAULT);
}

// Function to verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Function to generate cart summary
function get_cart_summary() {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return ['total_items' => 0, 'total_price' => 0];
    }
    
    $total_items = 0;
    $total_price = 0;
    
    foreach ($_SESSION['cart'] as $item) {
        $total_items += $item['quantity'];
        $total_price += $item['price'] * $item['quantity'];
    }
    
    return [
        'total_items' => $total_items,
        'total_price' => $total_price
    ];
}

// Function to check if product exists in cart
function product_in_cart($product_id) {
    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        return false;
    }
    
    foreach ($_SESSION['cart'] as $item) {
        if ($item['id'] == $product_id) {
            return true;
        }
    }
    
    return false;
}

// Function to generate a random file name
function generate_filename($extension) {
    return uniqid() . '_' . time() . '.' . $extension;
}

// Function to create a remember me token
function create_remember_token($user_id) {
    global $conn;
    
    try {
        $token = bin2hex(random_bytes(32));
        $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));
        
        // Check if remember_tokens table exists
        $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'remember_tokens'");
        if (mysqli_num_rows($tableCheck) == 0) {
            // Table doesn't exist, create it
            $createTable = "CREATE TABLE IF NOT EXISTS remember_tokens (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                token VARCHAR(255) NOT NULL,
                expiry DATETIME NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
            )";
            
            if (!mysqli_query($conn, $createTable)) {
                throw new Exception("Unable to create remember_tokens table: " . mysqli_error($conn));
            }
        }
        
        $sql = "INSERT INTO remember_tokens (user_id, token, expiry) VALUES (?, ?, ?)";
        execute_query($sql, "iss", [$user_id, $token, $expiry]);
        
        return $token;
    } catch (Exception $e) {
        error_log("Error creating remember token: " . $e->getMessage());
        throw $e; // Re-throw the exception to be handled by the calling function
    }
}

// Function to validate remember token
function validate_remember_token($token) {
    try {
        // Check if remember_tokens table exists before querying it
        global $conn;
        $tableCheck = mysqli_query($conn, "SHOW TABLES LIKE 'remember_tokens'");
        if (mysqli_num_rows($tableCheck) == 0) {
            return null; // Table doesn't exist, so token can't be valid
        }
        
        $sql = "SELECT * FROM remember_tokens WHERE token = ? AND expiry > NOW()";
        $result = execute_query($sql, "s", [$token]);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $token_data = mysqli_fetch_assoc($result);
            
            // Get user info
            $sql = "SELECT * FROM users WHERE id = ?";
            $user_result = execute_query($sql, "i", [$token_data['user_id']]);
            
            if ($user_result && mysqli_num_rows($user_result) > 0) {
                return mysqli_fetch_assoc($user_result);
            }
        }
        
        return null;
    } catch (Exception $e) {
        error_log("Error validating remember token: " . $e->getMessage());
        return null; // Return null on error so login continues normally
    }
}

// Function to get a random product image from img/products directory
function get_random_product_image() {
    static $images = null;
    static $fallback_image = 'default-product.jpg';
    
    // If images array is not yet populated, scan the directory
    if ($images === null) {
        $images = [];
        $products_dir = 'img/products';
        
        // Check if directory exists
        if (is_dir($products_dir)) {
            // Get all files in the directory
            $files = scandir($products_dir);
            
            // Filter out . and .. directories and non-image files
            foreach ($files as $file) {
                if ($file === '.' || $file === '..') continue;
                
                // Check if it's an image file based on extension
                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                    $images[] = $file;
                }
            }
        }
    }
    
    // If no images found, return fallback image
    if (empty($images)) {
        return $fallback_image;
    }
    
    // Return a random image from the array
    $random_index = array_rand($images);
    return 'img/products/' . $images[$random_index];
}

// Function to get product image path with fallbacks
function get_product_image_path($product_image) {
    // If product has an image assigned in database
    if (!empty($product_image)) {
        // Check if image exists in uploads directory
        if (file_exists('uploads/products/' . $product_image)) {
            return 'uploads/products/' . $product_image;
        }
    }
    
    // If no image or image doesn't exist, get a random product image
    $random_image = get_random_product_image();
    
    // Final fallback to default image if even the random image fails
    if (!file_exists($random_image)) {
        return 'img/default-product.jpg';
    }
    
    return $random_image;
}
?> 