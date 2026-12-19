<?php 
//data base connection
session_start();

define('SITEURL', 'http://localhost/pyhwh/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'yhwh');

$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD); //db connection
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); //selecting db

//GET DATA FROM FORM
if(isset($_POST['submit']))
    {
        //button clicked
        //echo "button clicked";
        //Get all data from form
        $email = $_POST['email'];
        $password = md5($_POST['password']);

        // check if they match with the data in the database.
        $sql = "SELECT * FROM tbl_register WHERE email = '$email'AND password = '$password'";

        //Execute the query
        $res = mysqli_query($conn, $sql);

        //Check existance of the user

        $count = mysqli_num_rows($res);

        if($count==1)
            {
                $_SESSION['login'] = "<div class='success' role='status' style='max-width: 340px; width: 100%; margin: 0 auto 16px; padding: 10px 14px; border-radius: 6px; font-size: 0.9rem; line-height: 1.4; text-align: center; box-sizing: border-box; background-color: rgba(0, 230, 19, 0.14); border: 1px solid rgba(25, 135, 84, 0.45); color: #00ff88; font-weight: 500; z-index: -1;'>
  Login successful.
</div>";
                $_SESSION['user'] = "$email";
                header('location:' .SITEURL. 'build/');

            }
            else{
                $_SESSION['login1'] = "<div class='error' role='alert' style='max-width: 340px; width: 100%; 
                margin: 0 auto 16px; padding: 10px 14px; border-radius: 6px; font-size: 0.9rem;
                line-height: 1.4; text-align: center; box-sizing: border-box;
                background-color: rgba(252, 114, 114, 0.25); border: 0.5px  #6d6c6c;
                color: #da0000;'>
                Incorrect User name or Password.
                </div>";
               
                
                header('location:' .SITEURL. 'build/log-in.php');
                 exit;

            }
    }
    else{
        //echo "button not clicked";
    }


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="style-login.css">
</head>
<body>
    <main class="login-container">
       
        <form action="" method="POST" class="login-box">
            <?php 
                if(isset($_SESSION['login1'])){
                        echo $_SESSION['login1'];
                        unset ($_SESSION['login1']);
                    } 
            ?>
                 <?php
                 
                
                    if(isset($_SESSION['no-login-message'])){
                        echo $_SESSION['no-login-message'];
                        unset ($_SESSION['no-login-message']);
                    }
                    ?>
            <h1>Welcome Back</h1>
            <p class="subtitle">Enter your details to login</p>

            <div class="input-group">
                <label for="email">Email address</label>
                <input type="email" name="email" id="email" 
                placeholder="name@example.com" required
                />
            </div>

            <div class="input-group">
                <label for="email">Password</label>
                <input type="password" name="password" id="password" 
                placeholder="Enter your password" required
                />
            </div>

            <div class="options">
                <label class="remember" for="">
                    <input type="checkbox" required/>
                    <span>Remember me</span>
                </label>

                <div class="options">
                <label class="remember" for="">
                    <input type="checkbox" required/>
                    <span>I agree to the Terms & Condition and Privacy Policy</span>
                </label>

                <a href="#">Forgot Password ?</a>
            </div>

            <button type="submit" name="submit" >LOG IN</button>
            <p class="register">
                Don't have an account?
                <a style="color: #00f700;" href="sign-up.php"> Create account</a>
            </p>
            
        </form>
       
    </main>
    
</body>
</html>