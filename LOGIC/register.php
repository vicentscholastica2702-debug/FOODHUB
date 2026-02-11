<?php
session_start();
require "connection.php";

if (isset($_POST['register'])) {

    // 1️⃣ Sanitize & validate inputs
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    if ($password !== $confirm_password) {
        die("Passwords do not match.");
    }

    if (strlen($password) < 6) {
        die("Password must be at least 6 characters.");
    }

    // 2️⃣ Check if email exists
    $check_stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $check_stmt->bind_param("s", $email);
    $check_stmt->execute();
    $check_stmt->store_result();

    if ($check_stmt->num_rows > 0) {
        die("Email already registered.");
    }
    $check_stmt->close();

    // 3️⃣ Handle profile picture upload securely
    $upload_dir = "userProfiles/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $file = $_FILES['profile_picture'];

    if ($file['error'] !== 0) {
        die("File upload error.");
    }

    // Validate file size (max 2MB)
    if ($file['size'] > 2 * 1024 * 1024) {
        die("File too large. Maximum 2MB allowed.");
    }

    // Validate actual image type (stronger than MIME check)
    $image_info = getimagesize($file['tmp_name']);
    if ($image_info === false) {
        die("Uploaded file is not a valid image.");
    }

    $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($image_info['mime'], $allowed_types)) {
        die("Only JPG, PNG, GIF allowed.");
    }

    // Generate secure unique filename
    $file_ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $new_filename = uniqid("USER_", true) . "." . $file_ext;

    $target_path = $upload_dir . $new_filename;

    if (!move_uploaded_file($file['tmp_name'], $target_path)) {
        die("Failed to save profile picture.");
    }

    // 4️⃣ Hash password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 5️⃣ Insert user using prepared statement
    $stmt = $conn->prepare("INSERT INTO users (email, password, profile_picture) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $email, $hashed_password, $target_path);

    if ($stmt->execute()) {

    // Get inserted user ID
    $user_id = $stmt->insert_id;

    // Store session data
    $_SESSION['user_id'] = $user_id;
    $_SESSION['user_email'] = $email;
    $_SESSION['profile_picture'] = $target_path;

    header("Location: userDB.php");
    exit();
}

    $stmt->close();
    $conn->close();
}
?>
