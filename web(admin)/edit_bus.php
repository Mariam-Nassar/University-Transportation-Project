<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $busLine = $_POST['busLine'];
    $newDriverName = $_POST['newDriverName'];
    $newSeatsAvailable = $_POST['newSeatsAvailable'];
    $newBusPrice = $_POST['newBusPrice'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("UPDATE `routes` SET driverName = ?, seatsAvailable = ?, busPrice = ? WHERE busLine = ?");
    $stmt->bind_param("siis", $newDriverName, $newSeatsAvailable, $newBusPrice, $busLine);

    if ($stmt->execute()) echo "Bus details updated successfully!";
    else echo "Error: " . $stmt->error;

    $stmt->close();
    $conn->close();
}
?>
