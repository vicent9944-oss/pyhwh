<?php 

//Include config.php file here
//start the session
 session_start();




define('SITEURL', 'http://localhost/pyhwh/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'yhwh');

$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD); //db connection
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); //selecting db
 

// 1. GET THE ID OF THE ADMIN TO BE DELEATED.
$id = $_GET['id'];

// 2. CREATE SQL QUERY TO DELETE ADMIN
$sql = "DELETE FROM tbl_admin WHERE id=$id";
//execute the query
$res = mysqli_query($conn, $sql);
//Check whether the query executed or not
if($res==true)
    {
        //query executed and admin deleted
        //echo "Admin deleted";
        //Create session variable to display the message
        $_SESSION['delete'] = "<div class='success' style='color:#408f00;'>Admin Deleted Successfuly.</div>";
        //redirect to manage admin page
         header("location:" .SITEURL. 'admin/manage-admin.php');
    }
    else
    {
        //Not executed and admin not deleted
        //echo "Admin not deleted";
        $_SESSION['delete'] = "<div class='error'>Admin Not Deleted Successfuly try again later.</div>";
        //redirect to manage admin page
         header("location:" .SITEURL. 'admin/manage-admin.php');
    }

// 3. REDIRECT TO MANAGE ADMIN PAGE WITH MESSAGE (success/error)





?>