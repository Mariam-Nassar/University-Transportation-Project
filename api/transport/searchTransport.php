<?php
header('Content-Type: application/json');
session_start();

// Include database connection
include '../../template/php/connect.php';

// Get search query
$searchTerm = $_GET['q'] ?? '';

$stmt = $conn->prepare("
    SELECT busLine, busName, driverName, seatsAvailable, busPrice 
    FROM routes 
    WHERE busLine LIKE ? OR busName LIKE ? OR driverName LIKE ?
");
$searchTerm = "%$searchTerm%";
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$stmt->execute();
$result = $stmt->get_result();

$routes = [];
while ($row = $result->fetch_assoc()) {
    $routes[] = $row;
}

echo json_encode($routes);

$stmt->close();
$conn->close();
