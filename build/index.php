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
        $_SESSION['no-login-message'] = "<div class='error' role='alert' style='max-width: 340px; width: 100%; 
                margin: 0 auto 16px; padding: 10px 14px; border-radius: 6px; font-size: 0.9rem;
                line-height: 1.4; text-align: center; box-sizing: border-box;
                background-color: rgba(252, 114, 114, 0.25); border: 0.5px  #6d6c6c;
                color: #da0000;'>
                Log in First.
                </div>";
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
	<title>YHWH GROUP</title>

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
	<link rel="stylesheet" href="assets/css/main.css?v=<?= filemtime('assets/css/main.css') ?>">
	<link rel="stylesheet" href="css/carousel.css">
	<!-- responsive -->
	<link rel="stylesheet" href="assets/css/responsive.css">
	<style>
		
	</style>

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
						 <?php 
                    if(isset($_SESSION['login'])){
                    echo $_SESSION['login'];  //displaying session message
                    unset ($_SESSION['login']); //removing session message
					}
                    ?>

						<!-- menu start -->
						<nav class="main-menu">
							<ul>
								<li><a href="<?php echo SITEURL; ?>build/log-out.php">Log Out</a></li>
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

<section class="slideshow" aria-label="Featured destinations">
	<?php 
						  //Create SQL Query to display Categories from data base.
						    $sql = "SELECT * FROM tbl_carousel WHERE active='Yes' && featured='Yes' LIMIT 8";

							// Execute the query

							$res = mysqli_query($conn, $sql);
							// Count rows to check whether the category is available.

							$count = mysqli_num_rows($res);

							if($count>0)
								{
									//category available
									while($row=mysqli_fetch_assoc($res))
										{
											// get all the details from the data base like ID,TITTLE,IMAGE and IMAGE NAME
											 $id = $row['id'];
											 $title = $row['title'];
											 $description = $row['description'];
											 $image_name = $row['image_name'];
												?>
										
												<div class="slide is-active"
													role="img"
													aria-label="Mountain landscape at sunset"
													style="background-image: url('<?php echo SITEURL; ?>images/home/<?php echo $image_name; ?>')">
													<?php 
																// If the image is not available then we display the message.
																  if($image_name=="")
																	{
																		//Display the message
																		  print "<div class='error' style='color:red;'>Image not Available!!</div>";
																	}
																	/*else
																		{
																			//Display the image.
																			  ?>
																			  	<img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt=""></a>
																			  <?php
																		}*/
																?>
																
																<div class="slide-copy">
															<h1 style="color: #fff;"><?php echo $title; ?></h1>
															<p style="color: #fff;"><?php echo $description; ?></p>
															<a href="<?php echo SITEURL; ?>build/product-category.php" class="cart-btn"><i class="fas fa-shopping-cart"></i>Explore More</a>
														</div>
														</div>
																		
										
												<?php
										}
								}
								else
									{
										// category not available.
										echo "<div class='error' style='color:red;'>Category not Available!</div>";
									}
						
						?>
			
    
    

    <div class="controls" aria-label="Slideshow controls">
      <button type="button" class="previous" aria-label="Previous slide">‹</button>
      <button type="button" class="next" aria-label="Next slide">›</button>
    </div>
    <div class="indicators" aria-label="Choose a slide"></div>
  </section>


	<!-- features list section -->
	<div class="list-section pt-80 pb-80">
		<div class="container">

			<div class="row">
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-shipping-fast"></i>
						</div>
						<div class="content">
							<h3>Free Shipping</h3>
							<p>When order over $75</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
					<div class="list-box d-flex align-items-center">
						<div class="list-icon">
							<i class="fas fa-phone-volume"></i>
						</div>
						<div class="content">
							<h3>24/7 Support</h3>
							<p>Get support all day</p>
						</div>
					</div>
				</div>
				<div class="col-lg-4 col-md-6">
					<div class="list-box d-flex justify-content-start align-items-center">
						<div class="list-icon">
							<i class="fas fa-sync"></i>
						</div>
						<div class="content">
							<h3>Refund</h3>
							<p>Get refund within 3 days!</p>
						</div>
					</div>
				</div>
			</div>

		</div>
	</div>
	<!-- end features list section -->

	<!-- product section -->
	<div class="product-section mt-80 mb-80">
	<div class="container">
		<div class="row">
			<div class="col-lg-8 offset-lg-2 text-center">
				<div class="section-title">	
					<h3><span class="orange-text">Our</span> Categories</h3>
					<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
				</div>
			</div>
		</div>
		<div class="row">
						<?php 
						  //Create SQL Query to display Categories from data base.
						    $sql = "SELECT * FROM tbl_category WHERE active='Yes' && featured='Yes' LIMIT 3";

							// Execute the query

							$res = mysqli_query($conn, $sql);
							// Count rows to check whether the category is available.

							$count = mysqli_num_rows($res);

							if($count>0)
								{
									//category available
									while($row=mysqli_fetch_assoc($res))
										{
											// get all the details from the data base like ID,TITTLE,IMAGE and IMAGE NAME
											 $id = $row['id'];
											 $categorytitle = $row['categorytitle'];
											 $image_name = $row['image_name'];
												?>
										
													<div class="col-lg-4 col-md-6 text-center">
														<div class="single-product-item">
															<div class="product-image">
																<?php 
																// If the image is not available then we display the message.
																  if($image_name=="")
																	{
																		//Display the message
																		  print "<div class='error' style='color:red;'>Image not Available!!</div>";
																	}
																	else
																		{
																			//Display the image.
																			  ?>
																			  	<a href="<?php echo SITEURL; ?>build/product-category.php?category_id=<?php echo $id; ?>"><img src="<?php echo SITEURL; ?>images/category/<?php echo $image_name; ?>" alt=""></a>
																			  <?php
																		}
																?>
																
																</div>
																 	<h3><?php echo $categorytitle; ?></h3>
																<p class="product-price"><span></span></p>
																<a href="<?php echo SITEURL; ?>build/product-category.php?category_id=<?php echo $id; ?>" class="cart-btn"><i class="fas fa-shopping-cart"></i>Explore More</a>
														</div>
													</div>
																		
										
												<?php
										}
								}
								else
									{
										// category not available.
										echo "<div class='error' style='color:red;'>Category not Available!</div>";
									}
						
						?>
			
		
	
			</div>
		</div>
	</div>
	<!-- end product section -->

	<!-- advertisement section -->
	<?php
