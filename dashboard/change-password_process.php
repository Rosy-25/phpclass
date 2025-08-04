<?php
require '../config/db.php'; 

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['change_password'])) {
    $id = trim($_POST['id']);
    $currentPassword = trim($_POST['current_password']);
    $newPassword = trim($_POST['password']);
    $confirmPassword = trim($_POST['compassword']);

    // Check if new passwords match
    if ($newPassword !== $confirmPassword) {
        $_SESSION['message'] = 'New passwords do not match.';
        $_SESSION['message_type'] = 'error';
        header("Location: profile");
        exit;
    }

    // Fetch current hashed password from DB
    $query = "SELECT password FROM admin WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->bind_result($hashedCurrentPassword);
    $stmt->fetch();
    $stmt->close();

    // Verify current password
    if (!password_verify($currentPassword, $hashedCurrentPassword)) {
        $_SESSION['message'] = 'Current password is incorrect.';
        $_SESSION['message_type'] = 'error';
        header("Location: profile");
        exit;
    }

    // Hash and update new password
    $newHashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $updateQuery = "UPDATE admin SET password = ? WHERE id = ?";
    $updateStmt = $conn->prepare($updateQuery);

    if ($updateStmt) {
        $updateStmt->bind_param('si', $newHashedPassword, $id);
        if ($updateStmt->execute()) {
            $_SESSION['message'] = 'Password changed successfully.';
            $_SESSION['message_type'] = 'success';
        } else {
            $_SESSION['message'] = 'Failed to change password. Please try again.';
            $_SESSION['message_type'] = 'error';
        }
        $updateStmt->close();
    } else {
        $_SESSION['message'] = 'Database error. Please contact support.';
        $_SESSION['message_type'] = 'error';
    }

    header("Location: profile");
    exit;
}
?>
