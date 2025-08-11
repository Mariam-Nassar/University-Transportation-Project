<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$data = json_decode(file_get_contents("php://input"), true);

$email = $data['email'] ?? null;
$password = $data['password'] ?? null;

if (!$email || !$password) {
    echo json_encode(['status' => 'error', 'message' => 'Email and password are required']);
    http_response_code(400); 
    exit;
}

$stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(['status' => 'error', 'message' => 'No user found for this email']);
    http_response_code(404);
    exit;
}

if (password_verify($password, $user['Password'])) {
    $_SESSION['user_id'] = $user['ID'];
    $_SESSION['authenticated'] = true;

    echo json_encode([
        'status' => 'success',
        'user' => [
            'id' => $user['ID'],
            'name' => $user['Name']
        ]
    ]);
    http_response_code(200); 
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid credentials']);
    http_response_code(401); 
}

$stmt->close();
$conn->close();
