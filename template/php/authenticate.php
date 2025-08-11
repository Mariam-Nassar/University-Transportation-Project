<?php
session_start();
$_SESSION['authenticated'] = true;
$_SESSION['user_id'] = $user['ID'];
$_SESSION['email'] = $user['Email'];
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE Email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['Password'])) {
            $_SESSION['authenticated'] = true;
            $_SESSION['username'] = $user['Name'];
            $_SESSION['email'] = $user['Email'];

            header("Location: /Home/home.php");
            exit;
        } else {
            $_SESSION['error'] = "Invalid password. Please try again.";
            header("Location: /Home/login.php");
            exit;
        }
    } else {
        $_SESSION['error'] = "No account found with this email.";
        header("Location: /Home/login.php");
        exit;
    }

    $stmt->close();
}

$conn->close();
