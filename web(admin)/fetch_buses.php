<?php
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM `routes`";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Bus Name</th>
                <th>Bus Line</th>
                <th>Bus Point</th>
                <th>Driver Name</th>
                <th>Driver Number</th>
                <th>Seats Available</th>
                <th>Bus Price</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['busName']}</td>
                <td>{$row['busLine']}</td>
                <td>{$row['busPoint']}</td>
                <td>{$row['driverName']}</td>
                <td>{$row['driverNumber']}</td>
                <td>{$row['seatsAvailable']}</td>
                <td>{$row['busPrice']}</td>
                <td>
                    <button onclick=\"editBus('{$row['busLine']}')\">Edit</button>
                    <button onclick=\"deleteBus('{$row['busLine']}')\">Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No buses found.";
}

$conn->close();
?>
