<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Makanga Hospital Patient Form</title>
</head>
<body>
    <h1>Patient Record Form - Makanga Hospital</h1>
    <form action="work.php" method="POST">
        <label for="patientnames">Patient names:</label><br>
        <input type="text" name="patientnames" required><br><br>

        <label for="attendant">Attendant:</label><br>
        <input type="text" name="attendant" required><br><br>

        <label for="telnumber">Telephone number:</label><br>
        <input type="number" name="telnumber" required><br><br>

        <label for="date">Date:</label><br>
        <input type="date" name="date" required><br><br>

        <label for="origin">Origin:</label><br>
        <input type="text" name="origin" required><br><br>

        <label for="disease">Disease:</label><br>
        <input type="text" name="disease" required><br><br>

        <label for="medicine">Medicine:</label><br>
        <input type="text" name="medicine" required><br><br>

        <button type="submit">SUBMIT</button>
    </form>
</body>
</html>
