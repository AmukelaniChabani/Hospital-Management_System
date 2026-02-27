
<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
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
                        <span class="nav-text"><a href="index.html">Dashboard</a></span>
                    </li>

                    <li class="nav-item " >
                        <i class="fas fa-user-circle mr-3"></i>
                        <span class="nav-text"><a href="Accounts.php">Account</a></span>
                    </li>
                    
                    <li class="nav-item active-tab  " >
                        <i class="fas fa-calendar-check mr-3"></i>
                        <span class="nav-text"><a href="Appointments.php">Appointments</a></span>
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
               <h1 class="text">Appointments</h1>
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
     <a href="BookApp.php">  <div style="color: red;" class="card"><div class="icon blue"><i class="fa fa-user"></i></div><div><p>Press to Book</p><h3>Appointment</h3></div></div></a> 
     <a href="Employee_Reg.php">  <div class="card"><div class="icon green"><i class="fa fa-calendar"></i></div><div><p>Appointments</p><h3>86</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon purple"><i class="fa fa-user-md"></i></div><div><p>Medical Record</p><h3>42</h3></div></div></a> 
     <a href="profile.php">  <div class="card"><div class="icon yellow"><i class="fa fa-credit-card-alt"></i></div><div><p>Billing</p><h3>$12,540</h3></div></div></a> 
     
      </section>

      <!-- Recent Patients Table -->
    <section class="patients-section">
        <div class="patients-header">
          <h2><?=$_SESSION['name'];?>'s Recent Visits</h2>
          <a href="#">View All</a>
        </div>
        

        


        <table class="patients-table">
          <thead>
            <tr>
              <th>Appointment ID</th>
              <th>Name</th>
              <th>Date & Time</th>
              <th>Doctor</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>#P-1</td><td>Sarah Johnson</td><td>10:30 AM</td><td>Dr. Smith</td><td><span class="status completed">Completed</span></td></tr>
            <tr><td>#P-2</td><td>Michael Brown</td><td>11:15 AM</td><td>Dr. Lee</td><td><span class="status progress">In Progress</span></td></tr>
            <tr><td>#P-3</td><td>Emily Davis</td><td>1:45 PM</td><td>Dr. Wilson</td><td><span class="status waiting">Waiting</span></td></tr>
            <tr><td>#P-4</td><td>Robert Taylor</td><td>2:30 PM</td><td>Dr. Smith</td><td><span class="status waiting">Waiting</span></td></tr>
          </tbody>
          
        </table>
        
      </section>
    </div>


    
</body>
</html>