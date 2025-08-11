<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validate input data
$booking_id = $data['booking_id'] ?? null;

if (!$booking_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'Booking ID is required']);
    exit;
}

// Fetch the booking details BEFORE attempting to delete
$stmt = $conn->prepare("SELECT route_id FROM bookings WHERE booking_id = ?");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    // Booking exists, retrieve route_id
    $booking = $result->fetch_assoc();
    $route_id = $booking['route_id'];

    // Proceed to delete the booking
    $stmt = $conn->prepare("DELETE FROM bookings WHERE booking_id = ?");
    $stmt->bind_param("i", $booking_id);
    if ($stmt->execute()) {
        // Increment available seats for the route
        $stmt = $conn->prepare("UPDATE routes SET seatsAvailable = seatsAvailable + 1 WHERE busLine = ?");
        $stmt->bind_param("i", $route_id);
        $stmt->execute();

        // Success response
        echo json_encode(['status' => 'success', 'message' => 'Booking canceled successfully']);
    } else {
        // Error if the DELETE fails
        http_response_code(500); // Internal Server Error
        echo json_encode(['status' => 'error', 'message' => 'Failed to cancel booking']);
    }
} else {
    // Booking not found
    http_response_code(404); // Not Found
    echo json_encode(['status' => 'error', 'message' => 'Booking not found']);
}

$stmt->close();
$conn->close();
