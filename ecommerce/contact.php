<?php
	session_start();
?>
<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
	<title>Artisanal Catering and Delivery - Contact Page</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400" rel="stylesheet" />
    <link href="all.min.css" rel="stylesheet" />
	<link href="JuiciTempl.css" rel="stylesheet" />
    <link href="footer.css" rel="stylesheet" type="text/css">
    <link href="rating.css" rel="stylesheet" type="text/css">
    <link href="demo.css" rel="stylesheet" type="text/css">
	<link rel="icon" href="catering-logo.ico" type="image/ico">
</head>
<!--

Simple House

https://templatemo.com/tm-539-simple-house

-->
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
                                <li class="tm-nav-li"><a href="contact.php" class="tm-nav-link active">Contact</a></li>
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
				<h2 class="col-12 text-center tm-section-title">Contact Page</h2>
				<p class="col-12 text-center">Have any suggestions? Leave us a message</p>
			</header>

			<div class="tm-container-inner-2 tm-contact-section">
				<div class="row">
					<div class="col-md-6">
						<form action="" method="POST" class="tm-contact-form">
							<div class="form-group">
								<input type="text" name="name" class="form-control" placeholder="Name" required="" />
							</div>

							<div class="form-group">
								<input type="email" name="email" class="form-control" placeholder="Email" required="" />
							</div>

							<div class="form-group">
							
							</div>

							<div class="form-group">
								<textarea rows="5" name="message" class="form-control" placeholder="Message" required=""></textarea>
							</div>
							
							<div class="form-group tm-d-flex">
								<button type="submit" class="tm-btn tm-btn-success tm-btn-right">
									Send
								</button>
							</div>
						</form>
					</div>
					<div class="col-md-6">
						<div class="tm-address-box">
							<h4 class="tm-info-title tm-text-success">Our Address</h4>
							<address>
							Alice Eldermire Drive, <br> P.O. Box 626. Montego Bay #2 <br> Monetego Bay
							</address>
							<a href="tel:876-999-6666" class="tm-contact-link">
								+1 (876)-999-6666
							</a>
							<a href="mailto:rsalmon20e@mymbcc.edu.jm" class="tm-contact-link">
								rsalmon20e@mymbcc.edu.jm
							</a>
							<div class="tm-contact-social">
								<a href= ""> <img src="img/FB.png" alt="Image" target="_blank" class = "tm-social-link" /></a>
								<a href=""><img src="img/Twtr.png" alt="Image" target="_blank" class = "tm-social-link" /></i></a>
								<a href=""><img src="img/IG.png" alt="Image" target="_blank" class = "tm-social-link" /></i></a>
							</div>

							<div class="rating">
								<span class="star" onclick="setRating(1)"></span>
								<span class="star" onclick="setRating(2)"></span>
								<span class="star" onclick="setRating(3)"></span>
								<span class="star" onclick="setRating(4)"></span>
								<span class="star" onclick="setRating(5)"></span>
							</div>
						</div>
					</div>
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
	<script>
		$(document).ready(function () {
			var acc = document.getElementsByClassName("accordion");
			var i;

			for (i = 0; i < acc.length; i++) {
				acc[i].addEventListener("click", function () {
					this.classList.toggle("active");
					var panel = this.nextElementSibling;
					if (panel.style.maxHeight) {
						panel.style.maxHeight = null;
					} else {
						panel.style.maxHeight = panel.scrollHeight + "px";
					}
				});
			}
		});
	</script>
	 <script>
        let rating = 0;

        function setRating(value) {
            rating = value;
            updateStars();
            // You can send the 'rating' variable to the server or perform other actions here.
        }

        function updateStars() {
            const stars = document.querySelectorAll('.rating > span');

            stars.forEach((star, index) => {
                if (index < rating) {
                    star.classList.add('selected');
                } else {
                    star.classList.remove('selected');
                }
            });
        }
    </script>
</body>
</html>