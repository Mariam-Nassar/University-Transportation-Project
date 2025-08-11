<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $studentID = $_POST['studentID'];

    $conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
    if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

    $stmt = $conn->prepare("DELETE FROM `users` WHERE StudentID = ?");
    $stmt->bind_param("i", $studentID);

    if ($stmt->execute()) echo "Student deleted successfully!";
    else echo "Error: " . $stmt->error;

    $stmt->close();
    $conn->close();
}
?>
