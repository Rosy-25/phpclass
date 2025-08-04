<?php

require './db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $firstName = trim($_POST["firstName"]);
    $lastName = trim($_POST['lastName']);
    $email = trim($_POST["email"]);
    $phoneNumber = trim($_POST["phoneNumber"]);
    $Subject = trim($_POST['subject']);
    $Message = trim($_POST['message']);


    $errors = [];

    // Validate input
    if (empty($firstName)) {
        $errors[] = "Enter your firstName.";
    }

    if (empty($lastName)) {
        $errors[] = "Enter your lastname";
    }

    if (empty($email)) {
        $errors[] = "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if (empty($phoneNumber)) {
        $errors[] = "Enter your phoneNumber.";
    } elseif (!preg_match("/^[0-9]{11}$/", $phoneNumber)) {
        $errors[] = "Invalid phoneNumber format.";
    }

    if (empty($Subject)) {
        $errors[] = "Enter your subject of the subject";
    }


    if (empty($Message)) {
        $errors[] = "Enter your message body";
    }

    $userId = uniqid();


    // If no errors, insert into database
    if (empty($errors)) {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $db->prepare("INSERT INTO contact_db (firstName, lastName, email, phoneNumber, subject, message, userid) VALUES (?, ?, ?, ?, ?, ?,?)");
        $stmt->bind_param("sssssss", $firstName, $lastName, $email, $phoneNumber, $Subject, $Message, $userId);

        if ($stmt->execute()) {
            $_SESSION["success"] = "message sent successfully!";
            header("Location: contact-us.php");
            exit;
        } else {
            $errors[] = "An error occurred while sending your message.";
        }

        $stmt->close();
    }

    // Save errors and redirect back to register page
    $_SESSION["errors"] = $errors;
    header("Location: contact-us.php");
    exit;
}
