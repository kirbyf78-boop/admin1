<?php
session_start();

// 1. Clear the session variables
session_unset();

// 2. Destroy the session
session_destroy();

// 3. Redirect back to the login page
header("Location: admin_login.php"); 
exit();
?>