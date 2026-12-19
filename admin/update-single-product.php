<?php 
// include config .php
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

    // check whether the id is set or not
      if(isset($_GET['id']))
                {
                    //echo "GETING THE DATA";
                    // geting the id and all the details.
                    $id = $_GET['id'];

                    // sql query to get all the details from the data base

                $sql = "SELECT * FROM tbl_single_product WHERE id=$id";

                //executing the query
                $res = mysqli_query($conn, $sql);
                // cont the raws to check whwther the id is valid or not.
                $count = mysqli_num_rows($res);

                if($count==1)
                    {
                        //Get all the data
                        $row = mysqli_fetch_assoc($res);

                        $main_tittle = $row['main_tittle'];
                        $tittle = $row['tittle'];
                        $description = $row['description'];
                        $price = $row['price'];
                        $current_image = $row['image_name'];
                        $featured = $row['featured'];
                        $active = $row['active'];

                        

                    }
                    else
                        {
                            //Redirect to manage category with message if  no category found.
                            $_SESSION['no category found'] = "<div style='color: #6e0000;' class='error'>No Home view found</div>";
                             // redirect to category page.
                        header('location:'.SITEURL. 'admin/sinlge-product.php');
                        }
                    
                    
                }
                else
                    {
                        // redirect to category page.
                        header('location:'.SITEURL. 'admin/sinlge-product.php');
                    }

    



                           // UPDATE CATEGORY START.
                         
                            if(isset($_POST['submit'])){
                                //echo "Button clicked ";
                                //Get all the values from form
                                $id = $_POST['id'];
                                $main_tittle = $_POST['main_tittle'];
                                $tittle = $_POST['tittle'];
                                $description = $_POST['description'];
                                $price = $_POST['price'];
                                $image_name = $_POST['current_image'];
                                $featured = $_POST['featured'];
                                $active = $_POST['active'];

                                
                                //updating new image if selected
                                    //Check whether the image is selected or not

                                    if(isset($_FILES['image']['name']))
                                        {
                                            // Get the image details
                                            $image_name = $_FILES['image']['name'];
                                            //Check whether the image is available or not.
                                            if($image_name != "")
                                                {
                                                    //Image is available
                                                    //Upload the new image

                                                    //. Renaming the image (auto rename for the image)
                            //. Geting the Extension of our image (jpg, png, gif, etc)
                            $temp = explode('.', $image_name);
                             $ext = end($temp);

                            

                            //. renaming the image
                            $image_name = "Electric_category_".rand(000, 999).'.' . $ext;

                            $source_path = $_FILES['image']['tmp_name'];

                            $destination_path = "../images/s_product/" . $image_name;

                            //upload image 

                                    if($image_name != "")
                                        {

                                    

                                            // check if the file is existing if not the image could not be uploaded
                                            if(!file_exists("../images/s_product/"))
                                                {
                                                    die("Single product folder does not exist");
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
                                                        header('location:' .SITEURL. 'admin/single-product.php');
                                                        // stop the process
                                                        
                                                        die();
                                                    }

                                                    //Remove the current image if available
                                                    if($current_image!="")
                                                        {
                                                            $remove_path = "../images/s_product/".$current_image;
                                                            $remove = unlink($remove_path);

                                                            // Check whether the image is removed or not and 
                                                            //if not removed display the message and
                                                            // Redirect to update_category page to stop the process.
                                                            if($remove==false)
                                                                {
                                                                    // Fail to remove the image
                                                                    $_SESSION['failed_remove'] = "<div style = 'color: #d10000;' class ='error'>Failed To Remove The Current Image.</div>";
                                                                    header('location:'.SITEURL. 'admin/single-product.php');
                                                                    die(); // Stop the process.
                                                                }
                                                            }

                                                         }
                                                else
                                                    {
                                                        $image_name = $current_image;
                                                    }
                                        }
                                        else
                                            {
                                                $image_name = $current_image;
                                            }


                                //updating the database
                                $sql2 = "UPDATE tbl_single_product SET
                                    main_tittle = '$main_tittle',
                                    tittle = '$tittle',
                                    description = '$description',
                                    price = '$price',
                                    image_name = '$image_name',
                                    featured = '$featured',
                                    active = '$active'
                                    WHERE id=$id

                                
                                ";
                                //Execute the query
                                    $res2 = mysqli_query($conn, $sql2);

                                // redirecting to category page with message.
                                // Check whether executed or not.
                                if($res2==true)
                                    {
                                        // Category Updated
                                        $_SESSION['update'] = "<div style= 'color:green;' class='success'>Product updated Successfully.</div>";
                                        header('location:' .SITEURL. 'admin/single-product.php');

                                    }
                                    else{
                                        // Failed to update category
                                        $_SESSION['update'] = "<div class='error'>Home view not updated.</div>";
                                        header('location:' .SITEURL. 'admin/update-single-product.php');
                                    }
                                

                            }
                            else
                                {
                                    //echo "Button not clicked";
                                }
                         
                        }
                     // UPDATE CATEGORY ENDS



 //echo " Hellow world";

        



