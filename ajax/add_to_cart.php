<?php
/**
 * Add to Cart AJAX Handler
 * Demonstrates using the Database class for OOP database operations
 * 
 * This handler uses the new PDO-based Database class for improved
 * security and consistency with prepared statements
 */

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/error.log');

// Include configuration and Database class
require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/classes/Database.php';

header('Content-Type: application/json');

// Get POST data
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    jsonResponse(false, 'Invalid request data');
}

// Check if user is logged in
if (!isLoggedIn()) {
    echo json_encode([
        'success' => false,
        'message' => 'Please login to add items to cart',
        'require_login' => true
    ]);
    exit;
}

$productName = isset($input['name']) ? trim($input['name']) : '';
$productPrice = isset($input['price']) ? floatval($input['price']) : 0;
$productCategory = isset($input['category']) ? trim($input['category']) : '';
$quantity = isset($input['quantity']) ? intval($input['quantity']) : 1;

// Validate input
if (empty($productName) || $productPrice <= 0 || $quantity <= 0) {
    jsonResponse(false, 'Invalid product data');
}

try {
    // Initialize database using OOP class
    $db = new Database();
    
    // Get session ID and user ID
    $sessionId = $_SESSION['cart_session_id'];
    $userId = getCurrentUserId();
    
    // Get product_id from products table
    $product = $db->fetchOne(
        "SELECT product_id FROM products WHERE name = ? LIMIT 1",
        [$productName]
    );
    
    if (!$product) {
        jsonResponse(false, 'Product not found in database. Please make sure the database has products.');
    }
    
    $productId = $product['product_id'];
    
    // Check if product already exists in cart for this session
    $existingItem = $db->fetchOne(
        "SELECT cart_id, quantity FROM cart WHERE session_id = ? AND product_id = ?",
        [$sessionId, $productId]
    );
    
    if ($existingItem) {
        // Update quantity
        $newQuantity = $existingItem['quantity'] + $quantity;
        $db->query(
            "UPDATE cart SET quantity = ?, updated_at = CURRENT_TIMESTAMP WHERE cart_id = ?",
            [$newQuantity, $existingItem['cart_id']]
        );
        $message = 'Cart updated successfully';
    } else {
        // Insert new item
        $db->query(
            "INSERT INTO cart (user_id, session_id, product_id, product_name, product_price, product_category, quantity) VALUES (?, ?, ?, ?, ?, ?, ?)",
            [$userId, $sessionId, $productId, $productName, $productPrice, $productCategory, $quantity]
        );
        $message = 'Item added to cart';
    }
    
    // Get updated cart count
    $cartCount = $db->fetchColumn(
        "SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE session_id = ?",
        [$sessionId]
    );
    
    echo json_encode([
        'success' => true,
        'message' => $message,
        'cart_count' => (int)$cartCount
    ]);
    
} catch (Exception $e) {
    error_log("Add to cart error: " . $e->getMessage());
    jsonResponse(false, 'Error: ' . $e->getMessage());
}
?>
