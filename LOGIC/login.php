<?php
session_start();
require "connection.php";

if (isset($_POST['login'])) {

    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'];

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: ../index.php?error=invalid");
        exit();
    }

    $stmt = $conn->prepare("SELECT user_id, password, profile_picture, role FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {

        $stmt->bind_result($user_id, $hashed_password, $profile_picture, $role);
        $stmt->fetch();

        if (password_verify($password, $hashed_password)) {

            $_SESSION['user_id'] = $user_id;
            $_SESSION['user_email'] = $email;
            $_SESSION['profile_picture'] = $profile_picture;
            $_SESSION['role'] = $role;

            if ($role === "admin") {
                header("Location: adminDB.php");
            } else {
                header("Location: userDB.php");
            }
            exit();

        } else {
            header("Location: ../STRUCTURE/index.php?error=wrong");
            exit();
        }

    } else {
        header("Location: ../STRUCTURE/index.php?error=wrong");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>

?>