// Fetch active (and optionally featured) video record from tbl_videos

 
	// Create SQL query to all the Videos from Data base
		$sql = "SELECT * FROM tbl_videos WHERE active = 'Yes' ORDER BY id  LIMIT 1"; 

		// Execute the query
		$res = mysqli_query($conn, $sql);

		// Count rows to check whether we have videos or not
			$count = mysqli_num_rows($res);

			//Cretae serial number variable and set default value as 1
					

			if($count>0)
				{
					// We have videos in the data base
					//Get all the videos from data base and display
						while($row=mysqli_fetch_assoc($res))
							{
								//Get the value for individual column
										$id = $row['id']; 
										$title = $row['title'];
										$description = $row['description'];
										$video_name = $row['video_name'];
										
										
										?> 
										<div class="abt-section mb-60">
											<div class="container">
												<div class="row">
													<div class="col-lg-6 col-md-12">
														<div class="asbt-bg" style="position: relative; overflow: hidden;">
															
																<video style="width: 100%; height: 100%; min-height: 320px; object-fit: cover; display: block;" src="<?php echo SITEURL; ?>images/videos/<?php echo $video_name; ?>" controls>
															
														</div>
													</div>
													<div class="col-lg-6 col-md-12">
														<div class="abt-text">
															<p class="top-sub"></p>
															<h2><?php echo $title; ?></h2>
															<p><?php echo $description; ?>.</p>
															<a href="about.php" class="boxed-btn mt-4">know more</a>
														</div>
													</div>
												</div>
											</div>
										</div>


										<?php
							}
				}
				else{
					//News not added in the data base
					echo "<tr> <td colspan='7' class='error' style='color: #3204fd;'>NEWS NOT ADDED YET.</td></tr>";
				}

