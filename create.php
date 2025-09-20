<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $patientnames = $_POST["patientnames"];
    $attendant = $_POST["attendant"];
    $telnumber = $_POST["telnumber"];
    $date = $_POST["date"];
    $origin = $_POST["origin"];
    $disease = $_POST["disease"];
    $medicine = $_POST["medicine"];

    $servername = "localhost";
    $dbuser = "root";
    $dbpassword = ""; 
    $dbname = "patients_records";

    $conn = new mysqli($servername, $dbuser, $dbpassword, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $sql = "INSERT INTO patients_records (Patientnames, Attendant, Telephone_number, Date, Origin, Disease, Medicine) 
            VALUES ('$patientnames', '$attendant', '$telnumber','$date', '$origin', '$disease', '$medicine')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully.<br>";
    } else {
        echo "Error: " . $conn->error;
    }

    $conn->close();
}
?>
<a href="read.php">View All Records</a>
