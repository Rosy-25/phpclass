<?php
require_once '../db.php';

// Set redirect URL
$url = $_SERVER['HTTP_REFERER'] ?? 'manage-messages.php';

if (isset($_POST['delete_message'])) {
    $id = $_POST['userid'];
    mysqli_query($db, "DELETE FROM contact_db WHERE userid='$id'");
    $_SESSION['success'] = "message deleted successfully";
    $_SESSION['error'] = "message deletion failed";
    header("Location: $url");
}
