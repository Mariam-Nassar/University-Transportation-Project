<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validate input data
$reservation_id = $data['reservation_id'] ?? null;

if (!$reservation_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Reservation ID is required']);
    exit;
}

// Fetch the reservation details
$stmt = $conn->prepare("SELECT event_id FROM event_reservations WHERE reservation_id = ?");
$stmt->bind_param("i", $reservation_id);
$stmt->execute();
$result = $stmt->get_result();
$reservation = $result->fetch_assoc();

if ($reservation) {
    $event_id = $reservation['event_id'];

    // Delete the reservation
    $stmt = $conn->prepare("DELETE FROM event_reservations WHERE reservation_id = ?");
    $stmt->bind_param("i", $reservation_id);
    $stmt->execute();

    // Increment the spots count for the event
    $stmt = $conn->prepare("UPDATE trip SET seatsAvailable = seatsAvailable + 1 WHERE eventID = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();

    echo json_encode(['status' => 'success', 'message' => 'Reservation canceled successfully']);
} else {
    http_response_code(404); // Not Found
    echo json_encode(['status' => 'error', 'message' => 'Reservation not found']);
}

$stmt->close();
$conn->close();
