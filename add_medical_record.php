<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}


session_start();
$mysqli = new mysqli("localhost", "root", "", "hospital_db");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$appointment_id = $_GET['appointment_id'] ?? '';
$client_id = $_GET['client_id'] ?? '';
$doctor_id = $_GET['doctor_id'] ?? '';
$message = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report = $mysqli->real_escape_string($_POST['report']);
    $insert = $mysqli->query("
        INSERT INTO medical_records (appointment_id, client_id, doctor_id, report)
        VALUES ('$appointment_id', '$client_id', '$doctor_id', '$report')
    ");
    $message = $insert ? "Medical record added successfully." : "Error: " . $mysqli->error;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medical Record</title>
</head>
<body>
    <h2>Add Medical Record</h2>
    <p><?= $message ?></p>
    <form method="POST">
        <textarea name="report" rows="10" cols="80" placeholder="Enter medical findings here..." required></textarea><br><br>
        <button type="submit">Submit Medical Record</button>
    </form>
</body>
</html>
