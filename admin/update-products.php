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
        header('location:'.SITEURL. 'admin/login.php');
    }


    // UPDATE +
    // ===================================================== // UPDATE PRODUCT START // ===================================================== // Check whether ID is set 
    if (isset($_GET['id']) && is_numeric($_GET['id'])) { 
    // Get product ID 
    $id = (int) $_GET['id']; 
    // ================================================= // GET PRODUCT FROM DATABASE // ================================================= 
    $sql2 = "SELECT * FROM tbl_products WHERE id = $id"; 
    $res2 = mysqli_query($conn, $sql2); 
    if (!$res2) { die("Database Error: " . mysqli_error($conn)); }
    // Check whether product exists 
    if (mysqli_num_rows($res2) == 0) 
    { $_SESSION['update'] = "<div class='error'> Product not found. </div>"; 
    header('location:' . SITEURL . 'admin/manage-products.php'); exit(); 
    }
    // Get product information 
    $row2 = mysqli_fetch_assoc($res2); 
    // ================================================= // CURRENT PRODUCT DATA // ================================================= 
    $tittle = $row2['tittle']; 
    $description = $row2['description']; 
    $price = $row2['price']; 
    $current_image = $row2['image_name']; 
    $current_category = $row2['category_id']; 
    $categorytitle = $row2['categorytitle'];
    $status = $row2['status'];
    $featured = $row2['featured']; 
    $active = $row2['active']; 
    // ================================================= // CHECK WHETHER UPDATE BUTTON WAS CLICKED // ================================================= 
    if (isset($_POST['submit'])) { 
    // --------------------------------------------- // GET FORM DATA // --------------------------------------------- 
    $tittle = mysqli_real_escape_string( $conn, $_POST['tittle'] ?? '' ); 
    $description = mysqli_real_escape_string( $conn, $_POST['description'] ?? '' ); 
    $price = $_POST['price'] ?? 0; 

    $category_data = $_POST['category_data'] ?? '';
    $parts = explode('|', $category_data, 2);

    $category_id = (int) ($parts[0] ?? 0);
    $categorytitle = $parts[1] ?? '';
    $status = $_POST['status'] ?? '';
    $featured = $_POST['featured'] ?? 0; $active = $_POST['active'] ?? 0; 
    // Keep the existing image by default 
    $image_name = $current_image; 
    // ================================================= // IMAGE UPLOAD // ================================================= 
    if (isset($_FILES['image']) && $_FILES['image']['error'] != UPLOAD_ERR_NO_FILE) { 
    // Get uploaded image name 
    $uploaded_image_name = $_FILES['image']['name']; 
    if ($uploaded_image_name != "") { 
    // Get file extension 
    $temp = explode('.', $uploaded_image_name); 
    $ext = strtolower(end($temp)); 
    // Create new image name 
    $new_image_name = "product_name_" . rand(100, 999) . "." . $ext; 
    // Source path 
    $source_path = $_FILES['image']['tmp_name']; 
    // Destination path 
    $destination_path = "../images/products/" . $new_image_name; 
    // Check products folder 
    if (!file_exists("../images/products/")) 
        { die("Products folder does not exist."); 
    }
        // Upload image 
        $upload = move_uploaded_file( $source_path, $destination_path ); 
        // Check whether image uploaded 
        if ($upload == false) 
        { $_SESSION['upload'] = "<div style='color:#d10000;' class='error'> Image not uploaded. </div>";
        header( 'location:' . SITEURL . 'admin/update-products.php?id=' . $id ); 
        exit(); } 
        // ================================================= // DELETE OLD IMAGE // ================================================= 
        if ($current_image != "") 
        { 
            $remove_path = "../images/products/" . $current_image; 
        // Only delete if old image exists 
        if (file_exists($remove_path)) 
        { 
            $remove = unlink($remove_path); 
        if ($remove == false) 
        { 
            $_SESSION['remove_failed'] = "<div style='color:#d10000;' class='error'> Failed To Remove The Current Image. </div>"; 
            header( 'location:' . SITEURL . 'admin/update-products.php?id=' . $id );
                exit(); 
                }
            } 
        } 
        // Use new image name 
        $image_name = $new_image_name; 
        } 
    } 
        // ================================================= // UPDATE DATABASE // ================================================= 
        $sql3 = "UPDATE tbl_products SET 
        tittle = '$tittle', 
        description = '$description', 
        price = '$price', 
        image_name = '$image_name', 
        category_id = '$category_id',
        categorytitle = '$categorytitle',
        status = '$status', 
        featured = '$featured', 
        active = '$active' 
        WHERE id = $id";
            // Execute query 
            $res3 = mysqli_query($conn, $sql3);
            // ================================================= // CHECK UPDATE // ================================================= 
            if ($res3 == true) { 
            $_SESSION['update'] = "<div style='color:green;' class='success'> Product updated successfully. </div>"; 
            header( 'location:' . SITEURL . 'admin/manage-products.php' ); 
            exit(); 
            } else 
            { 
                $_SESSION['update'] = "<div class='error'> Product not updated. <br> " . mysqli_error($conn) . " </div>"; 
                header( 'location:' . SITEURL . 'admin/update-products.php?id=' . $id );
                    exit(); 
                    } 
                } 
            } 
            // ===================================================== // NO ID PROVIDED // ===================================================== 
            else { 
                header( "location:" . SITEURL . "admin/manage-products.php" ); 
                exit(); 
                } 
                // ===================================================== // UPDATE PRODUCT ENDS // =====================================================

    // UPDATE -

    


 //echo " Hellow world";

        