?>
	<!-- end advertisement section -->

	 <!-- All-product-section  (carousel) start -->
<section style="margin-top: 1px;" class="ep-carousel" id="all-products" data-autoplay="4500">
  <div class="ep-carousel__inner">
    <header class="ep-carousel__header">
      <div>
        <h2 class="ep-carousel__title">All Product Items</h2>
      </div>

      <div class="ep-carousel__nav">
        <button type="button" class="ep-carousel__btn" data-ep-prev aria-label="Previous products">&lsaquo;</button>
        <button type="button" class="ep-carousel__btn" data-ep-next aria-label="Next products">&rsaquo;</button>
      </div>
    </header>

    <div class="ep-carousel__viewport" tabindex="0" aria-roledescription="carousel">
      <div class="ep-carousel__track" data-ep-track>
        <!-- PHP LOOP TARGET: repeat <article class="ep-card"> per MySQL row -->

        <?php  
        // Geting Products All products in the Database which are featured and active.
        $sql2 = "SELECT * FROM tbl_products WHERE featured='Yes' && active='Yes' ";

        // EXECUTE THE QUERY
        $res2 = mysqli_query($conn, $sql2);

        //Count Rows.
        $count2 = mysqli_num_rows($res2);

        //Check whether Products available or not.
        if($count2>0)
        {
            //Products Available and display.
            while($row=mysqli_fetch_assoc($res2))
            {
                // Get all the Values.
                $id = $row['id'];
                $tittle = $row['tittle'];
                $description = $row['description'];
                $price = $row['price'];
                $status = $row['status'];
                $image_name = $row['image_name'];

                ?>	

                <article class="ep-card" data-product-id="<?php echo $id; ?>">
                  <a href="single-product.php?id=<?php echo $id; ?>" class="ep-card__media">
                    <span class="ep-badge ep-badge--new"><?php echo $status; ?></span>
                    <?php 
					 
                    if($image_name=="")
                    {
                        echo "<div class='error'>Image not available</div>";
                    }
                    else
                    {
                        ?>
                        <img src="<?php echo SITEURL; ?>images/products/<?php echo $image_name; ?>" alt="<?php echo $tittle; ?>"></a>
                        <?php
                    }
                    ?>
                  </a>
                  <div class="ep-card__body">
				<?php
$sql = "SELECT categorytitle FROM tbl_products WHERE id = $id";
$res = mysqli_query($conn, $sql);

if ($res && mysqli_num_rows($res) > 0) {
    $row = mysqli_fetch_assoc($res);
    ?>
    <span class="ep-card__category"><?php echo $row['categorytitle']; ?></span>
    <?php
}
?>
                    <h3 class="ep-card__title"><a href="#?id=<?php echo $id; ?>"><?php echo $tittle; ?></a></h3>
                    <div class="ep-card__price">
                      <strong>$<?php echo $price; ?></strong>
                    </div>
                    <div class="ep-card__actions">
						
                      <button type="button" class="ep-btn-cart" data-add-cart><a href="add@cart.php?id=<?php echo $id; ?>" class="ep-btn-cart" data-add-cart><i class="fas fa-shopping-cart"></i> Add to Cart</a></button>
                      <button type="button" class="ep-btn-icon" data-wishlist aria-label="Save <?php echo $tittle; ?>">&hearts;</button>
                    </div>
                  </div>
                </article>

                <?php
            }
        }
        else
        {
            //Products not available and display Message.
            echo "<div class='error' style='color:red;'>Products not available</div>";
        }
        ?>

      </div>
    </div>

    <div class="ep-carousel__dots" data-ep-dots></div>
  </div>
</section>
<!-- All-product-section  (carousel) end -->
	
	
	<!-- latest news -->
	<div class="latest-news pt-150 pb-150">
		<div class="container">

			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">	
						<h3><span class="orange-text">Our</span> News</h3>
						<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Aliquid, fuga quas itaque eveniet beatae optio.</p>
					</div>
				</div> 
			</div>


			<div class="row">
				
