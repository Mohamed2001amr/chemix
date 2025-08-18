<?php
session_start();
require_once 'includes/functions.php';

// Set content type to JSON
header('Content-Type: application/json');

// Check if the request is POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit();
}

// Get action
$action = isset($_POST['action']) ? $_POST['action'] : '';

// Initialize cart if it doesn't exist
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Handle different actions
switch ($action) {
    case 'add':
        addToCart();
        break;
    case 'update':
        updateCart();
        break;
    case 'remove':
        removeFromCart();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
        exit();
}

// Function to add product to cart
function addToCart() {
    // Get product details from POST
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Validate inputs
    if ($product_id <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID or quantity']);
        exit();
    }
    
    // Get product from database
    $product = get_product_by_id($product_id);
    
    // Check if product exists
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }
    
    // Check if product has stock
    if ($product['stock_quantity'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
        exit();
    }
    
    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            // Update quantity
            $item['quantity'] += $quantity;
            $found = true;
            break;
        }
    }
    
    // Add new product to cart if not found
    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $product_id,
            'name' => $product['name'],
            'price' => $product['price'],
            'quantity' => $quantity,
            'image' => $product['image_url']
        ];
    }
    
    // Get cart summary
    $cart_summary = get_cart_summary();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Product added to cart',
        'cart_count' => $cart_summary['total_items'],
        'total' => $cart_summary['total_price']
    ]);
    exit();
}

// Function to update cart quantity
function updateCart() {
    // Get product details from POST
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Validate inputs
    if ($product_id <= 0 || $quantity <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID or quantity']);
        exit();
    }
    
    // Get product from database
    $product = get_product_by_id($product_id);
    
    // Check if product exists
    if (!$product) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit();
    }
    
    // Check if product has stock
    if ($product['stock_quantity'] < $quantity) {
        echo json_encode(['success' => false, 'message' => 'Not enough stock available']);
        exit();
    }
    
    // Update quantity
    $subtotal = 0;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $product_id) {
            $item['quantity'] = $quantity;
            $subtotal = $item['price'] * $quantity;
            break;
        }
    }
    
    // Get cart summary
    $cart_summary = get_cart_summary();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Cart updated',
        'subtotal' => $subtotal,
        'total' => $cart_summary['total_price'],
        'cart_count' => $cart_summary['total_items']
    ]);
    exit();
}

// Function to remove product from cart
function removeFromCart() {
    // Get product ID from POST
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    
    // Validate input
    if ($product_id <= 0) {
        echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
        exit();
    }
    
    // Remove product from cart
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $product_id) {
            unset($_SESSION['cart'][$key]);
            // Reindex array
            $_SESSION['cart'] = array_values($_SESSION['cart']);
            break;
        }
    }
    
    // Get cart summary
    $cart_summary = get_cart_summary();
    
    echo json_encode([
        'success' => true, 
        'message' => 'Product removed from cart',
        'total' => $cart_summary['total_price'],
        'cart_count' => $cart_summary['total_items']
    ]);
    exit();
} 