<?php
    session_start();

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        if (isset($_POST["btn-purchase"])) {
            if (isset($_SESSION['FirstName'])) {
                header("Location: paymentconfirmation.php");
                exit();
            } else {
                header("Location: Login.php");
                $continue = $_SESSION["Continue"];
                exit();
            }
        }
    }
    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Artisanal Catering and Delivery - Order Now</title>
    <link href="demo.css" rel="stylesheet" type="text/css">
    <link href="JuiciTempl.css" rel="stylesheet" type="text/css">
    <link href="all.min.css" rel="stylesheet" type="text/css">
    <link href="footer.css" rel="stylesheet" type="text/css">
    <link href="Shopping.css" rel="stylesheet" type="text/css">
    <link rel="icon" href="catering-logo.ico" type="image/ico">
</head>

<body>
<div class="container">
        <!-- Top box -->
        <!-- Logo & Site Name -->
        <div class="placeholder">
            <div class="parallax-window" data-parallax="scroll" data-image-src="img/main-bg.jpg">
                <div class="tm-header">
                    <div class="row tm-header-inner">
                        <div class="col-md-6 col-12">
                            <img src="img/catering-logo.jpg" alt="Logo" class="tm-site-logo" /> 
                            <div class="tm-site-text-box">
                                <h1 class="tm-site-title">Artisanal Catering and Delivery</h1>
                                <h6 class="tm-site-description">Epicurean Excellence using Artisanal Elements</h6>	
                            </div>
                        </div>
                        <nav class="col-md-6 col-12 tm-nav">
                            <ul class="tm-nav-ul">
                                <li class="tm-nav-li"><a href="Main.php" class="tm-nav-link">Home</a></li>
                                <li class="tm-nav-li"><a href="about.php" class="tm-nav-link">About</a></li>
                                <li class="tm-nav-li"><a href="contact.php" class="tm-nav-link">Contact</a></li>
                                <li class="tm-nav-li"><a href="Order.php" class="tm-nav-link active">Store</a></li>
                            </ul>
                        </nav>
                        <div class="tm-user-section">
                            <div class="tm-user-icon">
                                <i class="fas fa-user"><img src = "img/account.png" alt="Account" class="" style="width:24px;height:24px;"/></i>
                            </div>
                            <div class="tm-user-options">
                            <?php
                                // Check if the user is logged in
                                if (isset($_SESSION['CustomerID'])) {
                                    // User is logged in, display their name
                                    $userFirstName = $_SESSION['FirstName'];
                                    echo '<span>Welcome, ' . $userFirstName . '!</span>';
                                    echo '<span class="tm-option-divider">|</span>';
                                    echo '<a href="logout.php">Logout</a>';
                                } else {
                                    // User is not logged in, display login/signup links
                                    echo '<a href="Login.php">Login</a>';
                                    echo '<span class="tm-option-divider">|</span>';
                                    echo '<a href="Create.php">Sign Up</a>';
                                }
                                ?>
                            </div>
                        </div>	
                    </div>
                </div>
            </div>
        </div>

        <header class="row tm-welcome-section">
            <?php
            if (isset($_SESSION['CustomerID'])) {
                // User is logged in, display their name
                $userFirstName = $_SESSION['FirstName'];
                echo '<span>Hi, ' . $userFirstName . '! Please see our current catalogue</span>';
            } 
            /*else {
                $lblAcc = "User"; 
            echo '<span id="lblAcc">' . $lblAcc . '</span>';
            }*/
            
            ?>
        </header>

    <nav>
    </nav>

    <main>
        <button onclick='return false;' id="btnCart"><img src="img/shopping-cart.png" alt="CART" id="icon" height="30" width="30" /></button>
        <div class = "shoprow">
        <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
            <figure class="gallery-figure">
                <img src="img/saffonthreads.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                <figcaption class="figcap">
                    <h4 class="tm-gallery-title">Saffron Threads</h4>
                    <h6 class="tm-gallery-description" id="Cash"><i>$80 USD</i></h6>
                    <button class="O" onclick='return false;'>ADD</button>
                </figcaption>
                <ul class = "info">
                    <li><strong>Ingredients:</strong> Premium Spanish Saffron</li>
                    <li><strong>Place of Origin:</strong>  La Mancha, Spain</li>
                    <li><strong>Stock Date:</strong>  2023-01-15</li>
                </ul>
            </figure>
        </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/trufflesalt.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Truffle Salt</h4>
                        <h6 class="tm-gallery-description"><i>$50 USD</i></h6>
                        <div class="overlay">
                            <p class="out-of-stock">Out of Stock</p>
                        </div>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> White Truffle, Black Truffle, Himalayan Pink Salt</li>
                        <li><strong>Place of Origin:</strong> Asia, Latin America</li>
                        <li><strong>Stock Date:</strong> 2023-02-05</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/vanillabeans.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Madagascar Vanilla Beans</h4>
                        <h6 class="tm-gallery-description"><i>$10 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                        <ul>
                            <li><strong>Ingredients:</strong> Organic Vanilla Beans from Madagascar</li>
                            <li><strong>Place of Origin:</strong> Madagascar</li>
                            <li><strong>Stock Date:</strong> 2023-03-12</li>
                        </ul>
                    </figcaption>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/paprika.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Pimentón de la Vera</h4>
                        <h6 class="tm-gallery-description"><i>$25 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Spanish Smoked Paprika</li>
                        <li><strong>Place of Origin:</strong> La Vera, Spain</li>
                        <li><strong>Stock Date:</strong> 2023-04-18</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/Ras-el-Hanout.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Moroccan Ras el Hanout</h4>
                        <h6 class="tm-gallery-description"><i>$45 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Blend of Aromatic Spices</li>
                        <li><strong>Place of Origin:</strong> Morocco</li>
                        <li><strong>Stock Date:</strong> 2023-05-25</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/Herbs-de-Provence.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">French Herbes de Provence</h4>
                        <h6 class="tm-gallery-description"><i>$45 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Thyme, Rosemary, Lavender, and Other Herbs</li>
                        <li><strong>Place of Origin:</strong> France</li>
                        <li><strong>Stock Date:</strong> 2023-06-06</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/gram-masala.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Indian Garam Masala</h4>
                        <h6 class="tm-gallery-description"><i>$35 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Cinnamon, Cardamom, Cloves, and Spices</li>
                        <li><strong>Place of Origin:</strong> India</li>
                        <li><strong>Stock Date:</strong> 2023-07-19</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/fivespice2.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Chinese Five Spice Powder</h4>
                        <h6 class="tm-gallery-description"><i>$45 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Star Anise, Cloves, Cinnamon, Sichuan Peppercorns, Fennel</li>
                        <li><strong>Place of Origin:</strong> China</li>
                        <li><strong>Stock Date:</strong> 2023-08-22</li>
                    </ul>
                </figure>
            </article>

            <div class = "hor"> </div>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/Yuzu-Ponzu-Sauce.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Japanese Yuzu Ponzu Sauce</h4>
                        <h6 class="tm-gallery-description"><i>$30 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Soy Sauce, Yuzu, Sweeteners</li>
                        <li><strong>Place of Origin:</strong> Japan</li>
                        <li><strong>Stock Date:</strong> 2023-09-30</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/Baklava.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Pistachio Rose Water Baklava</h4>
                        <h6 class="tm-gallery-description"><i>$20 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Phyllo Dough, Honey, Pistachios, Rose Water</li>
                        <li><strong>Place of Origin:</strong> Middle East</li>
                        <li><strong>Stock Date:</strong> 2023-10-15</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/bonbons.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Matcha White Chocolate Bonbons</h4>
                        <h6 class="tm-gallery-description"><i>$15 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> White Chocolate, Matcha</li>
                        <li><strong>Place of Origin:</strong> France</li>
                        <li><strong>Stock Date:</strong> 2023-11-01</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/rumtruffles.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Jamaican Rum Truffles</h4>
                        <h6 class="tm-gallery-description"><i>$30 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Dark Chocolate, Jamaican Rum</li>
                        <li><strong>Place of Origin:</strong> Jamaica</li>
                        <li><strong>Stock Date:</strong> 2023-11-05</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/brioch.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Chocolate Orange Brioche Buns</h4>
                        <h6 class="tm-gallery-description"><i>$30 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Ingredients:</strong> Chocolate, Orange, Brioche</li>
                        <li><strong>Place of Origin:</strong> France</li>
                        <li><strong>Stock Date:</strong> 2023-10-20</li>
                    </ul>
                </figure>
            </article>

            <div class = "hor"> </div>
            
            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/demascusknife.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Japanese Damascus Steel Chef's Knife</h4>
                        <h6 class="tm-gallery-description"><i>90 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Material:</strong> Damascus Steel, Oak wood</li>
                        <li><strong>Place of Origin:</strong> Japan</li>
                        <li><strong>Stock Date:</strong> 2022-01-02</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/spoons.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Handmade Olive Wood Cooking Spoons</h4>
                        <h6 class="tm-gallery-description"><i>$60 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Material:</strong> Olive Wood</li>
                        <li><strong>Place of Origin:</strong> Nicaragua</li>
                        <li><strong>Stock Date:</strong> 2022-01-15</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/mortal-pestle.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Marble Mortar and Pestle</h4>
                        <h6 class="tm-gallery-description"><i>$120 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Material:</strong> Marble</li>
                        <li><strong>Place of Origin:</strong> Various</li>
                        <li><strong>Stock Date:</strong> 2022-02-01</li>
                    </ul>
                </figure>
            </article>

            <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                <figure>
                    <img src="img/cuttingboards.png" alt="Image" class="img-fluid tm-gallery-img" />
                    <figcaption class="figcap">
                        <h4 class="tm-gallery-title">Acacia Wood Cutting Board Set</h4>
                        <h6 class="tm-gallery-description"><i>$300 USD</i></h6>
                        <button class="O" onclick='return false;'>ADD</button>
                    </figcaption>
                    <ul>
                        <li><strong>Material:</strong> Acacia Wood</li>
                        <li><strong>Place of Origin:</strong> Various</li>
                        <li><strong>Stock Date:</strong> 2022-02-15</li>
                    </ul>
                </figure>
            </article>
        </div>
        

        <section id="cart" class="container content-section">
            <h2 class="section-header">Shopping Cart</h2>
            <div class="cart-row">
                <span class="cart-item cart-header cart-column">ITEM</span>
                <span class="cart-price cart-header cart-column">PRICE</span>
                <span class="cart-quantity cart-header cart-column">QUANTITY</span>
            </div>
            <div class="cart-items">
                <!-- Cart items will be dynamically added here using JavaScript -->
            </div>
            <div class="cart-total">
                <strong class="cart-total-title">Total</strong>
                <span class="cart-total-price">$0</span>
            </div>
            <input type="submit" id="btn-purchase" class="btn btn-primary btn-purchase" value="PURCHASE"/> <!--onclick="CheckOut();"-->
        </section>
    </main>

