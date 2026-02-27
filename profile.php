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

$doctor_id = $_GET['doctor_id'];
$time = $_GET['time'];

$doctor = $mysqli->query("SELECT * FROM doctors WHERE id = $doctor_id")->fetch_assoc();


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
        
        <h2>Employee Profile</h2>
        <h2>Confirm Appointment</h2>
    <p><strong>Doctor:</strong> <?= $doctor['name'] ?></p>
    <p><strong>Time:</strong> <?= $time ?></p>
    <p><strong>Cost:</strong> R500</p>

    <form method="post" action="process.php">
        <input type="hidden" name="doctor_id" value="<?= $doctor_id ?>">
        <input type="hidden" name="time" value="<?= $time ?>">
        <input type="text" name="name" placeholder="Your Name" value="<?=$_SESSION['name'];?>" required><br><br>
        <input type="email" name="email" placeholder="Your Email" value="<?=$_SESSION['email'];?>" required><br><br>
        <button type="submit">Book and Pay</button>
    </form>
       <p>Go back to Home Page? <a href="HumanResources_page.php">Back</a></p>
       <p> <a href="logout.php">Logout</a></p>
    </div>
    </div>
</body>
</html>
