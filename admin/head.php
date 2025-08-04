<?php require_once '../db.php';

@session_start();


if (!isset($_SESSION['email'])) {
    $_SESSION['error'] = "You must log in first";
    header("Location: ../admin_login.php");
    exit;
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-width: 250px;
            --primary-color: #4e73df;
            --sidebar-bg: #2c3e50;
            --sidebar-active: #34495e;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fc;
            overflow-x: hidden;
        }

        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            background: var(--sidebar-bg);
            color: white;
            transition: all 0.3s;
            z-index: 1000;
        }

        #sidebar .sidebar-header {
            padding: 20px;
            background: rgba(0, 0, 0, 0.2);
        }

        #sidebar ul.components {
            padding: 20px 0;
        }

        #sidebar ul li a {
            padding: 12px 20px;
            font-size: 1em;
            display: block;
            color: #ddd;
            text-decoration: none;
            transition: all 0.3s;
        }

        #sidebar ul li a:hover {
            color: #fff;
            background: var(--sidebar-active);
        }

        #sidebar ul li.active>a {
            color: #fff;
            background: var(--sidebar-active);
        }

        #sidebar ul li a i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        #content {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            margin-left: var(--sidebar-width);
            transition: all 0.3s;
            padding-bottom: 60px;
            /* Footer height */
        }

        .navbar {
            padding: 15px 20px;
            background: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }

        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            margin-bottom: 20px;
        }

        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 1rem 1.35rem;
            font-weight: 600;
        }

        .table-responsive {
            padding: 0 20px;
        }

        .table th {
            border-top: none;
            font-weight: 600;
            color: #4e73df;
        }

        .badge-active {
            background-color: #1cc88a;
        }

        .badge-pending {
            background-color: #f6c23e;
        }

        .badge-suspended {
            background-color: #e74a3b;
        }

        .badge-banned {
            background-color: #5a5c69;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: calc(100% - var(--sidebar-width));
            height: 60px;
            line-height: 60px;
            background-color: white;
            margin-left: var(--sidebar-width);
            box-shadow: 0 -0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
            text-align: center;
            color: #858796;
            z-index: 10;
        }

        .action-btn {
            padding: 5px 10px;
            margin: 0 2px;
            border-radius: 4px;
            font-size: 12px;
        }

        .btn-edit {
            background-color: #36b9cc;
            color: white;
        }

        .btn-suspend {
            background-color: #f6c23e;
            color: white;
        }

        .btn-ban {
            background-color: #e74a3b;
            color: white;
        }

        .btn-activate {
            background-color: #1cc88a;
            color: white;
        }
    </style>
</head>