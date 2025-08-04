<?php
include './db.php';


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $errors = [];


    if (empty($email)) $errors[] = "Email is required.";
    if (empty($password)) $errors[] = "Password is required.";

    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param("s", $email); // 's' specifies the variable type => 'string'
        $stmt->execute();
        $result = $stmt->get_result();

        if ($user = $result->fetch_assoc()) {
            if ($user['status'] === 'supended') {
            $errors[] = "Opp! Your account has been suspended. Please contact support for further assistance.";
            } elseif ($user['status'] === 'banned') {
            $errors[] = "Opp! Your account has been banned. Please contact support for further assistance.";
            } elseif (password_verify($password, $user['password'])) {
            $_SESSION['userid'] = $user['userid'];
            $_SESSION['email'] = $user['email'];
            $_SESSION["success"] = "Success! welcome to dashboard";
            header("Location: ./dashboard/welcome.php");
            exit;
            } else {
            $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "No account found with this email.";
        }

        $stmt->close();
    }

    // Save errors and redirect back to register page
    $_SESSION["errors"] = $errors;
    header("Location: login.php");
    exit;
}
