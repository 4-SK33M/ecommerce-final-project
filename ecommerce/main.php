<?php
session_start();

/*if (!isset($_SESSION["Email"])) {
    header("Location: Login.php");
    exit();
}

$lblUsr = $_GET["Log"]; // Assuming you pass Log as a query parameter

if (!isset($_SESSION["Email"])) {
    header("Location: Login.php");
    exit();
}
*/
/*if (!isset($_POST["btnLogOut"])) {
    $_SESSION = array(); // Clear all session data
    session_destroy(); // Destroy the session
    header("Location: Login.php");
    exit();
}*/

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Artisanal Catering and Delivery - Home</title>
    <link href="demo.css" rel="stylesheet" type="text/css">
    <link href="JuiciTempl.css" rel="stylesheet" type="text/css">
    <link href="all.min.css" rel="stylesheet" type="text/css">  
    <link href="footer.css" rel="stylesheet" type="text/css">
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
                                <li class="tm-nav-li"><a href="Main.php" class="tm-nav-link active">Home</a></li>
                                <li class="tm-nav-li"><a href="about.php" class="tm-nav-link">About</a></li>
                                <li class="tm-nav-li"><a href="contact.php" class="tm-nav-link">Contact</a></li>
                                <li class="tm-nav-li"><a href="Order.php" class="tm-nav-link">Store</a></li>
                            </ul>
                        </nav>
                        <div class="tm-user-section">
                            <div class="tm-user-icon">
                                <i class="fas fa-user"><img src = "img/account.png" alt="Account" class="" style="width:24px;height:24px;"/></i>
                            </div>
                            <div class="tm-user-options">
                            <?php
                                // Check if the user is logged in
                                if (isset($_SESSION['FirstName'])) {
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
            <h2 class="col-12 text-center tm-section-title">Welcome to Artisanal Catering and Delivery</h2>
            <p class="col-12 text-center">Explore our curated selection of artisanal wonders, from rare spices and exotic sauces to delectable pastries and gourmet chocolates. Every product tells a unique story, and we invite you to savour the experience.</p>
            <p class="user"><?php ?>Our Sponsors:</p>
            
            <figure class="wp-block-image size-large is-resized"><img src="img/splash.png" alt="" class="wp-image-10509" style="width:200px;height:undefinedpx"/></figure>
            <figure class="wp-block-image size-large is-resized"><img src="img/raheem.png" alt="" class="wp-image-10510" style="width:200px;height:undefinedpx"/></figure>
            <figure class="wp-block-image size-large is-resized"><img src="img/magical-pastries.png" alt="" class="wp-image-10511" style="width:200px;height:undefinedpx"/></figure>
            <!-- <input type = "button" id = "gotoStore" name = "gotoStore" value="Go to Store" /> -->
        </header>

        <div class="placeholder">
            <div class="parallax-window" data-parallax="scroll" data-image-src="img/bread-wheat.jpg">
            </div>
        </div>
        
        <main>

    <div class="tm-paging-links">
            <nav>
                <ul>
                    <li class="tm-paging-item"><a href="#" class="tm-paging-link active">Spices</a></li>
                    <li class="tm-paging-item"><a href="#" class="tm-paging-link">Exotics</a></li>
                    <li class="tm-paging-item"><a href="#" class="tm-paging-link">Paraphernalia</a></li>
                </ul>
            </nav>
    </div>
    
        <!-- Gallery -->
        <div class="row tm-gallery">
            <!-- gallery page 1 -->
        <div id="tm-gallery-page-spices" class="tm-gallery-page">
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/saffonthreads.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Saffron Threads</h4>
                                <p class="tm-gallery-description">Indulge in the golden elegance of our Spanish Saffron Threads. Hand-harvested from the La Mancha region, these threads bring a luxurious aroma and rich flavor to your dishes. Elevate your culinary creations with the world's most coveted spice.</p>
                                <button ID="Button2" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/trufflesalt.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Truffle Salt</h4>
                                <p class="tm-gallery-description">Unearth the extraordinary with our Truffle Salt Collection. Sourced from the finest truffle regions, this trio of salts—White Truffle, Black Truffle, and Himalayan Pink Salt infused with Truffle Essence—adds a decadent touch to your every dish. Elevate your seasoning game.</p>
                                <button ID="Button3" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/vanillabeans.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Madagascar Vanilla Beans</h4>
                                <p class="tm-gallery-description">Discover the pinnacle of flavor with our Organic Madagascar Vanilla Beans. Grown in the lush valleys of Madagascar, these plump and aromatic beans bring a sweet, creamy essence to your desserts and baked goods. Unleash the essence of true vanilla.</p>
                                <button ID="Button4" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/paprika.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Pimentón de la Vera (Spanish Smoked Paprika)</h4>
                                <p class="tm-gallery-description">Elevate your dishes with the rich, smoky flavor of authentic Spanish Smoked Paprika. Sourced from La Vera region, this spice adds depth and a hint of warmth to a variety of cuisines.</p>
                                <button ID="Button5" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/Ras-el-Hanout.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title"> Moroccan Ras el Hanout</h4>
                                <p class="tm-gallery-description">Transport your taste buds to the vibrant markets of Morocco with our Ras el Hanout spice blend. A masterful mix of aromatic spices, this versatile blend enhances the flavors of tagines, couscous, and grilled meats.</p>
                                <button ID="Button6" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/Herbs-de-Provence.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">French Herbes de Provence</h4>
                                <p class="tm-gallery-description">Add a touch of French sophistication to your dishes with our Herbes de Provence blend. A fragrant mix of thyme, rosemary, lavender, and other herbs, it complements roasted meats, vegetables, and grilled dishes.</p>
                                <button ID="Button7" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/gram-masala.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Indian Garam Masala</h4>
                                <p class="tm-gallery-description">Unleash the warmth and complexity of flavors with our authentic Indian Garam Masala. This spice blend, with its perfect balance of cinnamon, cardamom, and cloves, adds a touch of the exotic to your curries and stews.</p>
                                <button ID="Button8" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/fivespice2.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Chinese Five Spice Powder</h4>
                                <p class="tm-gallery-description">Embark on a flavor journey with our Chinese Five Spice Powder. A harmonious blend of star anise, cloves, cinnamon, Sichuan peppercorns, and fennel, this spice adds depth and complexity to stir-fries and braised dishes</p>
                                <button ID="Button1" runat="server" Text="ORDER NOW!" CssClass="Order_now" Class = "tm-gallery-price" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
            </div> <!-- gallery page 1 -->

            <!-- gallery page 2 -->
            <div id="tm-gallery-page-exotics" class="tm-gallery-page hidden">
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/Yuzu-Ponzu-Sauce.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Japanese Yuzu Ponzu Sauce</h4>
                                <p class="tm-gallery-description">Embark on a culinary journey with our Japanese Yuzu Ponzu Sauce. A harmonious blend of soy sauce, citrusy yuzu, and a hint of sweetness, this sauce adds a burst of umami to your dishes. Perfect for dipping, drizzling, or marinating.</p>
                                <button ID="Button9" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/Baklava.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Pistachio Rose Water Baklava</h4>
                                <p class="tm-gallery-description">Transport your taste buds to the streets of Istanbul with our Pistachio Rose Water Baklava. Layers of crispy phyllo dough, sweet honey, and a pistachio filling, all kissed with the essence of rose water, create a sensory journey of Middle Eastern flavors.</p>
                                <button ID="Button10" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/bonbons.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Matcha White Chocolate Bonbons</h4>
                                <p class="tm-gallery-description">Elevate your chocolate experience with our Matcha White Chocolate Bonbons. These delicate bites feature a creamy white chocolate exterior infused with the earthy notes of Japanese matcha, creating a fusion of sweetness and herbal elegance.</p>
                                <button ID="Button11" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/rumtruffles.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Jamaican Rum Truffles</h4>
                                <p class="tm-gallery-description">Indulge in the Caribbean luxury of our Jamaican Rum Truffles. Each truffle is a symphony of rich, dark chocolate and the smooth warmth of Jamaican rum. A decadent delight for those seeking a taste of indulgence.</p>
                                <button ID="Button12" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/brioch.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Chocolate Orange Brioche Buns</h4>
                                <p class="tm-gallery-description">Satisfy your sweet cravings with our Chocolate Orange Brioche. This decadent pastry features layers of rich chocolate and zesty orange, all encased in a buttery, flaky brioche. A perfect blend of indulgence and citrusy delight.</p>
                                <button ID="Button13" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    
            </div> <!-- gallery page 2 -->

            <!-- gallery page 3 -->
            <div id="tm-gallery-page-paraphernalia" class="tm-gallery-page hidden">
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/demascusknife.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Japanese Damascus Steel Chef's Knife</h4>
                                <p class="tm-gallery-description">Unleash the artistry in your kitchen with our Japanese Damascus Steel Chef's Knife. Meticulously crafted by skilled artisans, this knife blends precision and beauty. Availble in Oak and Dark Oak.</p>
                                <button ID="Button14" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/spoons.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Handmade Olive Wood Cooking Spoons</h4>
                                <p class="tm-gallery-description">Experience the natural beauty and durability of our Handmade Olive Wood Cooking Spoons. Carved from sustainably sourced olive wood indigenously based in Nicaragua, these spoons are perfect for stirring, sautéing, and serving. Add an artisanal touch to your kitchen.</p>
                                <button ID="Button15" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/mortal-pestle.jpg" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Marble Mortar and Pestle</h4>
                                <p class="tm-gallery-description">Experience the age-old art of grinding and blending with our Marble Mortar and Pestle. This elegant set not only adds sophistication to your kitchen but also enhances the flavors of your herbs and spices through the traditional method of hand grinding.</p>
                                <button ID="Button16" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
                    <article class="col-lg-3 col-md-4 col-sm-6 col-12 tm-gallery-item">
                        <figure>
                            <img src="img/cuttingboards.png" alt="Image" class="img-fluid tm-gallery-img" />
                            <figcaption>
                                <h4 class="tm-gallery-title">Acacia Wood Cutting Board Set</h4>
                                <p class="tm-gallery-description">Elevate your kitchen aesthetics with our Acacia Wood Cutting Board Set. Crafted from rich, durable acacia wood, this set includes multiple boards for various ingredients, bringing both functionality and style to your culinary space.</p>
                                <button ID="Button17" runat="server" Text="ORDER NOW!" CssClass="Order_now" PostBackUrl="~/Order.php"> </button>
                            </figcaption>
                        </figure>
                    </article>
            </div> <!-- gallery page 3 -->
            <li class="col-12 text-center" id = "gotoStore" ><a href="Order.php" class="gotoStore">Shop Now</a></li>


            <div class="sticky"></div>
        </div>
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

</body>
</html>

</div>

</div>
    <script src="jquery.min.js"></script>
    <script src="parallax.min.js"></script>
    <script>
    $(document).ready(function(){
        // Handle click on paging links
        $('.tm-paging-link').click(function(e){
            e.preventDefault();
            
            // Get the lowercase page name
            var page = $(this).text().toLowerCase();
            
            // Add 'hidden' class to all gallery pages
            $('.tm-gallery-page').addClass('hidden');
            
            // Remove 'hidden' class from the selected gallery page
            $('#tm-gallery-page-' + page).removeClass('hidden');
            
            // Remove 'active' class from all paging links
            $('.tm-paging-link').removeClass('active');
            
            // Add 'active' class to the clicked paging link
            $(this).addClass("active");
        });
    });
</script>
<script>
    document.getElementById('gotoStore').addEventListener('click', function(event) {
        event.preventDefault(); 
        window.location.href = 'Order.php'; 
    });
</script>

    
</body>
</html>
