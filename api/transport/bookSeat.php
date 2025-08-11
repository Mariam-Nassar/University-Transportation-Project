<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validate input data
$user_id = $data['user_id'] ?? null;
$route_id = $data['busLine'] ?? null;

if (!$user_id || !$route_id) {
    http_response_code(400); 
    echo json_encode(['status' => 'error', 'message' => 'User ID and Route ID are required']);
    exit;
}

try {
    // Check if the user already has a booking for this route
    $stmt = $conn->prepare("SELECT booking_id FROM bookings WHERE user_id = ? AND route_id = ?");
    $stmt->bind_param("ii", $user_id, $route_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'You have already booked this route']);
        exit;
    }
    $stmt->close();

    // Check seat availability
    $stmt = $conn->prepare("SELECT seatsAvailable FROM routes WHERE busLine = ?");
    $stmt->bind_param("i", $route_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $route = $result->fetch_assoc();

    if ($route && $route['seatsAvailable'] > 0) {
        // Book a seat
        $stmt = $conn->prepare("INSERT INTO bookings (user_id, route_id) VALUES (?, ?)");
        $stmt->bind_param("ii", $user_id, $route_id);
        $stmt->execute();

        // Update seat count
        $stmt = $conn->prepare("UPDATE routes SET seatsAvailable = seatsAvailable - 1 WHERE busLine = ?");
        $stmt->bind_param("i", $route_id);
        $stmt->execute();

        echo json_encode(['status' => 'success', 'message' => 'Seat booked successfully']);
    } else {
        http_response_code(400); // Bad Request
        echo json_encode(['status' => 'error', 'message' => 'No seats available']);
    }

    $stmt->close();
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}

$conn->close();
