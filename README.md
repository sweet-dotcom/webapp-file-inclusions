# Octagon E-Commerce Web Application

A full-featured e-commerce web application built with PHP, MySQL, Tailwind CSS, and jQuery. This project demonstrates core web development concepts including **Sessions**, **File Inclusions**, **Database Operations**, and modern frontend technologies.

## 🎯 Features

- **User Authentication**: Secure login/signup with password hashing
- **Session Management**: Protected pages accessible only to authenticated users
- **Product Catalog**: Browse products with details, pricing, and stock information
- **Shopping Cart**: Add/remove items with AJAX (no page reload)
- **Responsive Design**: Mobile-friendly interface using Tailwind CSS
- **File Inclusions**: Reusable header and footer components
- **Database Class**: OOP-based MySQL database operations using PDO
- **Security**: Password hashing, prepared statements, input sanitization

## 📁 Project Structure

```
octagon/
├── ajax/                     # AJAX request handlers
│   ├── addcart.php          # Add items to cart
│   ├── add_to_cart.php      # Add items (using Database class)
│   ├── cartcount.php        # Get cart count
│   ├── cartitems.php        # Get cart items
│   ├── config.php           # Database configuration (legacy)
│   ├── login.php            # User login handler
│   ├── logout.php           # User logout handler
│   ├── register.php         # User registration handler
│   ├── removecart.php       # Remove cart items
│   └── updatecart.php       # Update cart quantities
├── classes/                  # PHP Classes
│   └── Database.php         # Database connection & operations (PDO)
├── includes/                 # Reusable components
│   ├── header.php           # Navigation & HTML head
│   ├── footer.php           # Footer & scripts
│   └── session_check.php    # Session validation
├── components/               # Legacy components
│   ├── navbar.php           # Navigation component
│   ├── footer.php           # Footer component
│   └── session.php          # Session check
├── css/                      # Stylesheets
├── js/                       # JavaScript files
├── img/                      # Images
├── index.php                 # Homepage (public)
├── products.php              # Product listing (public)
├── about.php                 # About page (public)
├── contact.php               # Contact page (public)
├── login.php                 # User login (public)
├── signup.php                # User registration (public)
├── dashboard.php             # User dashboard (protected)
├── cart.php                  # Shopping cart (protected)
├── order.php                 # Order history (protected)
├── logout.php                # Logout handler
└── config.php                # Application configuration
```

## 🚀 Quick Start

### Prerequisites
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx) or local development environment:
  - XAMPP (Windows, Mac, Linux)
  - WAMP (Windows)
  - MAMP (Mac)
  - LAMP (Linux)

### Installation Steps

1. **Move to your web server directory**
   - XAMPP: `C:\xampp\htdocs\octagon` (Windows)
   - WAMP: `C:\wamp64\www\octagon`
   - MAMP: `/Applications/MAMP/htdocs/octagon`

2. **Configure database connection**

   Edit `classes/Database.php` and `config.php`:
   ```php
   private $host = 'localhost';
   private $dbname = 'octagon_db';
   private $username = 'root';
   private $password = '';
   ```

3. **Create the database**
   ```sql
   CREATE DATABASE octagon_db;
   ```

4. **Import the database schema**
   - Open phpMyAdmin at http://localhost/phpmyadmin
   - Select `octagon_db` database
   - Import `../db.sql`

5. **Access the application**
   - Homepage: http://localhost/octagon/index.php
   - Products: http://localhost/octagon/products.php
   - Login: http://localhost/octagon/login.php

## 🎓 Key Concepts Demonstrated

### 1. File Inclusions (`require`/`include`)

Every page uses reusable components:

```php
<?php require 'includes/header.php'; ?>
<!-- Page content -->
<?php require 'includes/footer.php'; ?>
```

**Benefits:**
- Single point of maintenance
- Consistent design across pages
- DRY (Don't Repeat Yourself) principle

### 2. Sessions (`$_SESSION`)

**Creating a session (login.php):**
```php
session_start();
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['firstname'] . ' ' . $user['lastname'];
$_SESSION['logged_in'] = true;
```

**Protecting pages (dashboard.php, cart.php):**
```php
require 'includes/session_check.php'; // Redirects if not logged in
```

**Destroying session (logout.php):**
```php
session_unset();
session_destroy();
```

### 3. Database Class (OOP)

Simple, reusable database operations:

```php
$db = new Database();

// Fetch all records
$products = $db->fetchAll('SELECT * FROM products');

// Fetch single record
$user = $db->fetchOne('SELECT * FROM users WHERE email = ?', [$email]);

// Execute query
$db->query('INSERT INTO cart (user_id, product_id) VALUES (?, ?)', [$userId, $productId]);
```

### 4. AJAX with jQuery

Add items to cart without page reload:

```javascript
$.ajax({
    url: 'ajax/add_to_cart.php',
    method: 'POST',
    data: JSON.stringify({ product_id: productId }),
    contentType: 'application/json',
    success: function(response) {
        // Update page dynamically
    }
});
```

## 🌐 Page Types

### Public Pages (No login required)
- `index.php` - Homepage with featured products
- `products.php` - Full product catalog
- `about.php` - About Octagon
- `contact.php` - Contact form
- `login.php` - User authentication
- `signup.php` - New user registration

### Protected Pages (Login required)
- `dashboard.php` - User dashboard with statistics
- `cart.php` - Shopping cart management
- `order.php` - Order history

These pages use `includes/session_check.php` to ensure only authenticated users can access them.

## 🔒 Security Features

- **Password Hashing**: Using `password_hash()` and `password_verify()`
- **Prepared Statements**: SQL injection prevention via PDO
- **Session Validation**: Unauthorized access prevention
- **Input Sanitization**: XSS prevention with `htmlspecialchars()`
- **Session Timeout**: Automatic logout after 30 minutes of inactivity

## 🗄️ Database Schema

### Tables

**users** - User authentication
- id, first_name, last_name, email, password, created_at

**products** - Product catalog
- id, name, description, price, image_url, stock, created_at

**cart** - Shopping cart items
- id, user_id, session_id, product_id, quantity, created_at

**orders** - Order records
- id, user_id, total_amount, order_status, shipping_address, order_date

**order_items** - Order line items
- id, order_id, product_id, quantity, subtotal

## 📚 Learning Path

### For Students

1. **Explore the code structure**
   - Start with `includes/header.php` and `footer.php`
   - See how they're used in `index.php`

2. **Understand sessions**
   - Read `login.php` to see session creation
   - Read `includes/session_check.php` to see protection
   - Test by trying to access `dashboard.php` without logging in

3. **Study the Database class**
   - Review `classes/Database.php`
   - See how it's used in various pages

4. **Test AJAX functionality**
   - Add items to cart on `products.php`
   - Check `ajax/add_to_cart.php` to see the handler

## 🐛 Troubleshooting

### Database Connection Failed
- Check credentials in `classes/Database.php`
- Ensure MySQL is running
- Verify database name exists

### Session Not Working
- Ensure `session_start()` is called before any output
- Check no spaces before `<?php`

### Page Shows Blank
Enable error display:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

## 📝 License

This project is open source and available for educational purposes.

---

Built with PHP, MySQL, Tailwind CSS, jQuery, and AJAX
