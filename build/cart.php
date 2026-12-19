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
		
	
	if (isset($_POST['cancel_order'])) {
    $table_name = "tbl_cart"; // Name of the table to delete all items from
    $image_dir  = "images//"; // Folder where image_name files are stored (optional)

    // 1. Optional: Fetch image_name values first so you can delete image files from disk
    $img_query = mysqli_query($conn, "SELECT image_name FROM $table_name WHERE image_name != ''");
    if ($img_query) {
        while ($row = mysqli_fetch_assoc($img_query)) {
            $file_path = $image_dir . basename($row['image_name']);
            if (!empty($row['image_name']) && file_exists($file_path)) {
                @unlink($file_path);
            }
        }
    }

    // 2. Remove all rows (including image_name, price, title, qty) from the table
    // Use DELETE FROM if foreign keys are attached; use TRUNCATE TABLE to wipe & reset IDs
    $sql = "DELETE FROM $table_name";

    if (mysqli_query($conn, $sql)) {
        // Clear session variables as well
        unset($_SESSION['cart'], $_SESSION['subtotal'], $_SESSION['shipping'], $_SESSION['total']);

        $_SESSION['flash_message'] = [
            'type' => 'success',
            'text' => 'All items (title, price, qty, and image_name) have been removed from the database.'
        ];
    } else {
        $_SESSION['flash_message'] = [
            'type' => 'danger',
            'text' => 'Database error while removing items: ' . mysqli_error($conn)
        ];
    }

    header('Location: cart.php');
    exit();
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
		
	</div>
	<!-- end breadcrumb section -->

	<!-- cart -->
	<form action="" method="POST">
		<div class="cart-section mt-50 mb-60">
			<div class="container">
				<div class="row">
					<div class="col-lg-8 col-md-12">
						<div class="cart-table-wrap">
							<table class="cart-table">
								<thead class="cart-table-head">
									<tr class="table-head-row">
										<th class="product-remove">Action</th>
										<th class="product-image">Product Image</th>
										<th class="product-name">Name</th>
										<th class="product-price">Price</th>
										<th class="product-quantity">Quantity</th>
										<th class="product-total">Total</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									// 1. HANDLE QUANTITY UPDATE VIA DATABASE
									if(isset($_POST['update_cart']))
									{
										if(isset($_POST['qty']))
										{
											foreach($_POST['qty'] as $cart_id => $new_qty)
											{
												$cart_id = intval($cart_id);
												$new_qty = intval($new_qty);
												
												if($new_qty > 0)
												{
													$update_sql = "UPDATE tbl_cart SET qty = $new_qty WHERE id = $cart_id";
													mysqli_query($conn, $update_sql);
												}
											}
											echo "<script>window.location.href='cart.php';</script>";
										}
									}

									// 2. HANDLE ITEM DELETION VIA DATABASE
									if(isset($_GET['remove_id']))
									{
										$remove_id = intval($_GET['remove_id']);
										$delete_sql = "DELETE FROM tbl_cart WHERE id = $remove_id";
										mysqli_query($conn, $delete_sql);
										echo "<script>window.location.href='cart.php';</script>";
									}

									// 3. FETCH CART ITEMS FROM DATABASE
									$cart_sql = "SELECT * FROM tbl_cart";
									$cart_res = mysqli_query($conn, $cart_sql);
									$count = mysqli_num_rows($cart_res);

									$subtotal = 0;

									if($count > 0)
									{
										while($row = mysqli_fetch_assoc($cart_res))
										{
											$cart_id = $row['id'];
											$title = $row['tittle'];
											$price = $row['price'];
											$image_name = $row['image_name'];
											$qty = $row['qty']; 
											
											$total_item_price = $price * $qty;
											$subtotal += $total_item_price;
											?>
											
											<tr class="table-body-row">
												<!-- Delete Button (X) on the Left -->
												<td class="product-remove">
													<a href="cart.php?remove_id=<?php echo $cart_id; ?>" onclick="return confirm('Are you sure you want to remove this item?');">
														<i class="far fa-window-close" style="color: red;"></i>
													</a>
												</td>

												<!-- Product Image -->
												<td class="product-image">
													<?php
													//NO image for the product display the image. 
													if($image_name == "") {
														echo "<span>No Image</span>";
													} else { 
														// Image is available and display.
														?>
														
														<img src="<?php echo SITEURL; ?>images/products/<?php echo $image_name; ?>" alt="">
														<img src="<?php echo SITEURL; ?>images/s_product/<?php echo $image_name; ?>" alt="">
													<?php } 
													?>
												</td>

												<!-- Product Details -->
												<td class="product-name"><?php echo $title; ?></td>
												<td class="product-price">TZs <?php echo number_format($price, 2); ?></td>
												
												<!-- Editable Quantity Input -->
												<td class="product-quantity">
													<input type="number" name="qty[<?php echo $cart_id; ?>]" value="<?php echo $qty; ?>" min="1" style="width: 60px; text-align: center;">
												</td>
												
												<td class="product-total">TZS <?php echo number_format($total_item_price, 2); ?></td>
											</tr>
											
											<?php
										}
									}
									else
									{
										echo '<tr><td colspan="6" class="text-center" style="padding: 30px; color: #070001; background: #f87474;">Your cart is empty,<br> You can go back to shop.</td></tr>';
									}
									?>
								</tbody>
							</table>
						</div>
					</div>

					<!-- Cart Totals Summation Section -->
					<div class="col-lg-4">
						<div class="total-section">
							<table class="total-table">
								<thead class="total-table-head">
									<tr class="table-total-row">
										<th>Total</th>
										<th>Price</th>
									</tr>
								</thead>
								<tbody>
									<tr class="total-data">
										<td><strong>Subtotal: </strong></td>
										<td>TZs <?php echo number_format($subtotal, 2); ?></td>
									</tr>
									<tr class="total-data">
										<td><strong>Shipping: </strong></td>
										<td>TZs <?php echo ($subtotal > 0) ? '45.00' : '0.00'; ?></td>
									</tr>
									<tr class="total-data">
										<td><strong>Total: </strong></td>
										<td><strong>TZs <?php echo ($subtotal > 0) ? number_format($subtotal + 45, 2) : '0.00'; ?></strong></td>
									</tr>
								</tbody>
							</table>
							<div class="cart-buttons" style="margin-top: 20px;">
								<button type="submit" name="update_cart" class="boxed-btn" style="background: #f28123; border: none; cursor: pointer; color: #fff; width: 100%; margin-bottom: 10px; padding: 12px; text-align: center;">Update Cart.</button>
								<a href="checkout.php" class="boxed-btn black" style="display: block; text-align: center;">Check Out</a>
								<button type="submit" name="cancel_order" class="boxed-btn" style="background: #b82121; border: none; cursor: pointer; color: #fff; width: 100%; margin-bottom: 10px; padding: 12px; text-align: center; margin-top: 10px;">Cancel Order.</button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</form>
	<!-- end cart -->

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