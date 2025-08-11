<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

$data = json_decode(file_get_contents("php://input"), true);

$user_id = $data['user_id'] ?? null;

if (!$user_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'User ID is required']);
    exit;
}


$stmt = $conn->prepare("SELECT b.booking_id AS booking_id, r.busName AS route_name, r.seatsAvailable 
                        FROM bookings b
                        INNER JOIN routes r ON b.route_id = r.busLine
                        WHERE b.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$bookings = [];
while ($row = $result->fetch_assoc()) {
    $bookings[] = $row;
}

echo json_encode(['status' => 'success', 'bookings' => $bookings]);

$stmt->close();
$conn->close();
