<?php
/**
 * Cart Page - Protected Shopping Cart
 * Demonstrates session protection - only accessible to logged-in users
 * Uses session_check.php to protect the page
 */

require_once 'config.php';
require_once 'includes/session_check.php'; // This protects the page

// Set page title for header
$pageTitle = 'Shopping Cart';

// Get user information from session
$userId = getCurrentUserId();
$sessionId = $_SESSION['cart_session_id'];

// Initialize database and get cart items
try {
    $db = new Database();
    
    // Get cart items for the user
    $cartItems = $db->fetchAll(
        "SELECT c.*, p.image_url, p.stock_quantity 
         FROM cart c 
         LEFT JOIN products p ON c.product_id = p.product_id 
         WHERE c.user_id = ? 
         ORDER BY c.added_at DESC",
        [$userId]
    );
    
    // Calculate totals
    $subtotal = 0;
    foreach ($cartItems as $item) {
        $subtotal += $item['product_price'] * $item['quantity'];
    }
    
    $shipping = $subtotal > 50 ? 0 : 5.99;
    $tax = $subtotal * 0.12; // 12% tax
    $total = $subtotal + $shipping + $tax;
    
} catch (Exception $e) {
    $cartItems = [];
    $subtotal = 0;
    $shipping = 0;
    $tax = 0;
    $total = 0;
}
?>
<?php require 'includes/header.php'; ?>

<div class="pt-24 pb-12 min-h-screen bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Page Header -->
        <div class="mb-8 animate-fadeInUp">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Shopping Cart</h1>
            <p class="text-gray-600">Review and manage your cart items before checkout.</p>
        </div>

        <?php if (empty($cartItems)): ?>
            <!-- Empty Cart -->
            <div class="bg-white rounded-2xl shadow-lg p-12 text-center animate-fadeInUp">
                <div class="max-w-md mx-auto">
                    <i class="bi bi-cart-x text-6xl text-gray-300 mb-4"></i>
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Your cart is empty</h2>
                    <p class="text-gray-500 mb-6">Looks like you haven't added any items to your cart yet.</p>
                    <a href="products.php" class="inline-flex items-center px-8 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all">
                        <i class="bi bi-bag-plus mr-2"></i> Start Shopping
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2 space-y-4">
                    <?php foreach ($cartItems as $index => $item): ?>
                        <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp" style="animation-delay: <?php echo $index * 0.1; ?>s" id="cart-item-<?php echo $item['cart_id']; ?>">
                            <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                                <!-- Product Image -->
                                <div class="w-24 h-24 bg-gray-100 rounded-lg flex-shrink-0 flex items-center justify-center overflow-hidden">
                                    <?php if ($item['image_url']): ?>
                                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['product_name']); ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <i class="bi bi-box text-3xl text-gray-400"></i>
                                    <?php endif; ?>
                                </div>

                                <!-- Product Details -->
                                <div class="flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900"><?php echo htmlspecialchars($item['product_name']); ?></h3>
                                    <p class="text-sm text-gray-500"><?php echo htmlspecialchars($item['product_category']); ?></p>
                                    <p class="text-lg font-bold text-blue-600 mt-1">$<?php echo number_format($item['product_price'], 2); ?></p>
                                </div>

                                <!-- Quantity Controls -->
                                <div class="flex items-center gap-3">
                                    <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, -1)" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                                        <i class="bi bi-dash"></i>
                                    </button>
                                    <span class="w-12 text-center font-semibold" id="qty-<?php echo $item['cart_id']; ?>"><?php echo $item['quantity']; ?></span>
                                    <button onclick="updateQuantity(<?php echo $item['cart_id']; ?>, 1)" class="w-8 h-8 flex items-center justify-center bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                                        <i class="bi bi-plus"></i>
                                    </button>
                                </div>

                                <!-- Item Total -->
                                <div class="text-right">
                                    <p class="text-lg font-bold text-gray-900" id="total-<?php echo $item['cart_id']; ?>">
                                        $<?php echo number_format($item['product_price'] * $item['quantity'], 2); ?>
                                    </p>
                                    <button onclick="removeItem(<?php echo $item['cart_id']; ?>)" class="text-red-500 hover:text-red-700 text-sm mt-1 transition-all">
                                        <i class="bi bi-trash"></i> Remove
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl shadow-lg p-6 sticky top-28 animate-fadeInUp delay-300">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>
                        
                        <div class="space-y-4 mb-6">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span id="summary-subtotal">$<?php echo number_format($subtotal, 2); ?></span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Shipping</span>
                                <span id="summary-shipping">
                                    <?php echo $shipping == 0 ? '<span class="text-green-600">FREE</span>' : '$' . number_format($shipping, 2); ?>
                                </span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Tax (12%)</span>
                                <span id="summary-tax">$<?php echo number_format($tax, 2); ?></span>
                            </div>
                            <hr class="border-gray-200">
                            <div class="flex justify-between text-xl font-bold text-gray-900">
                                <span>Total</span>
                                <span id="summary-total">$<?php echo number_format($total, 2); ?></span>
                            </div>
                        </div>

                        <?php if ($subtotal < 50): ?>
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                                <p class="text-sm text-blue-700">
                                    <i class="bi bi-info-circle mr-1"></i>
                                    Add $<?php echo number_format(50 - $subtotal, 2); ?> more for FREE shipping!
                                </p>
                            </div>
                        <?php endif; ?>

                        <button onclick="proceedToCheckout()" class="w-full py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all mb-3">
                            <i class="bi bi-lock mr-2"></i> Proceed to Checkout
                        </button>
                        
                        <a href="products.php" class="w-full block text-center py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-all">
                            Continue Shopping
                        </a>

                        <!-- Security Badge -->
                        <div class="mt-6 flex items-center justify-center gap-2 text-sm text-gray-500">
                            <i class="bi bi-shield-check text-green-500"></i>
                            <span>Secure checkout with SSL encryption</span>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Update cart item quantity
function updateQuantity(cartId, change) {
    const qtyElement = document.getElementById('qty-' + cartId);
    let currentQty = parseInt(qtyElement.textContent);
    let newQty = currentQty + change;
    
    if (newQty < 1) {
        removeItem(cartId);
        return;
    }
    
    fetch('ajax/updatecart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cart_id: cartId,
            quantity: newQty
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload(); // Reload to update totals
        } else {
            alert(data.message || 'Failed to update quantity');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

// Remove item from cart
function removeItem(cartId) {
    if (!confirm('Are you sure you want to remove this item?')) {
        return;
    }
    
    fetch('ajax/removecart.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            cart_id: cartId
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            document.getElementById('cart-item-' + cartId).remove();
            location.reload(); // Reload to update totals
        } else {
            alert(data.message || 'Failed to remove item');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred');
    });
}

// Proceed to checkout
function proceedToCheckout() {
    window.location.href = 'order.php';
}
</script>

<?php require 'includes/footer.php'; ?>
