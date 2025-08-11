<?php
header('Content-Type: application/json');
session_start();

// Check if the user is authenticated
if (!isset($_SESSION['authenticated']) || !$_SESSION['authenticated']) {
    http_response_code(401); // Unauthorized
    echo json_encode(['status' => 'error', 'message' => 'User not authenticated']);
    exit;
}

// Include database connection
include '../../template/php/connect.php';

// Fetch user details using user_id
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'User ID not found in session']);
    exit;
}

$stmt = $conn->prepare("SELECT Name, Email, Phone, StudentID, Year FROM users WHERE ID = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        'status' => 'success',
        'data' => $user
    ]);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['status' => 'error', 'message' => 'User not found']);
}

// Close connections
$stmt->close();
$conn->close();
