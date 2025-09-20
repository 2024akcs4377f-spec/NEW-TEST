<?php
$servername = "localhost";
$dbuser = "root";
$dbpassword = "";
$dbname = "patients_records";

$conn = new mysqli($servername, $dbuser, $dbpassword, $dbname);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $patientnames = $_POST["patientnames"];
        $attendant = $_POST["attendant"];
        $telnumber = $_POST["telnumber"];
        $date = $_POST["date"];
        $origin = $_POST["origin"];
        $disease = $_POST["disease"];
        $medicine = $_POST["medicine"];

        $sql = "UPDATE patients_records SET 
                    Patientnames='$patientnames', 
                    Attendant='$attendant', 
                    Telephone_number='$telnumber', 
                    Date='$date', 
                    Origin='$origin', 
                    Disease='$disease', 
                    Medicine='$medicine' 
                WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "Record updated successfully.<br>";
            echo "<a href='read.php'>Back to records</a>";
            exit;
        } else {
            echo "Error: " . $conn->error;
        }
    }

    $result = $conn->query("SELECT * FROM patients_records WHERE id=$id");
    $row = $result->fetch_assoc();
} else {
    echo "No ID provided.";
    exit;
}
?>

<h2>Edit Patient Record</h2>
<form method="POST">
    <label>Patient Names: <input type="text" name="patientnames" value="<?= $row['Patientnames'] ?>"></label><br><br>
    <label>Attendant: <input type="text" name="attendant" value="<?= $row['Attendant'] ?>"></label><br><br>
    <label>Telephone: <input type="text" name="telnumber" value="<?= $row['Telephone_number'] ?>"></label><br><br>
    <label>Date: <input type="date" name="date" value="<?= $row['Date'] ?>"></label><br><br>
    <label>Origin: <input type="text" name="origin" value="<?= $row['Origin'] ?>"></label><br><br>
    <label>Disease: <input type="text" name="disease" value="<?= $row['Disease'] ?>"></label><br><br>
    <label>Medicine: <input type="text" name="medicine" value="<?= $row['Medicine'] ?>"></label><br><br>
    <button type="submit">Update Record</button>
</form>
