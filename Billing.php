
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
// Get all clients with paid appointments
$search_email = isset($_GET['search_email']) ? $mysqli->real_escape_string($_GET['search_email']) : '';

$query = "
    SELECT c.id, c.name, c.email, COUNT(a.id) AS total_appointments,
           SUM(CASE WHEN a.is_paid = 1 THEN 500 ELSE 0 END) AS total_paid
    FROM clients c
    LEFT JOIN appointments a ON c.id = a.client_id
";

if (!empty($search_email)) {
    $query .= " WHERE c.email LIKE '%$search_email%'";
}

$query .= " GROUP BY c.id HAVING total_paid > 0";

$clients = $mysqli->query($query);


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
        
            
               

                </div>
            </header>

     

      <!-- Recent Patients Table -->
      
    


          <div class="Account container">
          <div class="account-list">
          <div class="account-item"> 
          <h2 style="color: black;">All Client Payments</h2>
          <form method="GET" style="margin-bottom: 20px;">
    <input type="text" name="search_email" placeholder="Search by email..." value="<?= isset($_GET['search_email']) ? htmlspecialchars($_GET['search_email']) : '' ?>">
    <button type="submit">Search</button>
</form>
</div>
        </div>
        
    <table class="patients-table">
        <tr>
            <th>Client Name</th>
            <th>Email</th>
            <th>Total Appointments Paid</th>
            <th>Total Amount Paid</th>
            <th>View Payment History</th>
        </tr>
        <?php while ($row = $clients->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['name']) ?></td>
                <td><?= htmlspecialchars($row['email']) ?></td>
                <td><?= $row['total_appointments'] ?></td>
                <td>R<?= $row['total_paid'] ?></td>
                <td ><a style="color: red;" href="payment_history.php?client_id=<?= $row['id'] ?>">View Details</a></td>
            </tr>
        <?php endwhile; ?>
    </table>
      </section>
    </div>


    
</body>
</html>