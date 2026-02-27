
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
$client_id = $_GET['client_id'];

$client = $mysqli->query("SELECT * FROM clients WHERE id = $client_id")->fetch_assoc();

$appointments = $mysqli->query("
    SELECT a.appointment_time, d.name AS doctor_name
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    WHERE a.client_id = $client_id AND a.is_paid = 1
    ORDER BY a.appointment_time DESC


");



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
                    
                    <li class="nav-item " >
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
                    
                    <li class="nav-item active-tab " >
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
               <h1 class="text">Billing</h1>
               <div class="header-actions">
                <div class="notification">
                  <i style="color: black;" class="fas fa-bell"></i>
                  <span class="badge">3</span>
                </div>
                <div class="search-box">
                  <input type="text" placeholder="Search..." />
                  <i style="color: black;" class="fas fa-search"></i>
                </div>

                </div>
            </header>

             <!-- Grid Cards -->
    <section class="card-grid">
     <a href="profile.php">  <div class="card"><div class="icon blue"><i class="fa fa-user"></i></div><div><p>Patients Today</p><h3>124</h3></div></div></a> 
     <a href="Employee_Reg.php">  <div class="card"><div class="icon green"><i class="fa fa-calendar"></i></div><div><p>Appointments</p><h3>86</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon purple"><i class="fa fa-user-md"></i></div><div><p>Medical Record</p><h3>42</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon yellow"><i class="fa fa-credit-card-alt"></i></div><div><p>Billing</p><h3>$12,540</h3></div></div></a> 
      </section>

      <!-- Recent Patients Table -->
    <section class="patients-section">
        <div class="patients-header">
          <h2>Payment History: <?= htmlspecialchars($client['name']) ?></h2>
          p><strong>Email:</strong> <?= htmlspecialchars($client['email']) ?></p>
          
        </div>
        <table>
        <tr>
            <th>Appointment Date & Time</th>
            <th>Doctor</th>
            <th>Amount Paid</th>
        </tr>
        <?php
        $total = 0;
        while ($row = $appointments->fetch_assoc()):
            $total += 500;
        ?>
            <tr>
                <td><?= $row['appointment_time'] ?></td>
                <td><?= $row['doctor_name'] ?></td>
                <td>R500</td>
            </tr>
        <?php endwhile; ?>
        <tr>
            <td colspan="2"><strong>Total Paid:</strong></td>
            <td><strong>R<?= $total ?></strong></td>
        </tr>
    </table>

    
      </section>
    </div>


    
</body>
</html>