<?php
$conn = new mysqli("uni-db.cd80usk8ott5.us-east-2.rds.amazonaws.com", "admin", "Omar230103273", "U");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM `trip`";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<table border='1'>
            <tr>
                <th>Event ID</th>
                <th>Event Name</th>
                <th>Program</th>
                <th>Trip Date</th>
                <th>locat</th>
                <th>Seats Available</th>
                <th>Event Price</th>
                <th>Actions</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['eventID']}</td>
                <td>{$row['eventName']}</td>
                <td>{$row['programOfEvent']}</td>
                <td>{$row['tripDate']}</td>
                <td>{$row['locat']}</td>
                <td>{$row['seatsAvailable']}</td>
                <td>{$row['eventPrice']}</td>
                <td>
                    <button onclick=\"editEvent('{$row['eventID']}')\">Edit</button>
                    <button onclick=\"deleteEvent('{$row['eventID']}')\">Delete</button>
                </td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "No events found.";
}

$conn->close();
?>
