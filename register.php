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

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $errors[] = "Invalid form submission.";
    } else {
        // Get form data
        $username = isset($_POST['username']) ? trim($_POST['username']) : '';
        $email = isset($_POST['email']) ? sanitize_input($_POST['email']) : '';
        $password = isset($_POST['password']) ? $_POST['password'] : '';
        $confirm_password = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';
        
        // Validate form data
        $errors = [];
        
        if (empty($username)) {
            $errors[] = "Username is required.";
        } elseif (strlen($username) < 3) {
            $errors[] = "Username must be at least 3 characters.";
        } else {
            // Sanitize username after validation
            $username = sanitize_input($username);
        }
        
        if (empty($email)) {
            $errors[] = "Email is required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Please enter a valid email address.";
        }
        
        if (empty($password)) {
            $errors[] = "Password is required.";
        } elseif (strlen($password) < 6) {
            $errors[] = "Password must be at least 6 characters.";
        }
        
        if ($password !== $confirm_password) {
            $errors[] = "Passwords do not match.";
        }
        
        // Check if username already exists
        $existing_username = get_user_by_username_or_email($username, "");
        
        if ($existing_username && $existing_username['username'] === $username) {
            $errors[] = "Username already exists. Please choose another one.";
        }
        
        // Check if email already exists
        $existing_email = get_user_by_username_or_email("", $email);
        
        if ($existing_email && $existing_email['email'] === $email) {
            $errors[] = "Email already registered. Please use another email or login.";
        }
        
        // If no errors, register user
        if (empty($errors)) {
            // Hash password
            $hashed_password = hash_password($password);
            
            // Insert user into database
            $sql = "INSERT INTO users (username, email, password, user_type) VALUES (?, ?, ?, 'customer')";
            $result = execute_query($sql, "sss", [$username, $email, $hashed_password]);
            
            if ($result) {
                global $conn;
                // Get new user ID
                $user_id = mysqli_insert_id($conn);
                
                // Verify user was created successfully
                $verify_sql = "SELECT * FROM users WHERE id = ?";
                $verify_result = execute_query($verify_sql, "i", [$user_id]);
                
                if ($verify_result && mysqli_num_rows($verify_result) > 0) {
                    $user_data = mysqli_fetch_assoc($verify_result);
                    
                    // Set session variables
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $username;
                    $_SESSION['email'] = $email;
                    $_SESSION['user_type'] = 'customer';
                    
                    // Ensure session is written
                    session_write_close();
                    session_start();
                    
                    // Set success message
                    $_SESSION['success_message'] = "Registration successful! Welcome to Chemical Hub, $username.";
                    
                    // Redirect to original page or index
                    redirect($redirect);
                    exit();
                } else {
                    $errors[] = "User registration verification failed. Please try again.";
                }
            } else {
                global $conn;
                $error_message = "Registration failed: " . mysqli_error($conn);
                error_log($error_message);
                $errors[] = $error_message;
            }
        }
    }
}
?>

<div class="container">
    <div class="form-container">
        <div class="form-title">
            <h2>Register</h2>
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
        
        <form action="register.php<?php echo !empty($redirect) ? '?redirect=' . urlencode($redirect) : ''; ?>" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
            
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" class="form-control" required value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>">
                <div class="form-text">Username must be at least 3 characters.</div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" required value="<?php echo isset($email) ? htmlspecialchars($email) : ''; ?>">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
                <div class="form-text">Password must be at least 6 characters.</div>
            </div>
            
            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" required>
            </div>
            
            <div class="form-group">
                <label>
                    <input type="checkbox" name="agree" required> I agree to the <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a>
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Register</button>
            </div>
        </form>
        
        <div class="form-footer">
            <p>Already have an account? <a href="login.php<?php echo !empty($redirect) ? '?redirect=' . urlencode($redirect) : ''; ?>">Login</a></p>
        </div>
    </div>
</div>

<?php
require_once 'includes/footer.php';
?> 