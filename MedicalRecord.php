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

$search_email = isset($_GET['search_email']) ? $mysqli->real_escape_string($_GET['search_email']) : '';
$query = "
    SELECT c.id AS client_id, c.name, c.email, 
           a.id AS appointment_id, a.appointment_time, 
           a.doctor_id, d.name AS doctor_name
    FROM clients c
    JOIN appointments a ON c.id = a.client_id
    JOIN doctors d ON a.doctor_id = d.id
";
if (!empty($search_email)) {
    $query .= " WHERE c.email LIKE '%$search_email%'";
}
$query .= " ORDER BY a.appointment_time DESC";
$clients = $mysqli->query($query);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Medical Records</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h2>All Client Medical Records</h2>
<form method="GET">
    <input type="text" name="search_email" placeholder="Search by email..." value="<?= htmlspecialchars($search_email) ?>">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="10">
    <tr>
        <th>Client Name</th>
        <th>Email</th>
        <th>Appointment Time</th>
        <th>View Medical History</th>
        <th>Add Medical History</th>
    </tr>
    <?php while ($row = $clients->fetch_assoc()): 
        $appointment_id = $row['appointment_id'];
        $client_id = $row['client_id'];
        $doctor_id = $row['doctor_id'];
        $check = $mysqli->query("SELECT id FROM medical_records WHERE appointment_id = $appointment_id");
        $recordExists = $check && $check->num_rows > 0;
    ?>
    <tr>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['appointment_time']) ?></td>
        <td><a href="view_medical_record.php?appointment_id=<?= $appointment_id ?>">View Details</a></td>
        <td>
            <a href="add_medical_record.php?appointment_id=<?= $appointment_id ?>&client_id=<?= $client_id ?>&doctor_id=<?= $doctor_id ?>">
                <span class="status <?= $recordExists ? 'completed' : 'progress' ?>">
                    <?= $recordExists ? 'Completed' : 'Add Details' ?>
                </span>
            </a>
        </td>
    </tr>
    <?php endwhile; ?>
</table>
</body>
</html>
