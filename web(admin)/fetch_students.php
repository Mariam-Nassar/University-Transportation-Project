<?php
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM `users`";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Student ID</th>
                <th>Name</th>
                <th>Year</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['StudentID']}</td>
                <td>{$row['Name']}</td>
                <td>{$row['Year']}</td>
                <td>
                    <button onclick=\"editStudent('{$row['StudentID']}')\">Edit</button>
                    <button onclick=\"deleteStudent('{$row['StudentID']}')\">Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No students found.";
}

$conn->close();
?>
