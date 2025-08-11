<?php
session_start();
include 'connect.php';

$user_id = $_SESSION['user_id']; 
$driver_id = $_GET['driver_id']; 

$stmt = $conn->prepare("SELECT * FROM messages WHERE (sender_id = ? AND receiver_id = ?) OR (sender_id = ? AND receiver_id = ?) ORDER BY timestamp");
$stmt->bind_param("iiii", $user_id, $driver_id, $driver_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];
while ($row = $result->fetch_assoc()) {
    $messages[] = $row;
}

echo json_encode($messages);
