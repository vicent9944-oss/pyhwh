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

             //SQL TO ADD BRANDS IN THE DATABASE
    if(isset($_POST['submit'])) {
        
        //GET DATA FROM FORM
        $title = $_POST['title'];
        $description = $_POST['description'];
        $image_name = $_POST['image_name'];
        $time = $_POST['time'];
        
        
        // for radio input , We check whwther the button is selected or not
            if(isset($_POST['featured'])){
                // get the value from form
                    
                    $featured = $_POST['featured'];
            }
            else
                {
                    // Set the Default value
                        $featured = "No";
                }


            
            if(isset($_POST['active'])){
                // get the value from form
                    $active = $_POST['active'];
            }
            else
                {
                    // Set the Default value
                        $active = "No";
                }

                // check whether image is selected or not and set the value for image name accordingly.
                //display the image selected  
                //print_r($_FILES['image']);
                //die();
                    if(isset($_FILES['image_name']['name']))
                        {
                            // upload the image
                            // To upload image we need image brand_image, source path and destination path
                            $image_name = $_FILES['image_name']['name'];

                            //. Renaming the image (auto rename for the image)
                            //. Geting the Extension of our image (jpg, png, gif, etc)
                            $temp = explode('.', $image_name);
                             $ext = end($temp);

                            

                            //. renaming the image
                            $image_name = "News_category_".rand(000, 999).'.' . $ext;

                            $source_path = $_FILES['image_name']['tmp_name'];

                            $destination_path = "../images/news/" . $image_name;

                            //upload image 

                            if($image_name != "")
                                {

                            

                                    // check if the file is existing if not the image could not be uploaded
                                    if(!file_exists("../images/news/"))
                                        {
                                            die("News folder does not exist");
                                        }
                                    $upload = move_uploaded_file($source_path,  $destination_path);

                                    // check whether the image is uploaded or not.
                                        // And if the image is not uploaded will stop the process and redirect with error

                                            // check error
                                            
                                    if($upload==false)
                                        {
                                            //set the message
                                            $_SESSION['upload'] = "<div style = 'color: #d10000;' class ='error'>Image not uploaded.</div>";
                                            // redirect to insert-category.php
                                            header('location:' .SITEURL. 'admin/news.php');
                                            // stop the process
                                            
                                            die();
                                        }

                                }
                        }
                        else
                            {
                                // don't upload the image and set the image variable blank.
                                //$brand_image ="";
                            }

            
                // SQL QUERY TO INSERT BRANDS IN TO DATA BASE
                $sql = "INSERT INTO tbl_news SET
                   
                    title = '$title',
                    description = '$description',
                    image_name = '$image_name',
                    time = '$time',
                    featured = '$featured',
                    active = '$active'
                
                ";

                $res = mysqli_query($conn, $sql);

                //set the message
                $_SESSION['upload'] = "<div style = 'color: #31d100;' class ='success'>News added successfully.</div>";
                // redirect to insert-category.php
                header('location:' .SITEURL. 'admin/news-view.php');
                // stop the process
                
                die();
    }
    
    else
    {
        //botton not clicked
        //echo "Button Not Clicked";
    }

    

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>News - YHWH GROUP⚡🔦</title>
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
    <style>
        .input {width: 100%;padding: 8px;border: 1px solid #ccc;border-radius: 4px;margin-top: 5px;margin-bottom: 10px;margin-left: 20px;box-sizing: border-box;background-color: #f8f8f8;color: #000;}
        .td {padding: 30px;margin: 20px;}
        .radio {margin-left: 20px;margin-right: 5px;}

    </style>
</head>

<body>
    <div class="container-xxl position-relative bg-white d-flex p-0">




        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-light navbar-light">
                <a href="index.php" class="navbar-brand mx-4 mb-3">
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
                            <a href="manage-admin.php" class="dropdown-item">ADMINS</a>
                        </div>
                    </div>
                    <a href="manage-users.php" class="nav-item nav-link"><i class="fa fa-users"></i>USERS</a>
                    <a href="manage-products.php" class="nav-item nav-link"><i class="fa fa-bars"></i>PRODUCTS</a>
                    <a href="category.php" class="nav-item nav-link"><i class="fa fa-table me-2"></i>CATEGORIES</a>
                    <a href="<?php echo SITEURL; ?>admin/orders.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>ORDERS</a>
                    <a href="<?php echo SITEURL; ?>admin/carousel.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>CAROUSEL</a>
                    <a href="<?php echo SITEURL; ?>admin/single-product.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>SINGLE PRODUCTS</a>
                    
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->

        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-light navbar-light sticky-top px-4 py-0">
                <a href="index.php" class="navbar-brand d-flex d-lg-none me-4">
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
            <!-- Navbar End -->
             

            <div class="main-content">
                    <div class="wrapper">
                        <h1 style="margin-left: 20px; margin-top: 20px;">Create News</h1>
                        <p style="margin-left: 20px; color: #000;">Fill News Details Below</p>
                       
                        <hr style="color: #00fd00;height: 10px;">

                        <br><br>

                        <form action="" method="POST" enctype="multipart/form-data">
                            <table class="tbl-30">
                                <tr>
                                    <td class="td">News Title:</td>
                                    <td><input class="input" type="text" name="title" placeholder="Enter News Title" ></td>
                                </tr>

                                 <tr>
                                    <td class="td">Description:</td>
                                    <td>
                                        <textarea type="text" name="description" placeholder="Enter News Description"  cols="100" rows="5" style="margin-left: 20px;"></textarea>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="td">News Image:</td>
                                    <td><input class="input" type="file" name="image_name" ></td>
                                </tr>

                                <tr>
                                    <td class="td">Time:</td>
                                    <td><input class="input" type="datetime-local" name="time" ></td>
                                </tr>

                                <tr>
                                    <td class="td">Featured:</td>
                                    <td>
                                        <input class="radio" type="radio" name="featured" value="Yes" ><label for="Yes">Yes</label>
                                        <input class="radio" type="radio" name="featured" value="No" ><label for="No">No</label>
                                    </td>
                                </tr>

                                <tr>
                                    <td class="td">Active:</td>
                                    <td>
                                        <input class="radio" type="radio" name="active" value="Yes" ><label for="Yes">Yes</label>
                                        <input class="radio" type="radio" name="active" value="No" ><label for="No">No</label>
                                    </td>
                                </tr>
                                <?php 
                                        /*if(isset($_POST['submit'])) {
                                            echo "Button Clicked";
                                        }else
                                        {
                                            echo "Button Not Clicked";
                                        }*/
                        
                                
                                ?>
                                <tr>
                                    <td colspan="2">
                                        <button type="submit" name="submit" value="Create News" class="btn btn-secondary" style="background-color: #00fd00; color: #000; border: 1px solid #000; margin-left: 20px; margin-top: 20px;">Add News</button>
                                    </td>
                                </tr>
                            </table>
                        </form>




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
                        </br>
                        Distributed By <a class="border-bottom" href="https://themewagon.com" target="_blank">ThemeWagon</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>

            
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