<?php
// Start session
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - LOTM Trading Cards</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
</head>
<body>
    <!-- Animated Gray Fog Background -->
    <div class="fog-container">
        <div class="fog fog-1"></div>
        <div class="fog fog-2"></div>
        <div class="fog fog-3"></div>
    </div>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">LOTM Trading Cards</h1>
            <ul class="nav-menu">
                <li><a href="index.html">Home</a></li>
                <li><a href="index.html#collection">Collection</a></li>
                <li><a href="cart.php">Cart (<span id="cart-count">0</span>)</a></li>
            </ul>
        </div>
    </nav>

    <!-- Cart Section -->
    <section class="cart-section">
        <h1 class="cart-title">Your Shopping Cart</h1>
        
        <div class="cart-container">
            <!-- Cart Items Container -->
            <div class="cart-items" id="cartItems">
                <!-- Cart items will be loaded here by JavaScript -->
            </div>

            <!-- Cart Summary -->
            <div class="cart-summary">
                <h2>Order Summary</h2>
                <div class="summary-row">
                    <span>Subtotal:</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="summary-row">
                    <span>Shipping:</span>
                    <span>$5.00</span>
                </div>
                <div class="summary-row">
                    <span>Tax (10%):</span>
                    <span id="tax">$0.00</span>
                </div>
                <hr class="summary-divider">
                <div class="summary-row total-row">
                    <span>Total:</span>
                    <span id="total">$0.00</span>
                </div>
                <button class="checkout-btn" onclick="checkout()">Proceed to Checkout</button>
            </div>
        </div>

        <!-- Empty Cart Message -->
        <div class="empty-cart" id="emptyCart" style="display: none;">
            <h2>Your cart is empty!</h2>
            <p>Add some amazing LOTM cards to your collection.</p>
            <a href="index.html" class="continue-shopping-btn">Continue Shopping</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; 2024 LOTM Trading Cards. All Rights Reserved.</p>
    </footer>

    <script src="js/cart.js"></script>
    <script src="js/cart-display.js"></script>
</body>
</html>