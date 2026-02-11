<?php
session_start();

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: ../STUCTURE/index.html");
    exit();
}

// Get user data from session
$email = $_SESSION['user_email'];
$profile_picture = $_SESSION['profile_picture'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ScLR FoOd HuB</title>
<link rel="stylesheet" href="../DESIGN/userDB.css">
</head>
<body>

<!-- HEADER -->
<header class="header">
   <!-- <div class="profile-section">
        <div class="profile-pic-container">
            <img id="profile-pic" src="https://via.placeholder.com/40">
            <input type="file" id="profile-upload" hidden>
        </div>
        <span id="user-email">user@example.com</span>
    </div> -->
    <div class="profile-section">
    <div class="profile-pic-container">
        <!-- Display user profile picture from session -->
        <img id="profile-pic" src="<?php echo htmlspecialchars($profile_picture); ?>" alt="Profile Picture">
        <input type="file" id="profile-upload" hidden>
    </div>
    <!-- Display user email from session -->
    <span id="user-email"><?php echo htmlspecialchars($email); ?></span>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
    <h1 class="brand">ScLR FoOd HuB</h1>

    <button id="cart-btn" class="cart-btn">
        🛒 <span id="cart-count">0</span>
    </button>
</header>
    <h2 class="h2">Our Full Menu</h2>
<!-- PRODUCTS -->
<section class="products">

    <div class="product-card">
        <img src="../images/ourMenuImages/mn6.jpeg">
        <h3>Grilled Steak</h3>
        <p>$12.99</p>
        <button class="add-to-cart"
            data-name="Grilled Steak"
            data-price="12.99"
            data-image="../images/ourMenuImages/mn6.jpeg">
            Add to Cart
        </button>
    </div>

    <div class="product-card">
        <img src="https://images.unsplash.com/photo-1550547660-d9450f859349?w=400">
        <h3>Burger</h3>
        <p>$9.99</p>
        <button class="add-to-cart"
            data-name="Burger"
            data-price="9.99"
            data-image="https://images.unsplash.com/photo-1550547660-d9450f859349?w=400">
            Add to Cart
        </button>
    </div>
     <div class="product-card">
        <img src="../images/ourMenuImages/mn1.jpg">
        <h3>Chicken Tacos</h3>
        <p>$12.99</p>
        <button class="add-to-cart"
            data-name="Chicken Tacos"
            data-price="12.99"
            data-image="../images/ourMenuImages/mn1.jpg">
            Add to Cart
        </button>
    </div>

    <div class="product-card">
        <img src="../images/ourMenuImages/mn16.jpeg">
        <h3>Sweet Potato Fries</h3>
        <p>$9.99</p>
        <button class="add-to-cart"
            data-name="Sweet Potato Fries"
            data-price="9.99"
            data-image="../images/ourMenuImages/mn16.jpeg">
            Add to Cart
        </button>
    </div>
     <div class="product-card">
        <img src="../images/ourMenuImages/mn17.jpeg">
        <h3>BBQ Chicken Pizza</h3>
        <p>$12.99</p>
        <button class="add-to-cart"
            data-name="BBQ Chicken Pizza"
            data-price="12.99"
            data-image="../images/ourMenuImages/mn17.jpeg">
            Add to Cart
        </button>
    </div>

    <div class="product-card">
        <img src="../images/ourMenuImages/mn18.jpeg">
        <h3>Bacon Burger</h3>
        <p>$9.99</p>
        <button class="add-to-cart"
            data-name="Bacon Burger"
            data-price="9.99"
            data-image="../images/ourMenuImages/mn18.jpeg">
            Add to Cart
        </button>
    </div>
     <div class="product-card">
        <img src="../images/ourMenuImages/mn1.jpg">
        <h3>Margherita Pizza</h3>
        <p>$12.99</p>
        <button class="add-to-cart"
            data-name="Margherita Pizza"
            data-price="12.99"
            data-image="../images/ourMenuImages/mn1.jpg">
            Add to Cart
        </button>
    </div>

    <div class="product-card">
        <img src="../images/ourMenuImages/mn3.jpg">
        <h3>Spaghetti Carbonara</h3>
        <p>$9.99</p>
        <button class="add-to-cart"
            data-name="Spaghetti Carbonara"
            data-price="9.99"
            data-image="../images/ourMenuImages/mn3.jpg">
            Add to Cart
        </button>
    </div>

</section>

<!-- CART OVERLAY -->
<div id="cart-overlay"></div>

<!-- SLIDING CART -->
<div id="cart-panel" class="cart-panel">
    <div class="cart-header">
        <h2>Your Cart</h2>
        <span id="close-cart">&times;</span>
    </div>

    <div id="cart-items" class="cart-items"></div>

    <div id="empty-cart" class="empty-cart">
        Nothing in cart
    </div>

    <div class="cart-footer">
        <h3>Total: $<span id="cart-total">0.00</span></h3>
        <button id="order-btn" class="order-btn">Order Now</button>
    </div>
</div>

<!-- PAYMENT MODAL -->
<div id="payment-modal" class="payment-modal">
    <div class="payment-content">
        <span id="close-payment">&times;</span>
        <h2>Secure Checkout</h2>

        <div class="payment-methods">
            <button class="method active" data-method="card">💳 Card</button>
            <button class="method" data-method="paypal">🅿 PayPal</button>
        </div>

        <form id="payment-form">
            <input type="text" placeholder="Cardholder Name" required>
            <input type="text" placeholder="Card Number" maxlength="16" required>
            
            <div class="row">
                <input type="text" placeholder="MM/YY" maxlength="5" required>
                <input type="text" placeholder="CVV" maxlength="3" required>
            </div>

            <button type="submit" class="pay-btn">
                Pay $<span id="payment-amount">0.00</span>
            </button>
        </form>

        <div id="payment-success" class="payment-success">
            ✅ Payment Successful! <br>
            Your order has been placed.
        </div>
    </div>
</div>


<footer class="footer">
    © 2026 ScLR FoOd HuB. All Rights Reserved.
</footer>

<script src="../FUCTIONALITY/userDB.JS"></script>
</body>
</html>