<?php 
					
	//Create SQL Query to display Categories from data base.
	$sql = "SELECT * FROM tbl_news WHERE active='Yes' && featured='Yes' LIMIT 3";

	// Execute the query

	$res = mysqli_query($conn, $sql);
	// Count rows to check whether the category is available.

	$count = mysqli_num_rows($res);

	if($count>0)
	{
		//category available
		while($row=mysqli_fetch_assoc($res))
		{
			// get all the details from the data base like ID,TITTLE,IMAGE and IMAGE NAME
				$id = $row['id'];
				$title = $row['title'];
				$time = $row['time'];
				$description = $row['description'];
				$image_name = $row['image_name'];

				?>

								
				<div class="col-lg-4 col-md-6">
					<div class="single-latest-news">
						<a href="single-news.php?id=<?php echo $id; ?>">
						<div class="latest-news-bg news-bg-1" style="background-image: url('<?php echo SITEURL; ?>images/news/<?php echo $image_name; ?>');"></div></a>
						<div class="news-text-box">
							<h3><a href="single-news.php?id=<?php echo $id; ?>"><?php echo $title; ?></a></h3>
							<p class="blog-meta">
								<span class="author"><i class="fas fa-user"></i> Admin</span>
								<span class="date"><i class="fas fa-calendar"></i><?php echo $time; ?></span>
							</p>
							<p class="excerpt" style="color: #777; font-size: 16px; line-height: 1.6; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical;">
								<?php echo $description; ?>
							</p>
							<a href="single-news.php?id=<?php echo $id; ?>" class="read-more-btn" style="background-color: #39bd00; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;"> 
								Get details <i class="fas fa-angle-right"></i>
							</a>
						</div>
					</div>
				</div>
									
								
									
				<?php

		}
	}

