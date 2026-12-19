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



if(isset($_POST['submit']))
    {
        //GET DATA FROM THE FORM
        $full_name = $_POST['full_name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $password = md5($_POST['password']);
         
        //INSERT DATA IN THE DATA BASE

        $sql = "INSERT INTO tbl_register SET
         full_name = '$full_name',
         email = '$email',
         phone = '$phone',
         password = '$password'
        "; 

        //Execute and save data in the data base

        $res = mysqli_query($conn, $sql) or die(mysqli_error($conn));

        //Check whether the query executed or not
        if($res==TRUE){
            //session variable to display the message
            $_SESSION['register'] = "Registration Done";
            //Redirecting the page
            header("location:" .SITEURL. 'build/log-in.php');
        }
        else
            {
               
            //session variable to display the message
            $_SESSION['register'] = "Registration Denied";
            //Redirecting the page
            header("location:" .SITEURL. 'build/sign-up.php');
        
            }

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
    <?php 
        if(isset($_SESSION['register'])){  //checking whether the session is set or not
            echo $_SESSION['regidter'];  //displaying session message
            unset ($_SESSION['register']); //removing session message
        }
    ?>
    <main class="login-container">
        <form action="" method="POST" class="login-box">
            
            <h1>Happy to know you.</h1>
            <p class="subtitle">Fill the form to create Account.</p>

            <div class="input-group">
                <label for="email">Full Name</label>
                <input type="full-name" name="full_name" id="full-name" 
                placeholder="Vicent McReginald" required
                />
            </div>

            <div class="input-group">
                <label for="email">Email address</label>
                <input type="email" name="email" id="email" 
                placeholder="name@example.com" required
                />
            </div>

            <div class="input-group">
                <label for="email">Phone number</label>
                <input type="tel" name="phone" 
                placeholder="Phone number"  
                required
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
                    <span style="color: #c20000;">I agree to the Terms & Condition and Privacy Policy</span>
                </label>

                
            </div>

            <button type="submit" name="submit" value="login">Sign Up</button>
            <p class="register">
                Allready have an account?
                <a style="color: #00f700;" href="log-in.php"> Log in</a>
            </p>
        </form>
    </main>
    
</body>
</html>