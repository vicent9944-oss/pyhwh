<?php
//start the session
 session_start();




define('SITEURL', 'http://localhost/pyhwh/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'yhwh');

$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD); //db connection
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); //selecting db

// Authorization - Access Control
// check whether the user is loged in or not
if(!isset($_SESSION['user'])) //If user session is not set
    {
        //user is not logged in
        //redirect to login page
        $_SESSION['no-login-message'] = "<div style='color: #6e0000;' class='error'>Please Login First To Access Admin System.</div>";
        //Redirect to login page.
        header('location:'.SITEURL. 'build/log-in.php');
    }



?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="description" content="Responsive Bootstrap4 Shop Template, Created by Imran Hossain from https://imransdesign.com/">

	<!-- title -->
	<title>About</title>

	<!-- favicon -->
	<link rel="shortcut icon" type="image/png" href="assets/img/favicon.png">
	<!-- google font -->
	<link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css?family=Poppins:400,700&display=swap" rel="stylesheet">
	<!-- fontawesome -->
	<link rel="stylesheet" href="assets/css/all.min.css">
	<!-- bootstrap -->
	<link rel="stylesheet" href="assets/bootstrap/css/bootstrap.min.css">
	<!-- owl carousel -->
	<link rel="stylesheet" href="assets/css/owl.carousel.css">
	<!-- magnific popup -->
	<link rel="stylesheet" href="assets/css/magnific-popup.css">
	<!-- animate css -->
	<link rel="stylesheet" href="assets/css/animate.css">
	<!-- mean menu css -->
	<link rel="stylesheet" href="assets/css/meanmenu.min.css">
	<!-- main style -->
	<link rel="stylesheet" href="assets/css/main.css">
	<!-- responsive -->
	<link rel="stylesheet" href="assets/css/responsive.css">

</head>
<body>
	
	<!--PreLoader-->
    <div class="loader">
        <div class="loader-inner">
            <div class="circle"></div>
        </div>
    </div>
    <!--PreLoader Ends-->
	
	<!-- header -->
	<div class="top-header-area" id="sticker">
		<div class="container">
			<div class="row">
				<div class="col-lg-12 col-sm-12 text-center">
					<div class="main-menu-wrap">
						<!-- logo -->
						<div class="site-logo">
							<a href="index.php">
								<img src="images/logo5.png" alt="">
							</a>
						</div>
						<!-- logo -->

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								
								<li><a href="index.php">Home</a></li>
								<li><a href="about.php">About</a></li>

								<li><a href="news.php">News</a>
									<ul class="sub-menu">
										<li><a href="news.php">News</a></li>
										<li><a href="single-news.php">Single News</a></li>
									</ul>
								</li>
								<li><a href="contact.php">Contact</a></li>
								<li><a href="shop.php">Shop</a>
									<ul class="sub-menu">
										<li><a href="<?php echo SITEURL; ?>build/shop.php">Shop</a></li>
										<li><a href="<?php echo SITEURL; ?>build/checkout.php">Check Out</a></li>
										<li><a href="<?php echo SITEURL; ?>build/single-product.php">Single Product</a></li>
										<li><a href="<?php echo SITEURL; ?>build/order-review.php">Order review</a></li>
										<li><a href="<?php echo SITEURL; ?>build/cart.php">Cart</a></li>
									</ul>
								</li>
								<li>
									<div class="header-icons">
										<a class="shopping-cart" href="cart.php"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
								</li>
							</ul>
						</nav>
						<a class="mobile-show search-bar-icon" href="#"><i class="fas fa-search"></i></a>
						<div class="mobile-menu"></div>
						<!-- menu end -->
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end header -->

	<!-- search area -->
	<div class="search-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<span class="close-btn"><i class="fas fa-window-close"></i></span>
					<div class="search-bar">
						<div class="search-bar-tablecell">
							<h3>Search For:</h3>
							<form action="<?php echo SITEURL; ?>build/product-search.php" method="POST">
								<input type="search" name="search" placeholder=" Products.." required>
								<button type="submit" name="submit" value="search">Search <i class="fas fa-search"></i></button>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end search arewa -->
	
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section ">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

	<!-- featured section -->
	<!-- featured section (Modern Card Grid Redesign) -->
