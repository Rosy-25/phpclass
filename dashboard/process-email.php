<?php
include '../db.php';

if (isset($_POST['update'])) {
    $userId = $_POST['userid'];
    $email = trim($_POST['email']);

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = "Invalid email format";
        header("Location: change-email.php");
        exit();
    }
  

    $sql = "UPDATE users SET email='$email' WHERE userid='$userId'";
    $result = mysqli_query($db, $sql);
    if ($result) {
        $_SESSION['success'] = "Email updated successfully";
        header("Location: change-email.php");
    } else {
        $_SESSION['error'] = "Email update failed";
        header("Location: change-email.php");
    }
    header("Location: change-email.php");
} 
header("Location: change-email.php");
