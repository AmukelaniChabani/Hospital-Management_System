
<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$mysqli = new mysqli("localhost", "root", "", "hospital_db");

// Get today's date
$today = date('Y-m-d');


// Filter appointments made today
$appointments = $mysqli->query("
    SELECT a.id, d.name AS doctor_name, a.appointment_time, c.name AS client_name, c.email, a.is_paid
    FROM appointments a
    JOIN doctors d ON a.doctor_id = d.id
    JOIN clients c ON a.client_id = c.id
    WHERE DATE(a.appointment_time) = '$today'
    ORDER BY a.appointment_time
");

// Get total clients * 500
$result = $mysqli->query("SELECT COUNT(*) AS total FROM clients");
if ($result) {
    $row = $result->fetch_assoc();
    $billing_total = $row['total'] * 500;
    $year = $row['total'];
} else {
    $billing_total = 0;
    $year = 0;
}
// Count number of appointments booked today
$result = $mysqli->query("SELECT COUNT(*) AS total_today FROM appointments WHERE DATE(appointment_time) = '$today'");

if ($result) {
    $row = $result->fetch_assoc();
    $appointments_today = $row['total_today'];
} else {
    $appointments_today = 0;
}






?>








?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard</title>
    <link rel="icon" type="image/x-icon" href="image/logo.svg">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body >
<div >
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="p-4">
                <i class="fas fa-hospital text-2xl mr-3"></i>
                <span class="logo-text ">AmuCare</span>

                
            </div>

             <!-- Navigation done -->
             <nav class="flex-1 ">
               
                <ul class="py-4">
                    
                    <li class="nav-item active-tab" >
                        <i class="fas fa-tachometer-alt mr-3"></i> <!-- icon -->
                        <span class="nav-text"><a href="HumanResources_page.php">Dashboard</a></span>
                    </li>

                    <li class="nav-item " >
                        <i class="fas fa-user-circle mr-3"></i>
                        <span class="nav-text"><a href="Accounts.php">Account</a></span>
                    </li>
                    
                    <li class="nav-item " >
                        <i class="fas fa-calendar-check mr-3"></i>
                        <span class="nav-text"><a href="BookApp.php">Appointments</a></span>
                    </li>
                    
                    <li class="nav-item " >
                        <i class="fas fa-file-invoice-dollar mr-3"></i>
                        <span class="nav-text"><a href="Billing.php">Billing</a></span>
                    </li>
                    <li class="nav-item" >
                        <i class="fas fa-chart-bar mr-3"></i>
                        <span class="nav-text"><a href="MedicalRecord.php">Medical Record</a></span>
                    </li>
                </ul>
            </nav>

            <div class="sidebar-footer">
                <i class="fas fa-user-circle mr-3"></i>
                <div>
                  <p><?=$_SESSION['name'];?></p>
                  
                </div>
             <a href="logout.php"><button id="logoutButton"><i class="fa fa-sign-out" aria-hidden="true"></i></button></a>
              </div>
            </div>
             <!-- Main Content not done -->
         <div class="flex-1 ">
            <!-- Header -->
            <header class="bg-white ">
               <h1 class="text">Dashboard</h1>
               <div class="header-actions">
                <div class="notification">
                  <i style="color: black;" class="fas fa-bell"></i>
                  <span class="badge">3</span>
                </div>
                

                </div>
            </header>

             <!-- Grid Cards -->
    <section class="card-grid">
     <a href="profile.php">  <div class="card"><div class="icon blue"><i class="fa fa-user"></i></div><div><p>Patients this year</p><h3><?= $year ?></h3></div></div></a> 
     <a href="Employee_Reg.php">  <div class="card"><div class="icon green"><i class="fa fa-calendar"></i></div><div><p>Appointments Today</p><h3><?= $appointments_today ?></h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon purple"><i class="fa fa-user-md"></i></div><div><p>Medical Records</p><h3><?= $year ?></h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon yellow"><i class="fa fa-credit-card-alt"></i></div><div><p>Billing this year</p><h3> <h3>ZAR<?= $billing_total ?></h3>
     </h3></div></div></a> 
      </section>

      <!-- Recent Patients Table -->
    <section class="patients-section">
        <div class="patients-header">
          <h2>Booked Patients</h2>
          
        </div>
        <table class="patients-table">
          <thead>
            <tr>
              <th>Doctor</th>
              <th>Time</th>
              <th>Patient </th>
              <th>Email</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
            <?php while ($row = $appointments->fetch_assoc()): ?>
            <tr class="<?= $row['is_paid'] ? 'paid' : 'not-paid' ?>">
                <td><?= $row['doctor_name'] ?></td>
                <td><?= $row['appointment_time'] ?></td>
                <td><?= $row['client_name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><span class="status completed"><?= $row['is_paid'] ? 'Paid' : 'Unpaid' ?></span></td>
                <td>
                    <?php if ($row['is_paid']): ?>
                        <a href="delete_appointment.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this appointment?')"><span class="status progress">Delete</span></a>
                    <?php else: ?>
                        ---
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
         
        </table>
      </section>
    </div>


    
</body>
</html>