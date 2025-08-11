<?php
// Grab form inputs
$busName        = $_POST['busName'];
$busLine        = $_POST['busLine'];
$busPoint       = $_POST['busPoint'];
$driverName     = $_POST['driverName'];
$driverNumber   = $_POST['driverNumber'];
$seatsAvailable = $_POST['seatsAvailable'];
$busPrice       = $_POST['busPrice'];

// Connect to the 'buses' database (as seen in your phpMyAdmin screenshot)
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");


// Check connection
if($conn->connect_error){
    die('Connection Failed: ' . $conn->connect_error);
} else {
    // Insert into table named `routes`
    $stmt = $conn->prepare("INSERT INTO `routes`
        (busName, busLine, busPoint, driverName, driverNumber, seatsAvailable, busPrice)
        VALUES (?, ?, ?, ?, ?, ?, ?)");

    // Bind parameters (sissiii)
    // 1) busName        => string
    // 2) busLine        => int
    // 3) busPoint       => string
    // 4) driverName     => string
    // 5) driverNumber   => int
    // 6) seatsAvailable => int
    // 7) busPrice       => int
    $stmt->bind_param(
        "sissiii",
        $busName,
        $busLine,
        $busPoint,
        $driverName,
        $driverNumber,
        $seatsAvailable,
        $busPrice
    );

    // Execute and check result
    if($stmt->execute()){
        echo "Bus Added Successfully...";
    } else {
        // In case of SQL error, echo the error
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
