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


// 2. HANDLE ITEM DELETION VIA DATABASE

$id = $_GET['id'] ?? null; // Get the item ID from the URL parameter

if(isset($_POST['remove_id']))
    {
        $remove_id = intval($_GET['remove_id']);
        $delete_sql = "DELETE FROM tbl_cart WHERE id = $remove_id";
        mysqli_query($conn, $delete_sql);
        echo "<script>window.location.href='cart.php';</script>";
    }
				 
						  	

?>