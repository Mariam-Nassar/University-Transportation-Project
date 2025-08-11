<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['authenticated'])) {
    $_SESSION['authenticated'] = false;
}

$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


?>