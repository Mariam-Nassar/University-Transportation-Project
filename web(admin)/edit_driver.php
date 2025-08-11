<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $driverID = $_POST['driverID'];
    $newName = $_POST['newName'];
    $newPhone = $_POST['newPhone'];
    $newVehicleType = $_POST['newVehicleType'];
    $newVehiclePlate = $_POST['newVehiclePlate'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("UPDATE `drivers` SET name = ?, phone = ?, vehicle_type = ?, vehicle_plate = ? WHERE driver_id = ?");
    $stmt->bind_param("ssssi", $newName, $newPhone, $newVehicleType, $newVehiclePlate, $driverID);

    if ($stmt->execute()) {
        echo "Driver details updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
