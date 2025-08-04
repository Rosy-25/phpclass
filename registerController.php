<?php

require './db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $number = trim($_POST["number"]);
    $password = trim($_POST["password"]);

    $errors = [];

    // Validate input
    if (empty($name)) {
        $errors[] = "Enter your name.";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($number)) {
        $errors[] = "Enter your number.";
    } elseif (!preg_match("/^[0-9]{11}$/", $number)) {
        $errors[] = "Invalid number format.";
    }

    if (empty($password)) {
        $errors[] = "Password is required.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    // Check if email already exists
    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Email already exists.";
        }

        $stmt->close();
    }

     // Check if number already exists
    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE number = ?");
        $stmt->bind_param("s", $number);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $errors[] = "Phone number already exists.";
        }

        $stmt->close();
    }
    $userid = uniqid();


    // If no errors, insert into database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO users (name, email, number, password, userid) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $number, $hashed_password, $userid);

        if ($stmt->execute()) {
            $_SESSION["success"] = "Registration successful!";
            header("Location: login.php");
            exit;
        } else {
            $errors[] = "An error occurred during registration.";
        }

        $stmt->close();
    }

    // Save errors and redirect back to register page
    $_SESSION["errors"] = $errors;
    header("Location: register.php");
    exit;
}
