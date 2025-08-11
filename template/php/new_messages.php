<?php
session_start();
include 'connect.php';


if (!isset($_SESSION['user_id'])) {
    die("Error: User is not logged in.");
}
$sender_id = $_SESSION['user_id'];


if (!isset($_POST['receiver_id']) || !isset($_POST['message'])) {
    die("Error: Missing receiver ID or message.");
}

$receiver_id = $_POST['receiver_id'];
$message = $_POST['message'];


$stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $sender_id, $receiver_id, $message);

if ($stmt->execute()) {
    echo "Message sent successfully!";
} else {
    echo "Error: " . $stmt->error;
}
$stmt->close();
$conn->close();
