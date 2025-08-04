<?php
require '../db.php';

if (!isset($_SESSION['userid'])) {
  $_SESSION['error'] = "Please login to access this page";
  header("Location: ../login.php");
  exit;
}
?>
<?php

// Fetching user from database with prepared statement for security
$userId = $_SESSION['userid'];

$sql = "SELECT * FROM users WHERE userid = ?";
$stmt = mysqli_prepare($db, $sql);

if ($stmt) {
  mysqli_stmt_bind_param($stmt, "s", $userId);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if (mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $userFullName = $row['name'];
    $userEmail = $row['email'];
    $userNumber = $row['number'];
    
  } else {
    $error = "No user found";
  }
  mysqli_stmt_close($stmt);
} else {
  $error = "Database query failed";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="welcome.css">
</head>