<?php
include './db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"]);
    $password = trim($_POST["password"]);

    $errors = [];


    if (empty($email)) $errors[] = "Email is required.";
    if (empty($password)) $errors[] = "Password is required.";

    if (empty($errors)) {
        $stmt = $db->prepare("SELECT * FROM admin_db WHERE email = ?");
        $stmt->bind_param("s", $email); // 's' specifies the variable type => 'string'
        $stmt->execute();
        $result = $stmt->get_result();

        if ($adminData = $result->fetch_assoc()) {
            if (password_verify($password, $adminData['password'])) {
                $_SESSION['admin'] = $adminData['admin'];
                $_SESSION['email'] = $adminData['email'];
                $_SESSION["success"] = "Success! welcome to dashboard";
                header("Location: ./admin/dashboard.php");
                exit;
            }else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "No account found with this email.";
        }

        $stmt->close();
    }

    // Save errors and redirect back to register page
    $_SESSION["errors"] = $errors;
    header("Location: admin_login.php");
    exit;
}
