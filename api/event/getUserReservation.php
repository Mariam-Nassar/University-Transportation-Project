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

// Get the logged-in user's ID
$user_id = $_SESSION['user_id'] ?? null;

if (!$user_id) {
    http_response_code(400); // Bad Request
    echo json_encode(['status' => 'error', 'message' => 'User ID not found in session']);
    exit;
}

// Fetch user reservations
$stmt = $conn->prepare("
    SELECT 
        r.reservation_id,
        t.eventName,
        t.tripDate,
        t.locat,
        t.eventPrice
    FROM 
        event_reservations AS r
    INNER JOIN 
        trip AS t
    ON 
        r.event_id = t.eventID
    WHERE 
        r.user_id = ?
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$reservations = [];
while ($row = $result->fetch_assoc()) {
    $reservations[] = [
        'reservation_id' => $row['reservation_id'],
        'eventName' => $row['eventName'],
        'tripDate' => $row['tripDate'],
        'locat' => $row['locat'],
        'eventPrice' => $row['eventPrice']
    ];
}

echo json_encode([
    'status' => 'success',
    'reservations' => $reservations
]);

$stmt->close();
$conn->close();
