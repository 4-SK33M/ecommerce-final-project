<?php
	session_start();
?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1.0" />
	<meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<title>Artisanal Catering and Delivery - About Page</title>
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
	<link href="JuiciTempl.css" rel="stylesheet" type="text/css" />
	<link href="all.min.css" rel="stylesheet" type="text/css" />
    <link href="About.css" rel="stylesheet" type="text/css">
    <link href="demo.css" rel="stylesheet" type="text/css">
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
                                <li class="tm-nav-li"><a href="Main.php" class="tm-nav-link">Home</a></li>
                                <li class="tm-nav-li"><a href="about.php" class="tm-nav-link active">About</a></li>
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

		<main>
			<header class="row tm-welcome-section">
				<h2 class="col-12 text-center tm-section-title">About Us</h2>
				<p class="col-12 text-center">
					Artisanal Catering and Delivery caters to a diverse range of customers who appreciate the finer tastes and unique flavours that culinary diversity has to offer. The ideal target audience includes, food enthusiasts and individuals passionate about exploring international and artisanal food products. We selected this niche because of its potential to create a delightful and immersive shopping experience for customers seeking high-quality, hard-to-find, and culturally diverse food items. Artisanal Catering encompass a wide spectrum, from rare spices and exotic sauces to artisanal chocolates, kitchen utensils and mouth-watering pastries, making it an appealing choice for those looking to elevate their dining experiences and discover the world's culinary treasures. By curating an extensive selection of exceptional food products, we aim to connect food lovers with the extraordinary, bringing global flavours right to their doorsteps.
				</p>
			</header>

			<div class="tm-container-inner tm-persons">
				<div class="center-content">
					<div class="aboutrow">
						<article class="col-lg-6">
							<figure class="tm-person">
								<img src="img/skeemaz.png" alt="Image" class="img-fluid3 tm-person-img" />
								<figcaption class="tm-person-description">
									<h4 class="tm-person-name">Raheem Salmon</h4>
									<p class="tm-person-title">Developer</p>
									<p class="tm-person-about">
										“Nature has given us all the pieces required to achieve exceptional wellness and health, but has left it to us to put these pieces together.”—Diane McLaren
									</p>
								</figcaption>
							</figure>
						</article>
					</div>
				</div>
			</div>
			<div class="tm-container-inner tm-featured-image">
				<div class="row">
					<div class="col-12">
						<div class="placeholder-2">
							<div class="parallax-window-2" data-parallax="scroll" data-image-src="img/stars.jpg"></div>
						</div>
					</div>
				</div>
			</div>

			<div class="tm-container-inner tm-history">
				<div class="row">
				</div>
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
	</div>
	<script src="jquery.min.js"></script>
	<script src="parallax.min.js"></script>
</body>
</html>