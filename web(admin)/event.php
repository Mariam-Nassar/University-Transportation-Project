<?php
// Check if all form fields are set
if (
    isset($_POST['eventID']) &&
    isset($_POST['eventName']) &&
    isset($_POST['programOfEvent']) &&
    isset($_POST['tripDate']) &&
    isset($_POST['locat']) &&
    isset($_POST['seatsAvailable']) &&
    isset($_POST['eventPrice'])
) {
    // Grab form inputs
    $eventID        = $_POST['eventID'];
    $eventName      = $_POST['eventName'];
    $programOfEvent = $_POST['programOfEvent'];
    $tripDate       = $_POST['tripDate'];
    $locat          = $_POST['locat'];
    $seatsAvailable = $_POST['seatsAvailable'];
    $eventPrice     = $_POST['eventPrice'];

    // Connect to the 'U' database
    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");

    // Check connection
    if ($conn->connect_error) {
        die('Connection Failed: ' . $conn->connect_error);
    } else {
        // Insert into table named `trip`
        $stmt = $conn->prepare("INSERT INTO `trip`
            (eventID, eventName, programOfEvent, tripDate, locat, seatsAvailable, eventPrice)
            VALUES (?, ?, ?, ?, ?, ?, ?)");

        // Bind parameters (isssiii)
        $stmt->bind_param(
            "issssii",
            $eventID,
            $eventName,
            $programOfEvent,
            $tripDate,
            $locat,
            $seatsAvailable,
            $eventPrice
        );

        // Execute and check result
        if ($stmt->execute()) {
            echo "Event Added Successfully...";
        } else {
            echo "Error: " . $stmt->error;
        }

        $stmt->close();
        $conn->close();
    }
} else {
    echo "All fields are required. Please fill in all the details.";
}
?>
