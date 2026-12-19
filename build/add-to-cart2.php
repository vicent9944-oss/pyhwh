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



// 1. Check if product ID is passed via URL or not
if(isset($_GET['id']))
{
    //Get the product ID and the details of the selected product
    $id = $_GET['id'];
    $product_id = ['id'];
    $image_name = ['image_name'];
    

    // 2. Fetch the specific product details from tbl_single_product 
    //OR Get the details of the product added to cart.
    $sql = "SELECT * FROM tbl_single_product WHERE id = $id";
    //Execute the query.
    $res = mysqli_query($conn, $sql);
    
    // Count the rows.
    if($res == true)
    {
        $count = mysqli_num_rows($res);

        //Check if the data of the product is available or not.
        if($count == 1)
        {
            $row = mysqli_fetch_assoc($res);// SQL query that allow us to get all the datas from the data base
            //We gate all the datas from the data base
            $tittle = $row['tittle']; 
            $price = $row['price'];
            $image_name = $row['image_name'];

            // 3. Check if this product is already in the cart table
            $check_sql = "SELECT * FROM tbl_cart WHERE id = $id ";
            $check_res = mysqli_query($conn, $check_sql);

            if(mysqli_num_rows($check_res) > 0)
            {
                // If it already exists, increase its quantity by 1
                $update_sql = "UPDATE tbl_cart SET qty = qty + 1 WHERE id = $id ";
                mysqli_query($conn, $update_sql);
            }
            else
            {
                // If it doesn't exist, insert a new record with quantity 1
                $insert_sql = "INSERT INTO tbl_cart (id, tittle, price, image_name, qty) 
                               VALUES ('$id', '$tittle', '$price', '$image_name', 1)";
                mysqli_query($conn, $insert_sql);
            }

            // 4. Redirect user to cart page
            header('location: cart.php');
            exit();
        }
        else
        {
            // Product not found, redirect back to shop
            header('location: shop.php');
            exit();
        }
    }
}
else
{
    // If no ID is set, redirect to shop
    header('location: shop.php');
    exit();
}
?>