<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit;
}

// Include database connection
require_once 'config.php'; // Make sure this file contains your $conn = new mysqli(...);

$message = "";

// Handle update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = $_SESSION['id']; // Get user ID from session
    $name = trim($_POST['name']);
    $surname = trim($_POST['surname']);
    $email = trim($_POST['email']);
    $number = trim($_POST['number']);
    $address = trim($_POST['address']);
    $role = $_SESSION['role']; // Assuming role is fixed from session

    if (!empty($name) && !empty($surname) && !empty($email) && !empty($number) && !empty($address)) {
        $stmt = $conn->prepare("UPDATE users SET name=?, surname=?, email=?, number=?, address=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $surname, $email, $number, $address, $id);

        if ($stmt->execute()) {
            // Update session data
            $_SESSION['name'] = $name;
            $_SESSION['surname'] = $surname;
            $_SESSION['email'] = $email;
            $_SESSION['number'] = $number;
            $_SESSION['address'] = $address;

            $message = "<p style='color: green;'>Updated successfully!</p>";
        } else {
            $message = "<p style='color: red;'>Error updating: " . $stmt->error . "</p>";
        }
        $stmt->close();
    } else {
        $message = "<p style='color: red;'>All fields are required.</p>";
    }
}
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

                    <li class="nav-item active-tab " >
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
               <h1 class="text">Edit Account</h1>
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

      <div class="Account container">
        
        <div class="account-list" >
            <div class="account-item">
           <center> <a href="dropimg.html"> <img src="image/IMG-20241106-WA0037.jpg" alt="User Avatar" class="user-avatar"></a></center><br>
           <center><span style="color: red;">Change profile <br>Press image</span><br></center>
           <br>  
           <?php if (!empty($message)) echo $message; ?>  
           <form action="" method="post">
           <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($_SESSION['name']); ?>" required>
           <input type="text" name="surname" placeholder="Surname" value="<?= htmlspecialchars($_SESSION['surname']); ?>" required>
           <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($_SESSION['email']); ?>" required>
           <input type="tel" name="number" placeholder="Phone Number" value="<?= htmlspecialchars($_SESSION['number']); ?>" required>
           <input type="text" name="address" placeholder="Address" value="<?= htmlspecialchars($_SESSION['address']); ?>" required>
           <button type="submit" name="update">Update</button>
           </form>

            
                
               
              
           
        </div>


      </div>

      


    
</body>
</html>