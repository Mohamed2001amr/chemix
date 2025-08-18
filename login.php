<?php
require_once 'includes/header.php';

// Generate CSRF token if not exists
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Redirect if already logged in
if (is_logged_in()) {
    redirect('index.php');
    exit();
}

// Get redirect URL if set
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

// Check for remember me cookie
if (!isset($_SESSION['user_id']) && isset($_COOKIE['remember_token'])) {
    $token = $_COOKIE['remember_token'];
    $user = validate_remember_token($token);
    
    if ($user) {
        // Set session variables
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];
        
        // Redirect to original page or index
        redirect($redirect);
        exit();
    } else {
        // Invalid or expired token, clear cookie
        setcookie('remember_token', '', time() - 3600, '/');
    }
}

// Get client IP address
$ip_address = $_SERVER['REMOTE_ADDR'];

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error_message = "Invalid form submission.";
    } else {
        // Check for too many login attempts
        if (!check_login_attempts($ip_address)) {
            $error_message = "Too many failed login attempts. Please try again later.";
        } else {
            // Get form data
            $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            $remember = isset($_POST['remember']) ? true : false;
            
            // Validate form data
            if (empty($email) || empty($password)) {
                $error_message = "Please enter both email and password.";
            } else {
                // Get user from database
                $user = get_user_by_email($email);
                
                if ($user) {
                    // Verify password
                    if (verify_password($password, $user['password'])) {
                        // Set session variables
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['username'] = $user['username'];
                        $_SESSION['email'] = $user['email'];
                        $_SESSION['user_type'] = $user['user_type'];
                        
                        // Set remember me cookie if selected
                        if ($remember) {
                            try {
                                $token = create_remember_token($user['id']);
                                
                                // Set cookie
                                setcookie('remember_token', $token, time() + 60*60*24*30, '/');
                            } catch (Exception $e) {
                                // If there's an error with the remember me function, just log the user in normally
                                // This is typically due to missing remember_tokens table
                                error_log("Remember Me Error: " . $e->getMessage());
                                // No need to inform the user about this error as it doesn't prevent login
                            }
                        }
                        
                        // Set success message
                        $_SESSION['success_message'] = "Login successful! Welcome back, " . $user['username'] . ".";
                        
                        // Redirect to original page or index
                        redirect($redirect);
                        exit();
                    } else {
                        // Record failed attempt
                        record_failed_attempt($ip_address);
                        $error_message = "Invalid email or password.";
                    }
                } else {
                    // Record failed attempt
                    record_failed_attempt($ip_address);
                    $error_message = "Invalid email or password.";
                }
            }
        }
    }
}
?>

<div class="container">
    <div class="form-container">
        <div class="form-title">
            <h2>Login</h2>
        </div>
        
        <?php if (isset($error_message)): ?>
        <div class="alert alert-danger">
            <?php echo $error_message; ?>
        </div>
        <?php endif; ?>
        
        <form action="login.php<?php echo !empty($redirect) ? '?redirect=' . urlencode($redirect) : ''; ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="remember"> Remember me
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </div>
        </form>
        
        <div class="form-footer">
            <p>Don't have an account? <a href="register.php<?php echo !empty($redirect) ? '?redirect=' . urlencode($redirect) : ''; ?>">Register</a></p>
            <p><a href="forgot-password.php">Forgot your password?</a></p>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 