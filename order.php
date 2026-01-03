<?php
/**
 * Orders Page - Protected page (requires login)
 * Demonstrates session protection with session_check.php
 */

require_once 'config.php';
require_once 'includes/session_check.php'; // This protects the page

// Set page title for header
$pageTitle = 'Orders';
?>
<?php require 'includes/header.php'; ?>

  <!-- ORDERS SECTION -->
  <section class="pt-24 pb-12">
    <div class="p-4 mx-auto lg:max-w-screen-xl">
      <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 animate-fadeInUp">
        <div class="animate-slideInLeft">
          <h1 class="text-3xl font-bold text-gray-900 mb-2">My Orders</h1>
          <p class="text-gray-600">View and track your order history</p>
        </div>
        <button
          id="openCartBtn"
          class="px-6 py-2.5 rounded-full cursor-pointer text-white text-sm tracking-wider font-medium border border-gray-800 outline-0 bg-gray-900 hover:bg-gray-700 active:bg-gray-800 transition-all duration-300 focus:outline-none flex items-center gap-2 w-fit animate-fadeInUp delay-100"
        >
          <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
          </svg>
          <span class="relative">
            My Cart
            <span class="absolute -top-3 -right-5 flex h-5 w-5 items-center justify-center rounded-full bg-red-500 text-[10px] font-bold text-white transition-transform duration-300" id="cartBadge">0</span>
          </span>
        </button>
      </div>

      <div id="ordersContainer" class="animate-fadeInUp delay-200">
        <div class="text-center py-16">
          <div class="inline-block animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div>
          <p class="text-gray-500 mt-4">Loading orders...</p>
        </div>
      </div>
    </div>
  </section>

  <script src="./js/cartajax.js?v=2"></script>
  <script src="./js/cartmodal.js?v=2"></script>
  <script src="./js/checkoutmodal.js?v=2"></script>
  <script src="./js/mobilemenu.js"></script>
  <script src="./js/orderdisplay.js"></script>
  <script>
    $(document).ready(function() {
      insertCartModal();
      
      // Update cart badge count using AJAX (session/user based)
      function updateCartBadge() {
        if (typeof window.CartAjax !== 'undefined') {
          window.CartAjax.updateCartBadge();
        }
      }
      
      // Initial update
      updateCartBadge();
      
      $('#cartModal').on('hidden', updateCartBadge);
    });
  </script>

<?php require 'includes/footer.php'; ?>