<?php
/**
 * Dashboard Page - Protected User Dashboard
 * Demonstrates session protection - only accessible to logged-in users
 * Uses session_check.php to protect the page
 */

require_once 'config.php';
require_once 'includes/session_check.php'; // This protects the page

// Set page title for header
$pageTitle = 'Dashboard';

// Get user information from session
$userId = getCurrentUserId();
$userName = getCurrentUserName();
$firstName = $_SESSION['first_name'] ?? '';

// Initialize database
try {
    $db = new Database();
    
    // Get user's cart count
    $cartCount = $db->fetchColumn(
        "SELECT COALESCE(SUM(quantity), 0) FROM cart WHERE user_id = ?",
        [$userId]
    );
    
    // Get user's order count
    $orderCount = $db->fetchColumn(
        "SELECT COUNT(*) FROM orders WHERE user_id = ?",
        [$userId]
    );
    
    // Get user's total spent
    $totalSpent = $db->fetchColumn(
        "SELECT COALESCE(SUM(total_amount), 0) FROM orders WHERE user_id = ? AND order_status != 'cancelled'",
        [$userId]
    );
    
    // Get recent orders
    $recentOrders = $db->fetchAll(
        "SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC LIMIT 5",
        [$userId]
    );
    
    // Get cart items
    $cartItems = $db->fetchAll(
        "SELECT * FROM cart WHERE user_id = ? ORDER BY added_at DESC LIMIT 5",
        [$userId]
    );
    
} catch (Exception $e) {
    $cartCount = 0;
    $orderCount = 0;
    $totalSpent = 0;
    $recentOrders = [];
    $cartItems = [];
}
?>
<?php require 'includes/header.php'; ?>

<div class="pt-24 pb-12 min-h-screen bg-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Welcome Section -->
        <div class="bg-gradient-to-r from-blue-600 to-blue-800 rounded-2xl shadow-xl p-8 mb-8 animate-fadeInUp">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Welcome back, <?php echo htmlspecialchars($firstName); ?>! 👋
                    </h1>
                    <p class="text-blue-100">
                        Here's what's happening with your account today.
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <a href="products.php" class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-semibold rounded-lg hover:bg-blue-50 transition-all">
                        <i class="bi bi-bag-plus mr-2"></i> Shop Now
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp delay-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Cart Items</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $cartCount; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-cart3 text-2xl text-blue-600"></i>
                    </div>
                </div>
                <a href="cart.php" class="mt-4 inline-block text-blue-600 hover:text-blue-800 text-sm font-medium">
                    View Cart →
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Orders</p>
                        <p class="text-3xl font-bold text-gray-900"><?php echo $orderCount; ?></p>
                    </div>
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-box-seam text-2xl text-green-600"></i>
                    </div>
                </div>
                <a href="order.php" class="mt-4 inline-block text-green-600 hover:text-green-800 text-sm font-medium">
                    View Orders →
                </a>
            </div>

            <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp delay-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total Spent</p>
                        <p class="text-3xl font-bold text-gray-900">$<?php echo number_format($totalSpent, 2); ?></p>
                    </div>
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="bi bi-wallet2 text-2xl text-purple-600"></i>
                    </div>
                </div>
                <span class="mt-4 inline-block text-gray-500 text-sm">Lifetime purchases</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp delay-400">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Recent Orders</h2>
                    <a href="order.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View All</a>
                </div>
                
                <?php if (empty($recentOrders)): ?>
                    <div class="text-center py-8">
                        <i class="bi bi-box-seam text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">No orders yet</p>
                        <a href="products.php" class="mt-3 inline-block text-blue-600 hover:text-blue-800 font-medium">Start Shopping</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($recentOrders as $order): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div>
                                    <p class="font-medium text-gray-900">Order #<?php echo $order['order_id']; ?></p>
                                    <p class="text-sm text-gray-500"><?php echo date('M d, Y', strtotime($order['order_date'])); ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="font-semibold text-gray-900">$<?php echo number_format($order['total_amount'], 2); ?></p>
                                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                        <?php echo match($order['order_status']) {
                                            'completed' => 'bg-green-100 text-green-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'cancelled' => 'bg-red-100 text-red-800',
                                            default => 'bg-yellow-100 text-yellow-800'
                                        }; ?>">
                                        <?php echo ucfirst($order['order_status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Cart Preview -->
            <div class="bg-white rounded-xl shadow-lg p-6 animate-fadeInUp delay-500">
                <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-900">Your Cart</h2>
                    <a href="cart.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium">View Cart</a>
                </div>
                
                <?php if (empty($cartItems)): ?>
                    <div class="text-center py-8">
                        <i class="bi bi-cart text-4xl text-gray-300 mb-3"></i>
                        <p class="text-gray-500">Your cart is empty</p>
                        <a href="products.php" class="mt-3 inline-block text-blue-600 hover:text-blue-800 font-medium">Browse Products</a>
                    </div>
                <?php else: ?>
                    <div class="space-y-4">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3">
                                    <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <i class="bi bi-box text-gray-500"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900"><?php echo htmlspecialchars($item['product_name']); ?></p>
                                        <p class="text-sm text-gray-500">Qty: <?php echo $item['quantity']; ?></p>
                                    </div>
                                </div>
                                <p class="font-semibold text-gray-900">$<?php echo number_format($item['product_price'] * $item['quantity'], 2); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="mt-6">
                        <a href="cart.php" class="w-full inline-flex items-center justify-center px-6 py-3 bg-blue-600 text-white font-semibold rounded-lg hover:bg-blue-700 transition-all">
                            <i class="bi bi-cart-check mr-2"></i> Proceed to Checkout
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="mt-8 bg-white rounded-xl shadow-lg p-6 animate-fadeInUp">
            <h2 class="text-xl font-bold text-gray-900 mb-6">Quick Links</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="products.php" class="flex flex-col items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                    <i class="bi bi-grid text-2xl text-blue-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Products</span>
                </a>
                <a href="cart.php" class="flex flex-col items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                    <i class="bi bi-cart3 text-2xl text-green-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">My Cart</span>
                </a>
                <a href="order.php" class="flex flex-col items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                    <i class="bi bi-box-seam text-2xl text-purple-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Orders</span>
                </a>
                <a href="contact.php" class="flex flex-col items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                    <i class="bi bi-headset text-2xl text-orange-600 mb-2"></i>
                    <span class="text-sm font-medium text-gray-700">Support</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php require 'includes/footer.php'; ?>
