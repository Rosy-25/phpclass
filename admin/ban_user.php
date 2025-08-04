<?php
require_once '../db.php';
@session_start();  // You were missing this crucial line!

// Set redirect URL
$url = $_SERVER['HTTP_REFERER'] ?? 'active-user.php';

if (isset($_POST['ban_user'])) {
    $id = mysqli_real_escape_string($db, $_POST['userid']);
    $query = mysqli_query($db, "UPDATE users SET status='banned' WHERE userid='$id'");
    
    if ($query && mysqli_affected_rows($db) > 0) {
        $_SESSION['success'] = "User banned successfully";
    } else {
        $_SESSION['error'] = "User ban failed: " . mysqli_error($db);
    }
    
    header("Location: $url");
    exit();
}

if (isset($_POST['unban_user'])) {
    $id = mysqli_real_escape_string($db, $_POST['userid']);
    $query = mysqli_query($db, "UPDATE users SET status='active' WHERE userid='$id'");
    
    if ($query && mysqli_affected_rows($db) > 0) {
        $_SESSION['success'] = "User unbanned successfully";
    } else {
        $_SESSION['error'] = "User unban failed: " . mysqli_error($db);
    }
    
    header("Location: $url");
    exit();
}
?>