?>
			
				
			</div>	 
			<div class="row">
				<div class="col-lg-12 text-center">
					<a href="news.php" class="boxed-btn">More News</a>
				</div>
			</div>	
			
		</div>
	</div>
	<!-- end latest news -->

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
	<script>
    const slides = [...document.querySelectorAll(".slide")];
    const indicators = document.querySelector(".indicators");
    let activeIndex = 0;

    slides.forEach((_, index) => {
      const button = document.createElement("button");
      button.type = "button";
      button.setAttribute("aria-label", `Show slide ${index + 1}`);
      button.addEventListener("click", () => showSlide(index));
      indicators.append(button);
    });

    const indicatorButtons = [...indicators.querySelectorAll("button")];

    function showSlide(index) {
      activeIndex = (index + slides.length) % slides.length;
      slides.forEach((slide, i) => {
        slide.classList.toggle("is-active", i === activeIndex);
      });
      indicatorButtons.forEach((button, i) => {
        if (i === activeIndex) {
          button.setAttribute("aria-current", "true");
        } else {
          button.removeAttribute("aria-current");
        }
      });
    }

    document.querySelector(".previous").addEventListener("click", () => {
      showSlide(activeIndex - 1);
    });
    document.querySelector(".next").addEventListener("click", () => {
      showSlide(activeIndex + 1);
    });

    showSlide(0);
    window.setInterval(() => {
      if (!document.hidden) showSlide(activeIndex + 1);
    }, 5000);




	(() => {
  const root = document.querySelector("#all-products");
  if (!root) return;

  const track = root.querySelector("[data-ep-track]");
  const viewport = root.querySelector(".ep-carousel__viewport");
  const prevBtn = root.querySelector("[data-ep-prev]");
  const nextBtn = root.querySelector("[data-ep-next]");
  const dotsEl = root.querySelector("[data-ep-dots]");
  const autoplayMs = Number(root.dataset.autoplay || 0);

  let page = 0;
  let timer = null;

  const getCards = () => Array.from(track.children).filter((el) => el.matches(".ep-card"));

  const getPerView = () => {
    const raw = getComputedStyle(root).getPropertyValue("--ep-per-view").trim();
    return Math.max(1, parseInt(raw, 10) || 1);
  };

  const getGap = () => {
    const raw = getComputedStyle(root).getPropertyValue("--ep-gap").trim();
    return parseFloat(raw) || 0;
  };

  const getPageCount = () => {
    const total = getCards().length;
    return Math.max(1, Math.ceil(total / getPerView()));
  };

  const buildDots = (count) => {
    dotsEl.innerHTML = "";
    for (let i = 0; i < count; i += 1) {
      const btn = document.createElement("button");
      btn.type = "button";
      btn.className = "ep-carousel__dot";
      btn.dataset.page = String(i);
      btn.setAttribute("aria-label", `Go to slide ${i + 1}`);
      btn.setAttribute("aria-current", i === page ? "true" : "false");
      dotsEl.appendChild(btn);
    }
  };

  const positionTrack = () => {
    const cards = getCards();
    const pages = getPageCount();
    page = Math.min(Math.max(page, 0), pages - 1);

    if (!cards.length) {
      track.style.transform = "translate3d(0, 0, 0)";
      buildDots(0);
      return;
    }

    const perView = getPerView();
    const cardWidth = cards[0].getBoundingClientRect().width;
    const step = (cardWidth + getGap()) * perView;
    const maxOffset = Math.max(0, track.scrollWidth - viewport.clientWidth);
    const offset = Math.min(page * step, maxOffset);

    track.style.transform = `translate3d(-${offset}px, 0, 0)`;
    buildDots(pages);
  };

  const goTo = (nextPage) => {
    const pages = getPageCount();
    page = (nextPage + pages) % pages;
    positionTrack();
  };

  const startAutoplay = () => {
    stopAutoplay();
    if (autoplayMs > 0) {
      timer = window.setInterval(() => goTo(page + 1), autoplayMs);
    }
  };

  const stopAutoplay = () => {
    if (timer) {
      window.clearInterval(timer);
      timer = null;
    }
  };

  prevBtn?.addEventListener("click", () => { goTo(page - 1); startAutoplay(); });
  nextBtn?.addEventListener("click", () => { goTo(page + 1); startAutoplay(); });

  dotsEl?.addEventListener("click", (e) => {
    const dot = e.target.closest("[data-page]");
    if (dot) {
      goTo(Number(dot.dataset.page));
      startAutoplay();
    }
  });

  viewport?.addEventListener("keydown", (e) => {
    if (e.key === "ArrowLeft") { goTo(page - 1); startAutoplay(); }
    if (e.key === "ArrowRight") { goTo(page + 1); startAutoplay(); }
  });

  // Pause auto-slide on hover/focus
  root.addEventListener("mouseenter", stopAutoplay);
  root.addEventListener("mouseleave", startAutoplay);
  root.addEventListener("focusin", stopAutoplay);
  root.addEventListener("focusout", startAutoplay);

  // Touch swipe
  let startX = 0;
  viewport?.addEventListener("touchstart", (e) => {
    startX = e.touches[0].clientX;
    stopAutoplay();
  }, { passive: true });

  viewport?.addEventListener("touchend", (e) => {
    const delta = e.changedTouches[0].clientX - startX;
    if (Math.abs(delta) > 45) goTo(page + (delta < 0 ? 1 : -1));
    startAutoplay();
  }, { passive: true });

  // Button feedback + custom events for PHP/AJAX cart integration
  track.addEventListener("click", (e) => {
    const card = e.target.closest(".ep-card");
    if (!card) return;
    const productId = card.dataset.productId;

    const cartBtn = e.target.closest("[data-add-cart]");
    if (cartBtn) {
      cartBtn.textContent = "Added";
      cartBtn.classList.add("is-added");
      root.dispatchEvent(new CustomEvent("ep:cart", { detail: { productId }, bubbles: true }));
      window.setTimeout(() => {
        cartBtn.textContent = "Add To Cart";
        cartBtn.classList.remove("is-added");
      }, 1100);
    }

    const wishBtn = e.target.closest("[data-wishlist]");
    if (wishBtn) {
      wishBtn.classList.toggle("is-saved");
      root.dispatchEvent(new CustomEvent("ep:wishlist", {
        detail: { productId, saved: wishBtn.classList.contains("is-saved") },
        bubbles: true
      }));
    }
  });

  window.addEventListener("resize", positionTrack);
  positionTrack();
  startAutoplay();
})();
  </script>

</body>
</html>



