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

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Dashboard - YHWH GROUP⚡🔦</title>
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
        /* WhatsApp-style chat bubble trigger */
        .whatsapp-msg-bubble {
            background: #e1ffc7;
            border: 1px solid #d0ebd0;
            padding: 8px 12px;
            border-radius: 8px;
            cursor: pointer;
            max-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            transition: background 0.2s;
            font-size: 13px;
            color: #111;
            display: inline-block;
        }
        .whatsapp-msg-bubble:hover {
            background: #d4f8b4;
        }
        /* WhatsApp Modal styling */
        .whatsapp-modal {
            display: none;
            position: fixed;
            z-index: 9999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }
        .whatsapp-modal-content {
            background-color: #efeae2;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            position: relative;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .whatsapp-chat-box {
            background: #ffffff;
            padding: 15px;
            border-radius: 8px;
            margin-top: 15px;
            max-height: 250px;
            overflow-y: auto;
            word-break: break-word;
            box-shadow: inset 0 1px 3px rgba(0,0,0,0.1);
        }
        .close-whatsapp {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
            line-height: 20px;
        }
        .close-whatsapp:hover {
            color: #000;
        }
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
                    <a href="orders.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>ORDERS</a>
                    
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->





      <div class="container-fluid position-relative bg-white d-flex p-0">
        
        <!-- Content Start -->
        <div class="content w-100">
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
	
            <!-- breadcrumb-section -->
            <div class="breadcrumb-section breadcrumb-bg py-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2 text-center">
                            <div style="display: inline-block; background: #b0fdc7; padding: 10px 50px; border-radius: 4px; border: 1px solid #ebebeb; width: 100%; margin: 10px 2px; box-shadow: 0 4px 6px rgba(48, 26, 26, 0.1);">
                                <h1 style="color: #0c1810; margin: 0; font-size: 28px; font-weight: 700;">Feedback Review</h1>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end breadcrumb section -->

            <!-- order review section -->
            <div class="cart-section mt-5 mb-5">
                <div class="container-fluid px-4">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="cart-table-wrap table-responsive bg-white rounded p-3 shadow-sm">
                                <table class="table text-start align-middle table-bordered table-hover mb-0" width="100%">
                                    <thead class="table-light">
                                        <tr class="table-head-row">
                                            <th>ID</th>
                                            <th>Customer Name</th>
                                            <th>Contacts</th>
                                            <th>Email</th>
                                            <th>Address</th>
                                            <th>Message Preview</th>
                                            <th>Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php 
                                        $sql = "SELECT * FROM tbl_order ORDER BY id DESC";
                                        $res = mysqli_query($conn, $sql);
                                        
                                        if($res == true)
                                        {
                                            $count = mysqli_num_rows($res);

                                            if($count > 0)
                                            {
                                                while($row = mysqli_fetch_assoc($res))
                                                {
                                                    $id               = $row['id'];
                                                    $customer_name    = $row['customer_name'];
                                                    $customer_contact = $row['customer_contact'];
                                                    $customer_email   = $row['customer_email'];
                                                    $customer_adress  = $row['customer_adress'];
                                                    $customer_message = isset($row['message']) ? $row['message'] : (isset($row['customer_message']) ? $row['customer_message'] : 'No message provided.');
                                                    $order_date       = $row['order_date']; 
                                                    ?>
                                                    <tr class="table-body-row">
                                                        <td>
                                                        
                                                            <?php echo htmlspecialchars($id, ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                    </td>
                                                      <td>
                                                        
                                                            <?php echo htmlspecialchars($customer_name, ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        
                                                            <?php echo htmlspecialchars($customer_contact, ENT_QUOTES, 'UTF-8'); ?>
                                                        </div>
                                                    </td>
                                                            
                                                            <td>
                                                        
                                                            <?php echo htmlspecialchars($customer_email, ENT_QUOTES, 'UTF-8'); ?>
                                                        
                                                    </td>
                                                            <td>
                                                        
                                                            <?php echo htmlspecialchars($customer_adress, ENT_QUOTES, 'UTF-8'); ?>
                                                        
                                                    </td>
                                                    <td>
                                                        <div class="whatsapp-msg-bubble open-modal-btn" 
                                                            data-name="<?php echo htmlspecialchars($customer_name, ENT_QUOTES, 'UTF-8'); ?>" 
                                                            data-message="<?php echo htmlspecialchars($row['customer_message'], ENT_QUOTES, 'UTF-8'); ?>" 
                                                            data-date="<?php echo htmlspecialchars($order_date, ENT_QUOTES, 'UTF-8'); ?>">
                                                            <i class="fab fa-whatsapp text-success me-1"></i> <?php echo htmlspecialchars($row['customer_message']); ?>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        
                                                            <?php echo htmlspecialchars($order_date, ENT_QUOTES, 'UTF-8'); ?>
                                                        
                                                    </td>
                                                        
                                                    </tr>
                                                    <?php
                                                }
                                            }
                                            else
                                            {
                                                echo '<tr><td colspan="7" class="text-center py-4">No orders found in the database.</td></tr>';
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- end order review section -->

            
          <div id="whatsappModal" class="whatsapp-modal">
    <div class="whatsapp-modal-content">
        <span class="close-whatsapp" id="closeModalBtn">&times;</span>
        <h5 style="color: #075e54; margin-bottom: 5px;"><i class="fab fa-whatsapp"></i> Customer Message</h5>
        <small id="modalDate" class="text-muted"></small>
        <hr style="margin: 8px 0;">
        <p style="margin-bottom: 5px;"><strong>From:</strong> <span id="modalSender"></span></p>
        <div class="whatsapp-chat-box">
            <p id="modalMessageText" style="margin: 0; font-size: 14px; color: #333; white-space: pre-wrap; word-break: break-word;"></p>
        </div>
    </div>
</div>
            <!-- JavaScript for Modal Popup -->
           <script>
document.addEventListener("DOMContentLoaded", function() {
    const modal = document.getElementById('whatsappModal');
    const closeBtn = document.getElementById('closeModalBtn');
    const senderSpan = document.getElementById('modalSender');
    const messageTextP = document.getElementById('modalMessageText');
    const dateSmall = document.getElementById('modalDate');

    // Attach click listener to all message bubbles safely
    document.querySelectorAll('.open-modal-btn').forEach(function(item) {
        item.addEventListener('click', function() {
            senderSpan.innerText = this.getAttribute('data-name');
            messageTextP.innerText = this.getAttribute('data-message');
            dateSmall.innerText = this.getAttribute('data-date');
            modal.style.display = 'block';
        });
    });

    // Close modal via 'X' button
    if(closeBtn) {
        closeBtn.onclick = function() {
            modal.style.display = 'none';
        }
    }

    // Close modal when clicking outside the box
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }
});
</script>

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-light rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">Your Site Name</a>, All Right Reserved. 
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            Designed By <a href="https://htmlcodex.com">HTML Codex</a>
                        </br>
                        Distributed By <a class="border-bottom" href="https://themewagon.com" target="_blank">ThemeWagon</a>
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