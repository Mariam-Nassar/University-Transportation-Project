<?php
// Grab form inputs
$name          = $_POST['name'];
$email         = $_POST['email'];
$phone         = $_POST['phone'];
$vehicle_type  = $_POST['vehicle_type'];
$vehicle_plate = $_POST['vehicle_plate'];
$rating        = $_POST['rating'];
$total_ratings = $_POST['total_ratings'];
$password      = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Connect to the database
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");

// Check connection
if ($conn->connect_error) {
    die('Connection Failed: ' . $conn->connect_error);
} else {
    // Insert into the `drivers` table
    $stmt = $conn->prepare("INSERT INTO `drivers` 
        (name, email, phone, vehicle_type, vehicle_plate, rating, total_ratings, password_hash, created_at) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    // Bind parameters (sssissis)
    $stmt->bind_param(
        "sssissis",
        $name,
        $email,
        $phone,
        $vehicle_type,
        $vehicle_plate,
        $rating,
        $total_ratings,
        $password
    );

    // Execute and check result
    if ($stmt->execute()) {
        echo "Driver Added Successfully...";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
