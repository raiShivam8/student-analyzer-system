<?php
session_start();

// If already logged in → go to dashboard
if(isset($_SESSION['user_id'])){
    if($_SESSION['role'] == 'admin'){
        header("Location: admin/dashboard.php");
    } else {
        header("Location: user/dashboard.php");
    }
    exit();
}

// Default → go to REGISTER page first
header("Location: auth/register.php");
exit();