<?php
header('Content-Type: application/json');
session_start();

include '../../template/php/connect.php';

$searchTerm = $_GET['q'] ?? ''; 

$stmt = $conn->prepare("
    SELECT eventID, eventName, tripDate, locat, seatsAvailable, eventPrice 
    FROM trip 
    WHERE eventName LIKE ? OR locat LIKE ?
");
$searchTerm = "%$searchTerm%";
$stmt->bind_param("ss", $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$events = [];
while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

echo json_encode([
    'status' => 'success',
    'events' => $events
]);

$stmt->close();
$conn->close();