<div class="feature-section-modern py-5">
    <div class="container">
        <!-- Centered Section Header -->
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-8">
                <h2 class="feature-main-title mt-2">Why Choose <span class="orange-text">YHWH</span></h2>
                <p class="text-muted mt-3">Freshness guaranteed from the farm straight to your doorstep with unmatched service.</p>
            </div>
        </div>

        <!-- 4-Column Feature Cards -->
        <div class="row g-4">
            <!-- Card 1 -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="feature-card h-100">
                    <div class="icon-badge">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3>Home Delivery</h3>
                    <p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col-lg-3 col-md-6 mb-4 mb-lg-0">
                <div class="feature-card h-100">
                    <div class="icon-badge">
                        <i class="fas fa-money-bill-alt"></i>
                    </div>
                    <h3>Best Price</h3>
                    <p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                <div class="feature-card h-100">
                    <div class="icon-badge">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Custom Box</h3>
                    <p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col-lg-3 col-md-6">
                <div class="feature-card h-100">
                    <div class="icon-badge">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                    <h3>Quick Refund</h3>
                    <p>sit voluptatem accusantium dolore mque laudantium, totam rem aperiam, eaque ipsa quae ab illo.</p>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- end featured section -->

<!-- horizontal image showcase section with social links -->

<?php  
			// Geting Products All products in the Database which are featured and active.
			$sql = "SELECT * FROM tbl_about WHERE  featured='Yes' LIMIT 1";

			// EXECUTE THE QUERY
			$res = mysqli_query($conn, $sql);

			//Count Rows.
			$count = mysqli_num_rows($res);

			//Check whether Products available or not.
			if($count>0)
				{
					//Products Available and display.
					while($row=mysqli_fetch_assoc($res))
					{
						// Get all the Values.
						$id = $row['id'];
						$title = $row['title'];
						$description = $row['description'];
						
						$image_name = $row['image_name'];

		?>

<section class="fruitkha-horizontal-banner" style="background-image: url('<?php echo SITEURL; ?>images/team&about/<?php echo $image_name; ?>');">
    <div class="banner-overlay"></div>
    <div class="container position-relative">
        <div class="row align-items-center">
            <div class="col-lg-8 col-md-10 text-white">
                <span class="banner-tag text-uppercase">From An Idea To Solution</span>
                <h2 class="banner-heading mt-2 mb-3">
                    <?php echo $title; ?>
                </h2>
                <p class="banner-text mb-4">
                    <?php echo $description; ?>
                </p>

                <!-- Social Media Buttons -->
                <div class="banner-social-links">
                    <a href="https://www.tiktok.com/@yourusername" target="_blank" rel="noopener" class="social-pill" aria-label="Follow Fruitkha on TikTok">
                        <i class="fab fa-tik-tok"></i>
                        <span>TikTok</span>
                    </a>
					<a href="https://www.facebook.com/yourusername" target="_blank" rel="noopener" class="social-pill" aria-label="Follow Fruitkha on Facebook">
                        <i class="fab fa-facebook"></i>
                        <span>Facebook</span>
                    </a>
                    <a href="https://www.instagram.com/yourusername" target="_blank" rel="noopener" class="social-pill" aria-label="Follow Fruitkha on Instagram">
                        <i class="fab fa-instagram"></i>
                        <span>Instagram</span>
                    </a>
                    <a href="https://www.youtube.com/@yourusername" target="_blank" rel="noopener" class="social-pill" aria-label="Subscribe to Fruitkha on YouTube">
                        <i class="fab fa-youtube"></i>
                        <span>YouTube</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
												

			}
		}
			else
				{
					//Products not available and display Message.
					echo "<div class='error' style='color:red;'>Products not available</div>";
				}
?>
<!-- end horizontal image showcase section -->

	<!-- team section -->


	<div style="margin-top: 20px;" class="mt-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">
					<h3>Our <span class="orange-text">Team</span></h3>
				</div>
			</div>
		</div>

		<div class="row">
		<?php
			$sql = "SELECT * FROM tbl_team WHERE featured='Yes' LIMIT 3";
			$res = mysqli_query($conn, $sql);
			$count = mysqli_num_rows($res);

			if ($count > 0) {
				while ($row = mysqli_fetch_assoc($res)) {
					$id = $row['id'];
					$title = $row['title'];
					$description = $row['description'];
					$image_name = $row['image_name'];
		?>
					<div class="col-lg-4 col-md-6 mb-4">
						<div class="single-team-item">
							<div class="team-bg team-bg-1" style="background-image: url('<?php echo SITEURL; ?>images/team&about/<?php echo $image_name; ?>');"></div>
							<h4><?php echo htmlspecialchars($title); ?><span><?php echo htmlspecialchars($description); ?></span></h4>
							
						</div>
					</div>
		<?php
				}
			} else {
				echo "<div class='col-12'><div class='error' style='color:red;'>Team members not available</div></div>";
			}
		?>
		</div> <!-- Moved outside the while loop so all col-lg-4 cards share one horizontal row -->
	</div>
