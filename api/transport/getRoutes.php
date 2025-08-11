<?php
header('Content-Type: application/json');
include '../../template/php/connect.php';


$result = $conn->query("SELECT * FROM routes");
$routes = [];

while ($row = $result->fetch_assoc()) {
    $routes[] = $row;
}

echo json_encode($routes);
$conn->close();
