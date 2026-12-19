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


if(isset($_POST['place_order']))
{
    // 1. Capture customer details from form inputs safely
    $customer_name    = mysqli_real_escape_string($conn, $_POST['customer_name']);
    $customer_email   = mysqli_real_escape_string($conn, $_POST['customer_email']);
    $customer_adress  = mysqli_real_escape_string($conn, $_POST['customer_adress']);
    $customer_contact = mysqli_real_escape_string($conn, $_POST['customer_contact']);
    $customer_message          = mysqli_real_escape_string($conn, $_POST['customer_message']); // captures textarea input
    
    $order_date       = date("Y-m-d H:i:s"); 
    $status           = "Ordered";           

    // 2. Fetch all products currently inside the cart table
    $cart_sql = "SELECT * FROM tbl_cart";
    $cart_res = mysqli_query($conn, $cart_sql);
    $count = mysqli_num_rows($cart_res);

    if($count > 0)
    {
        while($row = mysqli_fetch_assoc($cart_res))
        {
            $product  = $row['tittle'];
            $price    = $row['price'];
            $quantity = $row['qty'];
            $total    = $price * $quantity;

            // 3. Insert into tbl_order (matching your exact column spelling: customer_adress)
            $order_sql = "INSERT INTO tbl_order (product, price, quantity, total, order_date, status, customer_name, customer_contact, customer_email, customer_adress, customer_message) 
                          VALUES ('$product', '$price', '$quantity', '$total', '$order_date', '$status', '$customer_name', '$customer_contact', '$customer_email', '$customer_adress', '$customer_message')";
            
            $order_res = mysqli_query($conn, $order_sql);

            // Optional debugging: Uncomment line below if orders still don't save to check database errors
            // if(!$order_res){ die("Database Error: " . mysqli_error($conn)); }
        }

        // 4. Clear the cart after a successful order
        $clear_cart = "DELETE FROM tbl_cart";
        mysqli_query($conn, $clear_cart);

        // 5. Redirect back to homepage with success message
        header('location: index.php?order=success');
        exit();
    }
    else
    {
        // Cart is empty
        header('location: cart.php');
        exit();
    }
}
else
{
    // Direct access not allowed
    header('location: checkout.php');
    exit();
}
?>
