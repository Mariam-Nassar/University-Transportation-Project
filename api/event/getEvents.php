<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';


$result = $conn->query("SELECT * FROM trip ORDER BY tripDate ASC");
$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

echo json_encode(['status' => 'success', 'events' => $events]);

$conn->close();
