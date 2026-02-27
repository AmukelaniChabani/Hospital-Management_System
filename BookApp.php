
<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

$host = 'localhost';
$user = 'root';
$password = ''; 
$database = 'hospital_db'; 

$mysqli = new mysqli($host, $user, $password, $database);

if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}


$start = new DateTime('09:00');
$end = new DateTime('15:00');

$interval = new DateInterval('PT1H');

$doctors = $mysqli->query("SELECT * FROM doctors");

$slots = [];
for ($time = clone $start; $time < $end; $time->add($interval)) {
    $slots[] = $time->format('H:i');
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointments</title>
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
                    
                    <li class="nav-item active-tab  " >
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
               <h1 class="text">Book Appointments</h1>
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
     <a href="profile.php">  <div class="card"><div class="icon blue"><i class="fa fa-user"></i></div><div><p>Press to Book</p><h3>Appointment</h3></div></div></a> 
     <a href="Employee_Reg.php">  <div class="card"><div class="icon green"><i class="fa fa-calendar"></i></div><div><p>Appointments</p><h3>86</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon purple"><i class="fa fa-user-md"></i></div><div><p>Medical Record</p><h3>42</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon yellow"><i class="fa fa-credit-card-alt"></i></div><div><p>Billing</p><h3>$12,540</h3></div></div></a> 
     
      </section>

      <section class="patients-section">
     
    
    <h2 >Available Appointment Slots</h2>
    <p style="color: white;">Hi <?=$_SESSION['name'];?> you can Book an appointment with a doctor of your choice</p>
 <table  class="patients-table">
 <tr>
     <th>Doctor</th>
     <?php foreach ($slots as $slot): ?>
         <th><?= $slot ?></th>
     <?php endforeach; ?>
 </tr>
 <?php while ($doctor = $doctors->fetch_assoc()): ?> 
     <tr>
         <td ><?= $doctor['name'] ?></td>
         <?php
         foreach ($slots as $slot) {
             $dt = date("Y-m-d") . " $slot:00";
             $stmt = $mysqli->prepare("SELECT * FROM appointments WHERE doctor_id = ? AND appointment_time = ?");
             $stmt->bind_param("is", $doctor['id'], $dt);
             $stmt->execute();
             $result = $stmt->get_result();
             $isTaken = $result->num_rows > 0;
             $stmt->close();

             if ($isTaken) {
                 echo "<td style='color: red;' class='taken'>Booked</td>";
             } else {
                 echo "<td  class='available'><a style='color: green;' href='profile.php?doctor_id={$doctor['id']}&time=$dt'>Book</a></td>";
             }
         }
         ?>
     </tr>
 <?php endwhile; ?>
</table></div>
    
    
     
      </section>

      <!-- Recent Patients Table -->
    <section class="patients-section">
        <div class="patients-header">
          
          
       
       

        

        


        
        
      </section>
    </div>


    
</body>
</html>