</div>
	<!-- end team section -->
	 
	<!-- logo carousel -->
		<div class="logo-carousel-section">
		<div class="container">
			<?php 
    // Create SQL Query to display Brands from database.
    $sql = "SELECT * FROM tbl_brands WHERE active='YES' && featured='YES'";

    // Execute the query
    $res = mysqli_query($conn, $sql);
    
    // Count rows to check whether the brand is available.
    $count = mysqli_num_rows($res);

    if($count > 0)
    {
        ?>
        <div class="row">
            <div class="col-lg-12">
                <div class="logo-carousel-inner">
                    <?php
                    // Loop through all available brands
                    while($row = mysqli_fetch_assoc($res))
                    {
                        $id = $row['id'];
                        $brand_image = $row['brand_image'];
                        ?>
                        <div class="single-logo-item">
                            <a href="<?php echo SITEURL; ?>build/product-category.php?id=<?php echo $id; ?>">
                                <img src="<?php echo SITEURL; ?>images/brands/<?php echo $brand_image; ?>" alt="">
                            </a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>
        </div>
	</div>
</div>
        <?php
    }
    else
    {
        // Brand not available.
        echo "<div class='error' style='color:red;'>Brand not Available!</div>";
    }
?>
	<!-- end logo carousel -->

	<!-- footer -->
	<div class="footer-area">
		<div class="container">
			<div class="row">
				<div class="col-lg-3 col-md-6">
					<div class="footer-box about-widget">
						<h2 class="widget-title">About us</h2>
						<p>Ut enim ad minim veniam perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae.</p>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box get-in-touch">
						<h2 class="widget-title">Get in Touch</h2>
						<ul>
							<li>34/8, East Hukupara, Gifirtok, Sadan.</li>
							<li>support@fruitkha.com</li>
							<li>+00 111 222 3333</li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box pages">
						<h2 class="widget-title">Pages</h2>
						<ul>
							<li><a href="index.php">Home</a></li>
							<li><a href="about.php">About</a></li>
							<li><a href="services.php">Shop</a></li>
							<li><a href="news.php">News</a></li>
							<li><a href="contact.php">Contact</a></li>
						</ul>
					</div>
				</div>
				<div class="col-lg-3 col-md-6">
					<div class="footer-box subscribe">
						<h2 class="widget-title">Subscribe</h2>
						<p>Subscribe to our mailing list to get the latest updates.</p>
						<form action="index.php">
							<input type="email" placeholder="Email">
							<button type="submit"><i class="fas fa-paper-plane"></i></button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end footer -->
	
	<!-- copyright -->
	<div class="copyright">
		<div class="container">
			<div class="row">
				<div class="col-lg-6 col-md-12">
					<p>Copyrights &copy; 2019 - <a href="https://imransdesign.com/">Imran Hossain</a>,  All Rights Reserved.</p>
				</div>
				<div class="col-lg-6 text-right col-md-12">
					<div class="social-icons">
						<ul>
							<li><a href="#" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-twitter"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-instagram"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-linkedin"></i></a></li>
							<li><a href="#" target="_blank"><i class="fab fa-dribbble"></i></a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end copyright -->
	
	<!-- jquery -->
	<script src="assets/js/jquery-1.11.3.min.js"></script>
	<!-- bootstrap -->
	<script src="assets/bootstrap/js/bootstrap.min.js"></script>
	<!-- count down -->
	<script src="assets/js/jquery.countdown.js"></script>
	<!-- isotope -->
	<script src="assets/js/jquery.isotope-3.0.6.min.js"></script>
	<!-- waypoints -->
	<script src="assets/js/waypoints.js"></script>
	<!-- owl carousel -->
	<script src="assets/js/owl.carousel.min.js"></script>
	<!-- magnific popup -->
	<script src="assets/js/jquery.magnific-popup.min.js"></script>
	<!-- mean menu -->
	<script src="assets/js/jquery.meanmenu.min.js"></script>
	<!-- sticker js -->
	<script src="assets/js/sticker.js"></script>
	<!-- main js -->
	<script src="assets/js/main.js"></script>

</body>
</html>