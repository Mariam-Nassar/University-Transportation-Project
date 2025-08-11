<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $eventID = $_POST['eventID'];
    $newEventName = $_POST['newEventName'];
    $newProgram = $_POST['newProgram'];
    $newTripDate = $_POST['newTripDate'];
    $newlocat = $_POST['newlocat'];
    $newSeatsAvailable = $_POST['newSeatsAvailable'];
    $newEventPrice = $_POST['newEventPrice'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("UPDATE `trip` SET eventName = ?, programOfEvent = ?, tripDate = ?, locat = ?, seatsAvailable = ?, eventPrice = ? WHERE eventID = ?");
    $stmt->bind_param("issssii", $newEventName, $newProgram, $newTripDate, $newlocat, $newSeatsAvailable, $newEventPrice, $eventID);

    if ($stmt->execute()) {
        echo "Event details updated successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>
