<?php
require_once 'includes/config.php';
require_once 'includes/db.php';
require_once 'includes/functions.php';

// Check if user is logged in
if (!is_logged_in()) {
    $_SESSION['error_message'] = "Please login to cancel an order.";
    redirect('login.php');
    exit();
}

// Check if order ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error_message'] = "Invalid order ID.";
    redirect('orders.php');
    exit();
}

$order_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Check if order exists and belongs to the user
global $conn;
$query = "SELECT * FROM orders WHERE id = $order_id AND user_id = $user_id";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    $_SESSION['error_message'] = "Order not found or you don't have permission to cancel it.";
    redirect('orders.php');
    exit();
}

$order = mysqli_fetch_assoc($result);

// Check if order can be cancelled (only pending orders can be cancelled)
if ($order['order_status'] != 'pending') {
    $_SESSION['error_message'] = "Only pending orders can be cancelled.";
    redirect('order_details.php?id=' . $order_id);
    exit();
}

// Update order status to cancelled
$query = "UPDATE orders SET order_status = 'cancelled', updated_at = NOW() WHERE id = $order_id";
$result = mysqli_query($conn, $query);

if ($result) {
    // Get order items
    $query = "SELECT * FROM order_items WHERE order_id = $order_id";
    $result = mysqli_query($conn, $query);
    
    // Update product stock
    while ($item = mysqli_fetch_assoc($result)) {
        $product_id = $item['product_id'];
        $quantity = $item['quantity'];
        
        // Increase product stock
        $query = "UPDATE products SET stock = stock + $quantity WHERE id = $product_id";
        mysqli_query($conn, $query);
    }
    
    // Log the cancellation
    $log_query = "INSERT INTO order_logs (order_id, status, notes, created_at) 
                 VALUES ($order_id, 'cancelled', 'Order cancelled by customer', NOW())";
    mysqli_query($conn, $log_query);
    
    $_SESSION['success_message'] = "Your order has been cancelled successfully.";
} else {
    $_SESSION['error_message'] = "There was a problem cancelling your order. Please try again.";
}

redirect('order_details.php?id=' . $order_id);
?> 