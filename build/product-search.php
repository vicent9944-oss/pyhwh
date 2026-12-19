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
	<title>Fruitkha - Slider Version</title>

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
								<li><a href="<?php echo SITEURL; ?>build/index.php">Home</a></li>
								<li><a href="<?php echo SITEURL; ?>build/about.php">About</a></li>
								
								<li><a href="<?php echo SITEURL; ?>build/news.php">News</a>
									<ul class="sub-menu">
										<li><a href="<?php echo SITEURL; ?>build/news.php">News</a></li>
										<li><a href="<?php echo SITEURL; ?>build/single-news.php">Single News</a></li>
									</ul>
								</li>
								<li><a href="<?php echo SITEURL; ?>build/contact.php">Contact</a></li>
								<li><a href="<?php echo SITEURL; ?>build/shop.php">Shop</a>
									<ul class="sub-menu">
										<li><a href="<?php echo SITEURL; ?>build/shop.php">Shop</a></li>
										<li><a href="<?php echo SITEURL; ?>build/checkout.php">Check Out</a></li>
										<li><a href="<?php echo SITEURL; ?>build/single-product.php">Single Product</a></li>
										<li><a href="<?php echo SITEURL; ?>build/order-review.php">Order review</a></li>
										<li><a href="<?php echo SITEURL; ?>build/cart.php">Cart</a></li>
									</ul>
								</li>
								<li>
									<form action="<?php echo SITEURL; ?>product-search.php" method="POST">
										<div class="header-icons">
										<a class="shopping-cart" href="<?php echo SITEURL; ?>build/cart.php"><i class="fas fa-shopping-cart"></i></a>
										<a class="mobile-hide search-bar-icon" href="#"><i class="fas fa-search"></i></a>
									</div>
									</form>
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
	<!-- end search area -->
		<!-- breadcrumb-section -->
		<div class="breadcrumb-section breadcrumb-bg">
			<div class="container">
                <?php 
                    $search = $_POST['search'];
                ?>
				<div class="row">
					<div class="col-lg-8 offset-lg-2 text-center">
						<div class="breadcrumb-text">
							<p><?php echo $search ?></p>
							<h1></h1>
						</div>
					</div>
				</div>
			</div>
		</div>
		<!-- end breadcrumb section -->

        <div class="row">
                                <?php
                        //GET ALL THE DETAILS FROM THE SEARCH KEY WORD.
                        //$search = mysqli_real_escape_string($conn, $_POST['search']);
                        //$search = $_POST['search'];

                        // SQL Query to Get Products based on search keyword.
                        $sql = "SELECT * FROM tbl_products WHERE tittle LIKE '%$search%' OR description LIKE '%$search%'";

                        //Execute the query.
                        $res = mysqli_query($conn, $sql);
                        //Count Rows.
                        $count = mysqli_num_rows($res);

                        //Check if products available
                        if($count > 0)
                        {

                            //Product available. Loop through all matching records
                            while($row = mysqli_fetch_assoc($res))
                            {
                                //Get all data
                                $id = $row['id'];
                                $tittle = $row['tittle'];
                                $price = $row['price'];
                                $description = $row['description'];
                                $image_name = $row['image_name'];
                                ?>
                                
                                
                                <!-- HTML PRODUCT CARD IS NOW INSIDE THE WHILE LOOP -->
                                <div class="col-lg-4 col-md-6 text-center">
                                    <div class="single-product-item">
                                        <div class="product-image">
                                        
                                            
                                            <?php 
                                            // If the image is not available then we display the message.
                                            if($image_name == "")
                                            {
                                                print "<div class='error' style='color:red;'>Image not Available!!</div>";
                                            }
                                            else
                                            {
                                                //Image available
                                                ?>
                                                <img src="<?php echo SITEURL; ?>images/products/<?php echo $image_name; ?>" alt="">
                                                <?php
                                            }
                                            ?>
                                        </div>
                                        <h3><?php echo $tittle; ?></h3>
                                        <p class="product-price"><span><?php print $description; ?></span><?php print $price; ?></p>
                                        <a href="add-to-cart.php?id=<?php echo $id; ?>" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
                                    </div>
                                </div>
                            

                                <?php
                            } // End of while loop
                        }
                        else
                        {
                            // Product not available.
                            echo "<div style='max-width: 400px; margin: 40px auto; padding: 20px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; text-align: center; font-weight: bold;' class='error text-center'>Product Not Found.</div>";
                        }
                        ?>

	            </div>
		    </div>
	    </div>

        


            
            
         




		
		<!-- end error section -->
        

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