?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>update_category - YHWH GROUP⚡🔦</title>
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
                    

                if(isset($_SESSION['upload'])){
                echo $_SESSION['upload'];  //displaying session message
                unset ($_SESSION['upload']); //removing session message
                }
                    if(isset($_SESSION['failed_remove']))
                    {
                        echo $_SESSION['failed_remove'];  //displaying session message
                        unset ($_SESSION['failed_remove']); //removing session message
                    }
                
             ?>
            <!-- Navbar End -->

            <?php 
                
          
            ?>
             

                <div class="main-content">
                    <div class="wrapper">
                        <h1 style="margin-left: 20px; margin-top: 20px;">Chane details in the form to update the category.</h1>
                        
                       
                        <hr style="color: #00fd00;height: 2px;">

                        <br><br>

                        <!-- Add category form start -->
                         <form action="" method="POST" enctype="multipart/form-data">
                            <table>
                                <tr>
                                    <td>Title:</td>
                                    <td>
                                        <input style="margin-left: 30px;" type="text" name="main_tittle" placeholder="Home view title" value="<?php echo $main_tittle; ?>">
                                    </td>
                                </tr>

                                <tr>
                                    <td>Title:</td>
                                    <td>
                                        <input style="margin-left: 30px;" type="text" name="tittle" placeholder="Home view title" value="<?php echo $tittle; ?>">
                                    </td>
                                </tr>

                                <tr>
                                    <td>Description:</td>
                                    <td>
                                        <input style="margin-left: 30px;" type="text" name="description" placeholder="Home view description" value="<?php echo $description; ?>">
                                    </td>
                                </tr>

                                <tr>
                                    <td>price:</td>
                                    <td>
                                        <input style="margin-left: 30px;" type="text" name="price" placeholder="Home view description" value="<?php echo $price; ?>">
                                    </td>
                                </tr>

                                <tr>
                                    <td>Current Image</td>
                                    <td>
                                        <?php 
                                        ?> 
                                        <img src="<?php echo SITEURL;?>images/s_product/<?php echo $current_image ?>" width="150px" >
                                        <?php
                                         ?>
                                    </td>
                                </tr>

                                <tr>
                                    <td>New Image</td>
                                    <td>
                                        <input style="margin-left: 30px;"  type="file" name="image">
                                    </td>
                                </tr>

                                <tr>
                                    <td style="justify-content: space-between;margin: 6px;">Featured: </td>
                                        <td style="margin-left: 4px;">
                                            <input <?php if($featured=="Yes"){echo "checked";} ?> style="margin-left: 30px;" type="radio" name="featured" value="Yes">Yes
                                            <input <?php if($featured=="No"){echo "checked";} ?> style="margin-left: 30px;" type="radio" name="featured" value="No">No
                                        </td>
                                </tr>

                                <tr>
                                    <td>Active:</td>
                                        <td>
                                            <input <?php if($active=="Yes"){echo "checked";} ?> style="margin-left: 30px;" type="radio" name="active" value="Yes">Yes
                                            <input <?php if($active=="No"){echo "checked";} ?> style="margin-left: 30px;" type="radio" name="active" value="No">No
                                        </td>
                                </tr>

                                
                                <tr>
                                    <td colspan="2">
                                        <input type="hidden" name="current_image" value="<?php echo $current_image; ?>">
                                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                                        <button type="submit" name="submit" value="Add category" class="btn-secondary">Update Category</button>
                                    </td>
                                </tr>

                            </table>
                            
                         </form>


                        <!-- Add category form ends -->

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







