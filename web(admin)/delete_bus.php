<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $busLine = $_POST['busLine'];

    // Check if busLine is valid
    if (empty($busLine)) {
        echo "Invalid Bus Line.";
        exit;
    }

    // Database connection
    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Delete query
    $sql = "DELETE FROM `routes` WHERE busLine = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $busLine);

    if ($stmt->execute()) {
        if ($stmt->affected_rows > 0) {
            echo "Bus deleted successfully.";
        } else {
            echo "Bus not found.";
        }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
