<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentID = $_POST['studentID'];
    $newName = $_POST['newName'];
    $newYear = $_POST['newYear'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("UPDATE `users` SET Name = ?, Year = ? WHERE StudentID = ?");
    $stmt->bind_param("sii", $newName, $newYear, $studentID);

    if ($stmt->execute()) echo "Student details updated successfully!";
    else echo "Error: " . $stmt->error;

    $stmt->close();
    $conn->close();
}
?>
