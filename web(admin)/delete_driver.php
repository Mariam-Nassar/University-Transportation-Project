<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $driverID = $_POST['driverID'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("DELETE FROM `drivers` WHERE driver_id = ?");
    $stmt->bind_param("i", $driverID);

    if ($stmt->execute()) {
        echo "Driver deleted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
