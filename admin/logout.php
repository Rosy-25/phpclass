<?php
session_start();

// Store logout message before destroying session
$_SESSION['success'] = "You have been logged out successfully.";
// Destroy session
session_destroy();

// Redirect to login page
header("Location: ../admin_login.php");
exit;
