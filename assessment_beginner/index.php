<?php
include "db.php";

// Fetch data
$clients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM clients"))['c'];
$services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM services"))['c'];
$bookings = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM bookings"))['c'];

$revRow = mysqli_fetch_assoc(mysqli_query($conn, "SELECT IFNULL(SUM(amount_paid),0) AS s FROM payments"));
$revenue = $revRow['s'];
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Admin Dashboard</title>
  
  <style>
    /* 1. RESET & BASICS */
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f3f4f6;
      color: #333;
    }

    /* 2. NAVIGATION BAR STYLING */
    /* This targets the nav links we included */
    .nav-wrapper {
      background-color: #2c3e50; /* Dark Blue */
      padding: 15px 20px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
      display: flex;
      align-items: center;
      gap: 20px;
    }
    
    .nav-wrapper a {
      color: #ecf0f1;
      text-decoration: none;
      font-weight: 500;
      font-size: 16px;
      padding: 8px 12px;
      border-radius: 4px;
      transition: background 0.3s;
    }

    .nav-wrapper a:hover {
      background-color: #34495e; /* Slightly lighter blue */
    }

    /* 3. MAIN LAYOUT */
    .container {
      max-width: 1000px;
      margin: 40px auto;
      padding: 0 20px;
    }

    h2 {
      color: #2c3e50;
      border-bottom: 2px solid #e2e8f0;
      padding-bottom: 15px;
      margin-bottom: 30px;
    }

    /* 4. STAT CARDS (Replaces the bullet list) */
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      margin-bottom: 40px;
    }

    .card {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.05);
      border-top: 5px solid #3498db; /* Default Blue Accent */
      transition: transform 0.2s;
    }

    .card:hover {
      transform: translateY(-5px); /* Lift effect on hover */
    }

    /* Different colors for different stats */
    .card.clients { border-top-color: #3498db; } /* Blue */
    .card.services { border-top-color: #e67e22; } /* Orange */
    .card.bookings { border-top-color: #9b59b6; } /* Purple */
    .card.revenue { border-top-color: #27ae60; }  /* Green */

    .card h3 {
      margin: 0;
      font-size: 14px;
      color: #7f8c8d;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .card .number {
      display: block;
      font-size: 36px;
      font-weight: bold;
      margin-top: 10px;
      color: #2c3e50;
    }

    /* 5. QUICK ACTION BUTTONS */
    .quick-actions {
      background: white;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }

    .action-btn {
      display: inline-block;
      text-decoration: none;
      background-color: #3498db;
      color: white;
      padding: 12px 20px;
      border-radius: 6px;
      font-weight: bold;
      margin-right: 15px;
      transition: background 0.2s;
    }

    .action-btn:hover { background-color: #2980b9; }
    
    .action-btn.secondary {
      background-color: #95a5a6;
    }
    .action-btn.secondary:hover { background-color: #7f8c8d; }

  </style>
</head>
<body>

  <div class="nav-wrapper">
    <a href="/assessment_beginner/index.php">Dashboard</a>
    <a href="/assessment_beginner/pages/clients_list.php">Clients</a>
    <a href="/assessment_beginner/pages/services_list.php">Services</a>
    <a href="/assessment_beginner/pages/bookings_list.php">Bookings</a>
    <a href="/assessment_beginner/pages/tools_list_assign.php">Tools</a>
    <a href="/assessment_beginner/pages/payments_list.php">Payments</a>
  </div>

  <div class="container">
    <h2>Dashboard Overview</h2>
    
    <div class="stats-grid">
      
      <div class="card clients">
        <h3>Total Clients</h3>
        <span class="number"><?php echo $clients; ?></span>
      </div>

      <div class="card services">
        <h3>Total Services</h3>
        <span class="number"><?php echo $services; ?></span>
      </div>

      <div class="card bookings">
        <h3>Total Bookings</h3>
        <span class="number"><?php echo $bookings; ?></span>
      </div>

      <div class="card revenue">
        <h3>Total Revenue</h3>
        <span class="number">₱<?php echo number_format($revenue, 2); ?></span>
      </div>

    </div>

    <div class="quick-actions">
      <p style="margin-top:0; color:#7f8c8d;">Quick Actions:</p>
      <a href="/assessment_beginner/pages/clients_add.php" class="action-btn">
        + Add New Client
      </a>
      <a href="/assessment_beginner/pages/bookings_create.php" class="action-btn secondary">
        + Create Booking
      </a>
    </div>

  </div>

</body>
</html>