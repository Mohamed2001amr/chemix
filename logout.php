<?php
session_start();
require_once 'includes/functions.php';

// Clear all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Set success message in a new session
session_start();
$_SESSION['success_message'] = "You have been logged out successfully.";

// Redirect to homepage
redirect('index.php');
?> 