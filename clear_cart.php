<?php
session_start();
require_once 'includes/functions.php';

// Clear cart
$_SESSION['cart'] = [];

// Set success message
$_SESSION['success_message'] = "Your cart has been cleared.";

// Redirect back to cart page
redirect('cart.php');
?> 