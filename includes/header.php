<?php
/**
 * Header Component - Reusable header with navigation
 * This file should be included at the top of every page
 * 
 * Usage: <?php require 'includes/header.php'; ?>
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$userName = $isLoggedIn ? htmlspecialchars($_SESSION['first_name']) : '';
$userFullName = $isLoggedIn ? htmlspecialchars($_SESSION['user_name']) : '';

// Get current page for active nav highlighting
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - Octagon' : 'Octagon - Tech & Lifestyle'; ?></title>
    <link rel="icon" href="img/icon.png" type="image/x-icon" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <?php if (isset($extraStyles)): ?>
        <?php echo $extraStyles; ?>
    <?php endif; ?>
    <style>
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideInLeft {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes slideInRight {
            from { opacity: 0; transform: translateX(30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; opacity: 0; }
        .animate-fadeIn { animation: fadeIn 0.8s ease-out forwards; opacity: 0; }
        .animate-slideInLeft { animation: slideInLeft 0.8s ease-out forwards; opacity: 0; }
        .animate-slideInRight { animation: slideInRight 0.8s ease-out forwards; opacity: 0; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
        .delay-300 { animation-delay: 0.3s; }
        .delay-400 { animation-delay: 0.4s; }
        .delay-500 { animation-delay: 0.5s; }
        .delay-700 { animation-delay: 0.7s; }
        .delay-1000 { animation-delay: 1s; }
    </style>
</head>
<body class="overflow-x-hidden">

<!-- NAVBAR -->
<nav>
    <header class="fixed inset-x-0 top-0 z-30 mx-auto w-full max-w-screen-md border border-gray-100 bg-white/80 py-3 shadow backdrop-blur-lg md:top-6 md:rounded-3xl lg:max-w-screen-lg transition-all duration-300">
        <div class="px-4">
            <div class="flex items-center justify-between">
                <div class="flex shrink-0">
                    <a href="index.php" class="flex items-center space-x-2 hover:scale-105 transition-transform duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="h-7 w-7 text-blue-600 animate-pulse">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7.86 2h8.28l5.86 5.86v8.28L16.14 22H7.86L2 16.14V7.86L7.86 2z" />
                        </svg>
                        <span class="text-lg font-semibold text-gray-900">Octagon</span>
                    </a>
                </div>

                <div class="hidden md:flex md:items-center md:justify-center md:gap-5">
                    <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'index.php' ? 'bg-gray-100' : ''; ?>" href="index.php">Home</a>
                    <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'products.php' ? 'bg-gray-100' : ''; ?>" href="products.php">Products</a>
                    <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'about.php' ? 'bg-gray-100' : ''; ?>" href="about.php">About</a>
                    <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'contact.php' ? 'bg-gray-100' : ''; ?>" href="contact.php">Contact</a>
                    <?php if ($isLoggedIn): ?>
                        <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'cart.php' ? 'bg-gray-100' : ''; ?>" href="cart.php">🛒 Cart</a>
                        <a class="inline-block rounded-lg px-2 py-1 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200 <?php echo $currentPage === 'dashboard.php' ? 'bg-gray-100' : ''; ?>" href="dashboard.php">📊 Dashboard</a>
                    <?php endif; ?>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <?php if ($isLoggedIn): ?>
                        <!-- Logged In User Profile -->
                        <div class="relative">
                            <button type="button" id="userMenuBtn" class="inline-flex items-center justify-center gap-2 rounded-xl bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 transition-all hover:bg-gray-50 cursor-pointer">
                                <img src="img/user.png" alt="User" class="w-5 h-5 rounded-full object-cover">
                                <span class="hidden sm:inline"><?php echo $userName; ?></span>
                                <svg class="w-4 h-4 transition-transform duration-200" id="dropdownArrow" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div id="userDropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg ring-1 ring-gray-200 py-1 z-50">
                                <a href="dashboard.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all">
                                    <i class="bi bi-speedometer2 mr-2"></i> Dashboard
                                </a>
                                <a href="cart.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all">
                                    <i class="bi bi-cart3 mr-2"></i> My Cart
                                </a>
                                <a href="order.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-all">
                                    <i class="bi bi-box-seam mr-2"></i> My Orders
                                </a>
                                <hr class="my-1 border-gray-200">
                                <a href="logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-all">
                                    <i class="bi bi-box-arrow-right mr-2"></i> Logout
                                </a>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- Not Logged In -->
                        <a href="signup.php" class="hidden items-center justify-center rounded-xl bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 transition-all hover:bg-gray-50 sm:inline-flex cursor-pointer">
                            Sign up
                        </a>
                        <a href="login.php" class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-blue-500 transition-all cursor-pointer">
                            Login
                        </a>
                    <?php endif; ?>

                    <button id="mobileMenuBtn" type="button" class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-all">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden mt-4 pb-2">
                <div class="flex flex-col space-y-2">
                    <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="index.php">Home</a>
                    <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="products.php">Products</a>
                    <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="about.php">About</a>
                    <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="contact.php">Contact</a>
                    <?php if ($isLoggedIn): ?>
                        <hr class="border-gray-200">
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="dashboard.php">📊 Dashboard</a>
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="cart.php">🛒 Cart</a>
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="order.php">📦 Orders</a>
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 transition-all duration-200" href="logout.php">Logout</a>
                    <?php else: ?>
                        <hr class="border-gray-200">
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-gray-900 hover:bg-gray-100 transition-all duration-200" href="login.php">Login</a>
                        <a class="block rounded-lg px-3 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50 transition-all duration-200" href="signup.php">Sign Up</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
</nav>
