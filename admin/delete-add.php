<?php 
// jnclude config.php
//start the session
 session_start();

define('SITEURL', 'http://localhost/pyhwh/');
define('LOCALHOST', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'yhwh');

$conn = mysqli_connect(LOCALHOST, DB_USERNAME, DB_PASSWORD); //db connection
$db_select = mysqli_select_db($conn, DB_NAME) or die(mysqli_error($conn)); //selecting db


    //echo "Hellow world";
    //check whether the image name and id is set or not
    if(isset($_GET['id']) AND isset($_GET['video_name']))
        {
            // get the values and delete
             //echo "Get value and delete";
             $id = $_GET['id'];
             $video_name = $_GET['video_name'];

             // remove the physical video if availabe
             if($video_name !="")
                {
                    // video is 
                    $path= "../images/videos/" .$video_name;

                    //remove the video
                    $remove = unlink($path);

                    //if failed to remove an image display the message and  stop the process
                    if($remove==false)
                        {
                            // set the session messge and redirect to category page
                                $_SESSION['remove'] = "<div class='error'>Failed to delete the Add</div>";
                                //redirect to category page
                                header('location:'.SITEURL. 'admin/home-about-display.php');
                            // stop the seesion
                            die();

                        }
                }


             // delete data from data base
             $sql = "DELETE FROM tbl_videos WHERE id=$id && video_name='$video_name'";
             //execute the query
             $res = mysqli_query($conn, $sql);

             //check whether the data is deleted from the data base or not
             if($res==true)
                {
                    //set the success message and redirect to category page
                        $_SESSION['delete'] = "<div style='color: #00a316;' class='success'>Add deleted</div>";
                        // redirect to carousel page
                        header('location:'.SITEURL. 'admin/home-about-display.php');
                }
                else {
                    // set the fail message and redirect
                       $_SESSION['delete'] = "<div class='error'>Add not deleted</div>";
                        // redirect to category page
                        header('location:'.SITEURL. 'admin/home-about-display.php');
                

                }


             // redirect to category ( manage category page)


        }      
        else 
            {
                //redirect to category.php
                header('location:'.SITEURL. 'admin/single-product.php');
            }

?>