<?php
// include connection/ Configure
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
    //Check whether the value is passed or not

    if(isset($_GET['id']) && isset($_GET['image_name']))
    {

    //Process to delete 
        //echo "Process to Delete";

        //
             // 1. get the values and delete
             //echo "Get value and delete";
             $id = $_GET['id'];
             $image_name = $_GET['image_name'];

             // 2. remove the physical image if availabe
             // Check whether the image is available
             if($image_name !="")
                {
                    // image is / Get image path.
                    $path= "../images/products/" .$image_name;

                    //remove the image file from folder.
                    $remove = unlink($path);

                    //Check if the image is removed or not.
                    if($remove==false) //Fail to remove the image.
                        {
                            // set the session messge and redirect to manage products page
                                $_SESSION['upload'] = "<div class='error'>Failed to delete the product</div>";
                                //redirect to manage products page
                                header('location:'.SITEURL. 'admin/manage-products.php');
                            // stop the seesion
                            die();

                        }
                }


             // 3. delete data from data base
             $sql = "DELETE FROM tbl_products WHERE id=$id";
             //execute the query
             $res = mysqli_query($conn, $sql);

             //check whether the data is deleted from the data base or not
             if($res==true)
                {
                    //set the success message and redirect to manage products page page
                        $_SESSION['delete'] = "<div style='color: #00a316;' class='success'>Product deleted</div>";
                        // redirect to manage products page page
                        header('location:'.SITEURL. 'admin/manage-products.php');
                }
                else {
                    // 4 .set the fail message and redirect to manage products page
                       $_SESSION['delete'] = "<div style='color: #aa0202;' class='error'>Product not deleted</div>";
                        // redirect to cmanage products page page
                        header('lacation:'.SITEURL. 'admin/manage-products.php');
                

                }
    }
    else
    {
        // 4. Product un available and delete failed!!
        $_SESSION['delete'] = "<div style='color:red;padding: 5px;font-size: large;' class='error'>Un Authorized Access!!.<br> Incorrect username or password </div>";
        //redirect to manage products page
        header('location:' .SITEURL. 'admin/manage-products.php');
    }

?>