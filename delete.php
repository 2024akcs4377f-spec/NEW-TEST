<?php
$servername = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "patients_records";

$conn = new mysqli($servername, $dbuser, $dbpassword, $dbname);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "DELETE FROM patients_records WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully.<br>";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}

$conn->close();

echo "<a href='read.php'>Back to records</a>";
?>
