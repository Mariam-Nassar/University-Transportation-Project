<?php
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM `drivers`";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Driver ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Vehicle Type</th>
                <th>Vehicle Plate</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['driver_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
                <td>{$row['phone']}</td>
                <td>{$row['vehicle_type']}</td>
                <td>{$row['vehicle_plate']}</td>
                <td>
                    <button onclick=\"editDriver({$row['driver_id']})\">Edit</button>
                    <button onclick=\"deleteDriver({$row['driver_id']})\">Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No drivers found.";
}

$conn->close();
?>
