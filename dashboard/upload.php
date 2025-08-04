<?php require '../db.php'; // database connection

if (isset($_POST['submit'])) {
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $imageName = $_FILES['image']['name'];
        $imageTmp  = $_FILES['image']['tmp_name'];
        $imageExt  = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
        $allowed   = ['jpg', 'jpeg', 'png'];

        $userId = $_POST['userId'] ?? $_SESSION['userid'];

        if (in_array($imageExt, $allowed)) {
            $newName = uniqid() . '.' . $imageExt;
            $uploadPath = 'uploads/' . $newName;

            if (move_uploaded_file($imageTmp, $uploadPath)) {
                $query = "UPDATE users SET image = ? WHERE userid = ?";
                $stmt = $db->prepare($query);
                $stmt->bind_param("ss", $newName, $userId);

                if ($stmt->execute()) {
                    $_SESSION['success'] = "Image uploaded and saved to profile.";
                    header("Location: welcome.php");
                    exit;
                } else {
                    $_SESSION['errors'] = "Image uploaded, but DB update failed: " . $stmt->error;
                    header("Location: image.php");
                    exit;
                }
            } else {
                $_SESSION['errors'] = "Failed to move uploaded file.";
                header("Location: image.php");
                exit;
            }
        } else {
            $_SESSION['errors'] = "Invalid image type. Allowed: jpg, jpeg, png.";
            header("Location: image.php");
            exit;
        }
    } else {
        $_SESSION['errors'] = "No image selected or upload errors.";
        header("Location: image.php");
        exit;
    }
}