<footer>
        <div class="at-footer">
            <div class="footer-content">
                <div class="footer-section about">
                   <h2> <a href = "about.php"> About Us </a></h2> 
                    <p>Artisanal Catering and Delivery caters to a diverse range of customers who appreciate the finer tastes and unique flavours that culinary diversity has to offer.</p>
                    <ul class="socials">
                        <li><a href= ""> <img src="img/FB.png" alt="Image" class = "socialmedia" /></a></li>
                        <li><a href=""><img src="img/Twtr.png" alt="Image" class = "socialmedia" /></a></li>
                        <li><a href=""><img src="img/IG.png" alt="Image" class = "socialmedia" /></a></li>
                    </ul>
                </div>
                <div class="footer-section links">
                    <h2>Quick Links</h2>
                    <ul>
                        <li><a href="main.php">Home</a></li>
                        <li><a href="Order.php">Shop</a></li>
                        <li><a href="https://cafedelites.com/">Recipes</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section contact-form">
                    <h2>Contact Us</h2>
                    <form action="#" method="post">
                        <input type="email" name="email" class="text-input contact-input" placeholder="Your email address">
                        <textarea rows="4" name="message" class="text-input contact-input" placeholder="Your message"></textarea>
                        <button type="submit" class="btn btn-big contact-btn">Send</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; 2023 Raheem Salmon; All Rights Reserved</p>
        </div>
    </footer>
    </form>

	<script src="Buy.js"></script>
    <script src="jquery.min.js"></script>
	<script src="parallax.min.js"></script>
    <!-- <script>
        // Denied Script for Out of Stock Items
       document.addEventListener('DOMContentLoaded', function () {
        var readMore = document.querySelector('.read-more');
        var popup = document.querySelector('.popup');

        readMore.addEventListener('click', function (event) {
            // Toggle the visibility of the popup
            popup.style.display = (popup.style.display === 'block') ? 'none' : 'block';
            // Prevent the click from propagating to the parent elements
            event.stopPropagation();
        });

        // Close the popup when clicking outside of it
        document.addEventListener('click', function (event) {
            if (!popup.contains(event.target) && popup.style.display === 'block') {
                popup.style.display = 'none';
            }
        });
    });
    </script> -->
</body>
</html>