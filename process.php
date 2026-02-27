<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "hospital_db");

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

$name = $_POST['name'];
$email = $_POST['email'];
$doctor_id = $_POST['doctor_id'];
$time = $_POST['time'];

// Insert client
$stmt = $mysqli->prepare("INSERT INTO clients (name, email) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $email);
$stmt->execute();
$client_id = $stmt->insert_id;
$stmt->close();

// Book appointment
$stmt = $mysqli->prepare("INSERT INTO appointments (doctor_id, appointment_time, client_id, is_paid) VALUES (?, ?, ?, 1)");
$stmt->bind_param("isi", $doctor_id, $time, $client_id);
$stmt->execute();
$stmt->close();



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Confirm Appointment</title>
    <link rel="icon" type="image/x-icon" href="image/logo.svg">
    <link rel="stylesheet" href="style.css">
    
</head>

<body>
    <div class="container" >
    <div class="form-box">
    <h2>Appointment Confirmed!</h2>

        
        
       
        <p>Thank you,<?= $name ?>.</p>
        <p>Your appointment is scheduled at  <?= $time ?>.</p>
        <p><a href='doctor_dashboard.php'>Go to Doctor Dashboard</a></p>

   

    
       <p>Go back to Home Page? <a href="HumanResources_page.php">Back</a></p>
       <p> <a href="logout.php">Logout</a></p>
    </div>
    </div>
</body>
</html>
