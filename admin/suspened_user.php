<?php
require_once '../db.php';

if (isset($_POST['unsuspend_user'])) {
    $id = $_POST['userid'];
    mysqli_query($db, "UPDATE users SET status='active' WHERE userid='$id'");
    $_SESSION['success'] = "User Unsuspended successfully";
    $_SESSION['error'] = "User Unsuspension failed";
    header("Location: ./supended.php");
} 
