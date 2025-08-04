<?php
require_once '../db.php';

// Set redirect URL
$url = $_SERVER['HTTP_REFERER'] ?? 'all-user.php';

if (isset($_POST['update_user'])) {
    $id = $_POST['userid'];
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    mysqli_query($db, "UPDATE users SET name='$name', email='$email' WHERE userid='$id'");
    $_SESSION['success'] = "User updated successfully";
    $_SESSION['error'] = "User update failed";
    header("Location: $url");
} elseif (isset($_POST['suspend_user'])) {
    $id = $_POST['userid'];
    mysqli_query($db, "UPDATE users SET status='suspended' WHERE userid='$id'");
    $_SESSION['success'] = "User suspended successfully";
    $_SESSION['error'] = "User suspension failed";
    header("Location: $url");
} elseif (isset($_POST['delete_user'])) {
    $id = $_POST['userid'];
    mysqli_query($db, "DELETE FROM users WHERE userid='$id'");
    $_SESSION['success'] = "User deleted successfully";
    $_SESSION['error'] = "User deletion failed";
    header("Location: $url");
}
