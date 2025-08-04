<?php
include '../db.php';

if (isset($_POST['update-profile'])) {
    $userId = $_POST['userid'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['number'];

    $sql = "UPDATE users SET name='$name', email='$email', number='$phone' WHERE userid='$userId'";
    $result = mysqli_query($db, $sql);
    if ($result) {
        $_SESSION['success'] = "Profile updated successfully";
        header("Location: profile.php");
    } else {
        $_SESSION['error'] = "Profile update failed";
        header("Location: profile.php");
    }
    header("Location: profile.php");
} 
header("Location: profile.php");
