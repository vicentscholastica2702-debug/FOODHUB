<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ScLr FOoD HuB - Home Page</title>
    <link rel="stylesheet" href="../DESIGN/style.css">
</head>
<body>
    <header>
        <div class="container">
            <div class="brand">
                <h1>ScLr FOoD HuB</h1>
            </div>
            <nav>
                <button id="login-btn">Login</button>
                <button id="register-btn">Register</button>
            </nav>
        </div>
    </header>

    <section id="hero">
        <div class="hero-content">
            <h2>ScLr FOoD HuB</h2>
            <p>Delicious Meals Delivered Fresh & Fast</p>
        </div>
        <div class="slider">
            <div class="slides">
                <img src="../images/slides_images/img1.jpeg" alt="Food Image 1">
                <img src="../images/slides_images/img2.jpg" alt="Food Image 2">
                <img src="../images/slides_images/img3.jpg" alt="Food Image 3">
                <img src="../images/slides_images/img4.jpg" alt="Food Image 4">
                <img src="../images/slides_images/img5.jpg" alt="Food Image 5">
                <img src="../images/slides_images/img6.jpg" alt="Food Image 6">
                <img src="../images/slides_images/img7.jpg" alt="Food Image 7">
            </div>
            <button class="prev"><</button>
            <button class="next">></button>
        </div>
    </section>

    <section id="favorites">
        <div class="container">
            <h2>People's Favorites</h2>
            <div class="grid">
                <div class="card">
                    <img src="../images/PeopleFavImages/fav1.jpeg" alt="Pizza">
                    <h3>Margherita Pizza</h3>
                    <p>Classic cheese pizza with fresh basil.</p>
                    <span class="price">Tsh 12.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav2.jpeg" alt="Burger">
                    <h3>Cheese Burger</h3>
                    <p>Juicy burger with melted cheese.</p>
                    <span class="price">$9.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav3.jpeg" alt="Pasta">
                    <h3>Spaghetti Carbonara</h3>
                    <p>Creamy pasta with bacon and eggs.</p>
                    <span class="price">$14.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav4.jpeg" alt="Salad">
                    <h3>Caesar Salad</h3>
                    <p>Fresh greens with Caesar dressing.</p>
                    <span class="price">$8.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav5.jpeg" alt="Sushi">
                    <h3>California Roll</h3>
                    <p>Delicious sushi roll with avocado.</p>
                    <span class="price">$11.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav6.jpeg" alt="Steak">
                    <h3>Grilled Steak</h3>
                    <p>Tender steak grilled to perfection.</p>
                    <span class="price">$19.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav7.jpeg" alt="Tacos">
                    <h3>Beef Tacos</h3>
                    <p>Spicy tacos with fresh toppings.</p>
                    <span class="price">$10.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav8.jpeg" alt="Ice Cream">
                    <h3>Vanilla Ice Cream</h3>
                    <p>Creamy vanilla ice cream scoop.</p>
                    <span class="price">$4.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/PeopleFavImages/fav9.jpeg" alt="Fries">
                    <h3>French Fries</h3>
                    <p>Crispy golden fries.</p>
                    <span class="price">$5.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
            </div>
        </div>
    </section>

    <section id="menu">
        <div class="container">
            <h2>Our Full Menu</h2>
            <div class="grid">
                <!-- Repeat similar cards for 20 items -->
                <div class="card">
                    <img src="../images/ourMenuImages/mn1.jpg" alt="Pizza">
                    <h3>Margherita Pizza</h3>
                    <span class="price">$12.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn2.jpg" alt="Burger">
                    <h3>Cheese Burger</h3>
                    <span class="price">$9.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn3.jpg" alt="Pasta">
                    <h3>Spaghetti Carbonara</h3>
                    <span class="price">$14.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn4.jpg" alt="Salad">
                    <h3>Caesar Salad</h3>
                    <span class="price">$8.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn5.jpg" alt="Sushi">
                    <h3>California Roll</h3>
                    <span class="price">$11.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn6.jpeg" alt="Steak">
                    <h3>Grilled Steak</h3>
                    <span class="price">$19.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn7.jpg" alt="Tacos">
                    <h3>Beef Tacos</h3>
                    <span class="price">$10.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn20.jpeg" alt="Ice Cream">
                    <h3>Vanilla Ice Cream</h3>
                    <span class="price">$4.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn8.jpg" alt="Fries">
                    <h3>French Fries</h3>
                    <span class="price">$5.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn9.jpeg" alt="Pizza">
                    <h3>Pepperoni Pizza</h3>
                    <span class="price">$13.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn10.jpeg" alt="Burger">
                    <h3>Veggie Burger</h3>
                    <span class="price">$10.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn11.jpeg" alt="Pasta">
                    <h3>Pesto Pasta</h3>
                    <span class="price">$15.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn12.jpg" alt="Salad">
                    <h3>Greek Salad</h3>
                    <span class="price">$9.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn13.jpeg" alt="Sushi">
                    <h3>Salmon Sushi</h3>
                    <span class="price">$12.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn14.jpg" alt="Steak">
                    <h3>Ribeye Steak</h3>
                    <span class="price">$21.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn15.jpeg" alt="Tacos">
                    <h3>Chicken Tacos</h3>
                    <span class="price">$11.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn16.jpeg" alt="Ice Cream">
                    <h3>Chocolate Ice Cream</h3>
                    <span class="price">$5.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn16.jpeg" alt="Fries">
                    <h3>Sweet Potato Fries</h3>
                    <span class="price">$6.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn17.jpeg" alt="Pizza">
                    <h3>BBQ Chicken Pizza</h3>
                    <span class="price">$14.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
                <div class="card">
                    <img src="../images/ourMenuImages/mn18.jpeg" alt="Burger">
                    <h3>Bacon Burger</h3>
                    <span class="price">$11.99</span>
                    <button class="order-btn">Order Now</button>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <p>ScLr FOoD HuB © 2026 All Rights Reserved</p>
        </div>
    </footer>

    <!-- Modals -->
    <div id="login-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Login</h2>
          
           <form id="login-form" action="../LOGIC/login.php" method="post">

            <?php if (isset($_GET['error']) && $_GET['error'] == 'wrong'): ?>
            <p style="color:red; font-size:14px;">
               Wrong email or password
            </p>
             <?php endif; ?>

            <?php if (isset($_GET['error']) && $_GET['error'] == 'invalid'): ?>
              <p style="color:red; font-size:14px;">
                 Invalid email format
              </p>
            <?php endif; ?>

                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>

                <button type="submit" name="login">Login</button>

                <p>Not registered?
                   <a href="register.html" id="switch-to-register">Register here</a>
                </p>
            </form>

        </div>
    </div>

    <div id="register-modal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Register</h2>
            <form id="register-form" action="../LOGIC/register.php" method="post" enctype="multipart/form-data">
    
            <input type="email" name="email" placeholder="Email" required>
    
            <input type="password" name="password" placeholder="Password" required>
    
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    
            <input type="file" name="profile_picture" accept="image/*" required>
    
            <button type="submit" name="register">Register</button>

            </form>

        </div>
    </div>

    <script src="../FUCTIONALITY/script.js"></script>
    <script>
       if (window.history.replaceState) {
           window.history.replaceState(null, null, window.location.pathname);
         }
    </script>

</body>
</html>