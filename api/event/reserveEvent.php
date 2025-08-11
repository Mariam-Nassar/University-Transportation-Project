<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validate input data
$user_id = $data['user_id'] ?? null;
$event_id = $data['event_id'] ?? null;

if (!$user_id || !$event_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'User ID and Event ID are required']);
    exit;
}

try {
    // Check if the user already has a reservation for this event
    $stmt = $conn->prepare("SELECT reservation_id FROM event_reservations WHERE user_id = ? AND event_id = ?");
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'You have already reserved a spot for this event']);
        exit;
    }
    $stmt->close();

    // Check event seat availability
    $stmt = $conn->prepare("SELECT seatsAvailable FROM trip WHERE eventID = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $event = $result->fetch_assoc();

    if (!$event) {
        http_response_code(404); // Not Found
        echo json_encode(['status' => 'error', 'message' => 'Event not found']);
        exit;
    }

    if ($event['seatsAvailable'] <= 0) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'No spots available']);
        exit;
    }

    // Reserve a spot
    $stmt = $conn->prepare("INSERT INTO event_reservations (user_id, event_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $user_id, $event_id);
    $stmt->execute();

    // Update available spots
    $stmt = $conn->prepare("UPDATE trip SET seatsAvailable = seatsAvailable - 1 WHERE eventID = ?");
    $stmt->bind_param("i", $event_id);
    $stmt->execute();

    echo json_encode(['status' => 'success', 'message' => 'Spot reserved successfully']);
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
