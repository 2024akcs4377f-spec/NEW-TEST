<?php
$servername = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "patients_records";

$conn = new mysqli($servername, $dbuser, $dbpassword, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM patients_records";
$result = $conn->query($sql);

echo "<h1>Patient Records</h1>";
echo "<table border='1' cellpadding='8'>
        <tr>
            <th>ID</th>
            <th>Patient Names</th>
            <th>Attendant</th>
            <th>Telephone</th>
            <th>Date</th>
            <th>Origin</th>
            <th>Disease</th>
            <th>Medicine</th>
            <th>Actions</th>
        </tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['Patientnames']}</td>
                <td>{$row['Attendant']}</td>
                <td>{$row['Telephone_number']}</td>
                <td>{$row['Date']}</td>
                <td>{$row['Origin']}</td>
                <td>{$row['Disease']}</td>
                <td>{$row['Medicine']}</td>
                <td>
                    <a href='update.php?id={$row['id']}'>Edit</a> | 
                    <a href='delete.php?id={$row['id']}' onclick='return confirm(\"Delete this record?\")'>Delete</a>
                </td>
            </tr>";
    }
} else {
    echo "<tr><td colspan='9'>No records found.</td></tr>";
}

echo "</table>";

$conn->close();
?>
<br><a href="form.html">Add New Record</a>
