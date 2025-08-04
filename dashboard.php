<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Optional: Custom Styles -->
    <style>
        body {
            background-color: #f8f9fa;
        }

        .dashboard-card {
            max-width: 500px;
            margin: 100px auto;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }

        .welcome-message {
            font-size: 1.5rem;
            font-weight: 600;
        }
    </style>
</head>

<body>

    <div class="container">
        <div class="dashboard-card text-center">
            <?php if (isset($_SESSION['success'])) : ?>
                <div class="alert alert-success" style="font-weight: 800;">
                    <li><?= $_SESSION['success'] ?></li>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <h1 class="welcome-message mb-3">Welcome, <?= $_SESSION['fullname'] ?> 👋</h1>
            <p class="mb-4 text-muted">You're successfully logged in to your dashboard.</p>
            <a href="logout.php" class="btn btn-danger">Logout</a>
        </div>
    </div>

    <!-- Bootstrap JS (Optional if using interactive components) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>