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
$result = $mysqli->query("
    SELECT mr.report, c.name AS client_name, d.name AS doctor_name, a.appointment_time
    FROM medical_records mr
    JOIN appointments a ON mr.appointment_id = a.id
    JOIN clients c ON mr.client_id = c.id
    JOIN doctors d ON mr.doctor_id = d.id
    WHERE mr.appointment_id = '$appointment_id'
");
$record = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>View Medical Record</title>
</head>
<body>
    <h2>Medical Record</h2>
    <?php if ($record): ?>
        <p><strong>Client:</strong> <?= htmlspecialchars($record['client_name']) ?></p>
        <p><strong>Doctor:</strong> <?= htmlspecialchars($record['doctor_name']) ?></p>
        <p><strong>Appointment Time:</strong> <?= htmlspecialchars($record['appointment_time']) ?></p>
        <p><strong>Report:</strong><br><?= nl2br(htmlspecialchars($record['report'])) ?></p>
    <?php else: ?>
        <p>No medical record found for this appointment.</p>
    <?php endif; ?>
</body>
</html>
