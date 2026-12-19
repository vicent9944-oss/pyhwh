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

//check whether the submit button is clicked or not
if(isset($_POST['submit']))
    {
        //button clicked
        //echo "button clicked";
        //geting the data from login form
         $username = $_POST['username'];
         $password = md5($_POST['password']);

         //sql to check whether the user name and password exist or not
            $sql = "SELECT * FROM tbl_admin WHERE username ='$username' AND password= '$password'";
            //execute the query
            $res = mysqli_query($conn, $sql);
            //count rows to check the users exist or not
            $count = mysqli_num_rows($res);

            if($count==1)
                {
                    //user availabe and login success
                    $_SESSION['login'] = "<div style='color:green;' class='success'>Login successfuly. </div>";
                    $_SESSION['user'] = $username;// check whether user loged in if not denie the acsses
                   
                    //redirect the user
                    header('location:' .SITEURL. 'admin/');

                }
                else
                    {
                        //user not available and login fail
                        $_SESSION['login'] = "<div style='color:red;padding: 5px;font-size: large;' class='error'>Login failed , Try Again.<br> Incorrect username or password </div>";
                        //redirect the user
                        header('location:' .SITEURL. 'admin/login.php');
                    }

    }
   


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - YHWH GROUP⚡🔦</title>
    <link rel="stylesheet" href="style.css">
    <style>
        h2{
            color: #F0F0F0;font-size: 34px;text-align: center;margin-bottom: 20px;
        }
        .form-box.active{
            width: 100%;max-width: 450px;padding: 30px;background: #fff;border-radius: 10px;box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);display: block;
        }
        
        p{
            color: #F0F0F0;
            
            font-size: large;
        }
        body {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    background: linear-gradient(135deg, #1e0b3b, #2b1055);
    min-height: 100vh;
    justify-content: center;
    align-items: center;
    display: flex;
    background-image: url(background.jpg);
    background-repeat: no-repeat;
    background-size: cover;
    background-position: center;
}
        input{
            width: 80%;padding: 12px;background: #eee;border-radius: 6px;border: none;outline: none;font-size: 16px;color: #333;margin-bottom: 20px;
        }
        button{
            position: relative;
            align-content: center;
            align-items: center;
            width: 80%;
            padding: 12px;
            margin-left: 4%;
            background: #7494ec;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 500;
            margin-top: 20%;
            margin-bottom: 20px;
            transition: 0.5s;
        }
        button:hover{
            background: #060adb;
        }
        a{
            color: #060adb;text-decoration:underline;
        }
        .error-message {
            padding: 12px;
            background: #f8d7da;
            border-radius: 6px;
            font-size: 16px;
            color: #a42834;
            text-align: center;
            margin-bottom: 20px;
        }
        .container{
            
            height: 100%;
            width: 100%;
            max-width: 450px;
            margin-bottom: 8%;
            margin-top: 0;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            
           
        }
        .contents{
            margin-top: 17%;
        }
        .container-contents{
            align-items: center;
            justify-content: center;
            margin-left: 10%;
            margin-right: 10%;
            margin-top: 12%;
            height: auto;
            max-height: 70%;
            padding: 10px 20px 0;
           
          

}
.container-contents h1{
    color: #F0F0F0;
}
.p{
     font-size: larger;
}
.para{
    margin-top: 20%;
    margin-left: 10%;
    margin-bottom: 2%;
    margin-right: 15%;
    height: 30px;
    padding: 2px;
    
    font-size: larger;
    border:  1px solid #2b2c2cfb;
    

}
.para-text{
    margin-left: 1%;
}
@media (max-width: 740px) {
    body{
        background-color: none;
    }
}
    </style>
</head>
<body>
    <div style="margin: 0 15px;" class="container">
        <div class="form-box" id="login-form">
            <form class="container" action="" method="post">
                
                <div class="container-contents">
                    <h1>WELCOME ADMIN.</h1>
                    <?php 
                    if(isset($_SESSION['login'])){
                    echo $_SESSION['login'];  //displaying session message
                    unset ($_SESSION['login']); //removing session message

                    }
                    if(isset($_SESSION['no-login-message'])){
                        echo $_SESSION['no-login-message'];
                        unset ($_SESSION['no-login-message']);
                    }
                    ?>

                 
                    <div class="contents">
                            <p class="p">Enter username</p>
                            <input type="text" name="username" placeholder="eg: admin@gmail.com" requ usernired autocomplete="new-username" required>
                            <p class="p" style="margin-bottom: 10px;">Enter your password</p>
                            <input type="password" name="password" placeholder="************" required autocomplete="new-password" required>
                            <button type="submit" name="submit" value="login">Login</button>
                    </div>

                </div>

            </form>
                
        </div>
        
    </div>
  



</body>
</html>
<?php 

    ?>