?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>
        Manage Products - YHWH GROUP⚡🔦</title>
    <style>
         table tr td {
            padding: 5%;
            color: black;
            margin: 6px;
            justify-content: space-between;
        }
        
    </style>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>



       
                <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-hashtag me-2"></i>YHWH GROUP</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Richard Moshi</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                    <a href="index.php" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>DASHBORD</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"><i class="fa fa-laptop me-2"></i>ADMIN</a>
                        <div class="dropdown-menu bg-transparent border-0">
                            <a href="manage-admin.php" class="dropdown-item">MANAGE ADMIN</a>
                        </div>
                    </div>
                    <a href="manage-users.php" class="nav-item nav-link"><i class="fa fa-users"></i>MANAGE USERS</a>
                    <a href="manage-products.php" class="nav-item nav-link"><i class="fa fa-bars"></i>MANAGE PRODUCTS</a>
                    <a href="category.php" class="nav-item nav-link"><i class="fa fa-table me-2"></i>INSERT CATEGORY</a>
                    <a href="chart.html" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>VIEW SALES CHARTS</a>
                    
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-hashtag"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <form class="d-none d-md-flex ms-4">
                    <input class="form-control border-0" type="search" placeholder="Search">
                </form>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-envelope me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Message</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                                    <div class="ms-2">
                                        <h6 class="fw-normal mb-0">Jhon send you a message</h6>
                                        <small>15 minutes ago</small>
                                    </div>
                                </div>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all message</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="fa fa-bell me-lg-2"></i>
                            <span class="d-none d-lg-inline-flex">Notificatin</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Profile updated</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">New user added</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item">
                                <h6 class="fw-normal mb-0">Password changed</h6>
                                <small>15 minutes ago</small>
                            </a>
                            <hr class="dropdown-divider">
                            <a href="#" class="dropdown-item text-center">See all notifications</a>
                        </div>
                    </div>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">Richard Moshi</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-light border-0 rounded-0 rounded-bottom m-0">
                            <a href="#" class="dropdown-item">My Profile</a>

                            <a href="log-out.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
             <?php 
                if(isset($_SESSION['add'])){
                echo $_SESSION['add'];  //displaying session message
                unset ($_SESSION['add']); //removing session message
                }
                    

                
                
             ?>
            <!-- Navbar End -->

                <div class="main-content">
                    <div class="wrapper">
                        <h1 style="margin-left: 20px; margin-top: 20px;">Update Product</h1>
                        <p style="margin-left: 20px; color: #000;">Fill Product Details Below</p>
                       
                        <hr style="color: #00fd00;height: 2px;">

                        <br><br>

                        <!-- Add product form start -->
                         <form action="" method="POST" enctype="multipart/form-data">
                            <table>
                                <tr>
                                    <td>Tittle:</td>
                                    <td>
                                        <input style="margin-left: 30px;" type="text" name="tittle"  value="<?php echo $tittle; ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Description</td>
                                    <td>
                                        <textarea name="description" cols="28" rows="3" ><?php echo $description; ?></textarea>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Product price</td>
                                    <td>
                                        <input type="text" name="price" placeholder="Product Price" value="<?php echo $price; ?>">
                                    </td>
                                </tr>

                                <tr>
                                    <td>Current Image</td>
                                    <td>
                                        <?php 
                                        
                                        // Displaying the image 

                                        // Check whether the image is available or not and display it
                                            If($current_image == "")
                                            {
                                                //No image.
                                                echo "<div class='error' style='color: #a30000;'>Image Unknown.</div>";

                                            }
                                            else{
                                                //Image available and we display

                                                ?>
                                                    <img src="<?php echo SITEURL; ?>images/products/<?php echo $current_image; ?>" width="100px" >

                                                <?php
                                            }
                                        
                                        
                                        
                                        
                                        ?>
                                    </td>
                                </tr>

                                    <tr>
                                    <td>Chane Image</td>
                                    <td>
                                        <input style="margin-left: 30px;"  type="file" name="image">
                                    </td>
                                </tr>
                                 
                                <tr>
                                    <td>Product Categoory</td>
                                    <td>
                                        <select name="category_data" >
                                            
                                            <?php  
                                                // create php code to display categories from data base.
                                                // 1. create sql query to get all active categories from data base.
                                                    $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
                                                    //execute the query
                                                    $res = mysqli_query($conn, $sql);

                                                    //count the rows to check whether we have categories or not.
                                                        $count = mysqli_num_rows($res);
                                                            // If count is greater than zero, we have categories else we do not have categories.
                                                                if($count>0)
                                                                    {
                                                                        // We haave the categories
                                                                        while($row=mysqli_fetch_assoc($res))
                                                                            {
                                                                                 // 2. display them on drop down.
                                                                                // Get all the details from data base
                                                                                    $cat_id = (int) $row['id'];
                                                                                    $cat_title = $row['categorytitle'];
                                                                                    $option_val = htmlspecialchars($cat_id . '|' . $cat_title, ENT_QUOTES, 'UTF-8');
                                                                                    ?>

                                                                                        <option value="<?php echo $option_val; ?>"><?php echo $cat_title; ?></option>

                                                                                    <?php
            
                                                                            }

                                                                    }
                                                                    else{
                                                                        // We do not have the categories
                                                                         
                                                                            echo "<option value='0'>No Category Found</option>";
                                                                     
                                                                    }

                                                ?>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Status</td>
                                    <td>
                                        <input type="text" name="status" cols="28" rows="3" value="<?php echo $status; ?>">
                                    </td>
                                </tr>


                                <tr>
                                    <td style="justify-content: space-between;margin: 6px;">Featured: </td>
                                        <td style="margin-left: 4px;">
                                            <input <?php if($featured=="Yes") {echo "checked";} ?> style="margin-left: 30px;" type="radio" name="featured" value="Yes">Yes
                                            <input <?php if($featured=="No") {echo "checked";} ?> style="margin-left: 30px;" type="radio" name="featured" value="No">No
                                        </td>
                                </tr>

                                <tr>
                                    <td>Active:</td>
                                        <td>
                                            <input <?php if($active=="Yes") {echo "checked";} ?> style="margin-left: 30px;" type="radio" name="active" value="Yes">Yes
                                            <input <?php if($active=="No") {echo "checked";} ?> style="margin-left: 30px;" type="radio" name="active" value="No">No
                                        </td>
                                </tr>
                                <tr>
                                    <td colspan="2">
                                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" name="submit" value="Update-product" class="btn-secondary">Update Product</button>
                                    </td>
                                </tr>
                                    <?php 
                                    
                                                  
                                    
                                    ?>

                            </table>
                            
                         </form>
                         


                        <!-- Add Product form ends -->

                    </div>
                </div>





            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template is free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>




