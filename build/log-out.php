<?php
    // include configure.php
    include('../includes/config.php');
    // 1. Destroy the session
    session_destroy(); // unset $_SESSION['user'] = $username;

    // 2.Redirect to login page
    header('location:' .SITEURL. 'build/log-in.php');
?>