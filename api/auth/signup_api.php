<?php
header("Content-Type: application/json");
include '../../template/php/connect.php'; // Ensure correct path to connect.php

// Decode the JSON payload
$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (!isset($data['name'], $data['email'], $data['password'], $data['phone'], $data['studentID'], $data['gender'], $data['DateOfBirth'], $data['year'])) {
    http_response_code(400); // Bad Request
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit;
}

// Assign variables
$name = $data['name'];
$email = $data['email'];
$password = password_hash($data['password'], PASSWORD_BCRYPT); // Secure password hashing
$phone = $data['phone'];
$studentID = $data['studentID'];
$gender = $data['gender'];
$dateOfBirth = $data['DateOfBirth'];
$year = $data['year'];

try {
    // Check if email or student ID already exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? OR studentID = ?");
    $stmt->bind_param("ss", $email, $studentID);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        http_response_code(409); // Conflict
        echo json_encode(["status" => "error", "message" => "Email or Student ID already exists"]);
        exit;
    }

    $stmt->close();

    // Insert new user into the database
    $insertQuery = "INSERT INTO users (name, email, password, phone, studentID, gender, DateOfBirth, year)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($insertQuery);
    $stmt->bind_param("ssssssss", $name, $email, $password, $phone, $studentID, $gender, $dateOfBirth, $year);

    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Signup successful"]);
    } else {
        throw new Exception("Failed to execute query: " . $stmt->error);
    }

    $stmt->close();
} catch (Exception $e) {
    http_response_code(500); // Internal Server Error
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}

// Close the database connection
$conn->close();
