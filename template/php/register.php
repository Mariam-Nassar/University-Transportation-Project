<?php
header('Content-Type: application/json');
include 'connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        $data = json_decode(file_get_contents("php://input"), true);

        $name = $data['name'] ?? null;
        $email = $data['email'] ?? null;
        $student_id = $data['student_id'] ?? null;
        $phone = $data['phone'] ?? null;
        $password = $data['password'] ?? null;
        $gender = $data['gender'] ?? null;
        $dob = $data['dob'] ?? null;
        $year = $data['year'] ?? null;

        if (!$name || !$email || !$phone || !$password || !$gender || !$dob || !$year) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
            exit;
        }

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("
    INSERT INTO users (name, email, StudentID, phone, password, gender, DateOfBirth, year)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
");
        $stmt->bind_param("ssissssi", $name, $email, $student_id, $phone, $hashed_password, $gender, $dob, $year);


        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Registration successful']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to register user']);
        }

        $stmt->close();
    } catch (Exception $e) {
        echo json_encode(['status' => 'error', 'message' => 'An unexpected error occurred: ' . $e->getMessage()]);
    }
} else {
    http_response_code(405); // Method Not Allowed
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}

$conn->close();
