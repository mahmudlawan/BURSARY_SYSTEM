<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

include("../config/db.php");

// Fetch total students
$studentsResult = $conn->query("SELECT COUNT(*) AS total_students FROM students");
$studentsRow = $studentsResult->fetch_assoc();
$totalStudents = $studentsRow['total_students'] ?? 0;

// Fetch total fees
$feesResult = $conn->query("SELECT SUM(amount) AS total_fees FROM fees");
$feesRow = $feesResult->fetch_assoc();
$totalFees = $feesRow['total_fees'] ?? 0;

$username = $_SESSION['admin'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <style>
    body {
      margin: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: #f4f6f9;
      display: flex;
    }
    /* Sidebar */
    .sidebar {
      width: 240px;
      background: #2c3e50;
      color: #fff;
      height: 100vh;
      position: fixed;
      top: 0;
      left: 0;
      padding-top: 20px;
    }
    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 22px;
    }
    .sidebar a {
      display: block;
      color: #fff;
      padding: 14px 20px;
      text-decoration: none;
      transition: 0.3s;
      font-size: 16px;
    }
    .sidebar a:hover {
      background: #34495e;
    }
    .sidebar a.logout {
      background: #e74c3c;
      margin-top: 40px;
    }
    .sidebar a.logout:hover {
      background: #c0392b;
    }
    /* Main content */
    .main {
      margin-left: 240px;
      padding: 20px;
      flex: 1;
    }
    .welcome {
      background: #3498db;
      color: #fff;
      padding: 20px;
      border-radius: 8px;
      margin-bottom: 20px;
    }
    .cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 20px;
    }
    .card {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
      text-align: center;
      transition: 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0px 6px 14px rgba(0,0,0,0.15);
    }
    .card h2 {
      margin: 10px 0;
      font-size: 22px;
      color: #2c3e50;
    }
    .card p {
      font-size: 20px;
      color: #27ae60;
      font-weight: bold;
    }
    .back-btn {
            display: inline-block;
            padding: 10px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .back-btn:hover { background: #218838; }
  </style>
</head>
<body>
  <!-- Sidebar -->
  <div class="sidebar">
    <h2>Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="payroll.php">💼 Payroll & Staff Remuneration</a>
    <a href="fees.php">💳 Student Fees & Billing</a>
    <a href="grants.php">📚 Grants & Research Funds</a>
    <a href="financial_aid.php">🎓 Financial Aid & Loans</a>
    <a href="treasury.php">🏦 Treasury & Cash Management</a>
    <a href="financial_report.php">📊 Reporting & Audit Compliance</a>
    <a href="tax.php">⚖️ Tax & Regulatory Compliance</a>
    <a href="manage_students.php">👨‍🎓 Manage Students</a>
  </div>
 
  <!-- Main Content -->
  <div class="main">
    <div class="welcome">
      <h2>Welcome, <?php echo htmlspecialchars($username); ?> 👋</h2>
      <p>Here’s an overview of the system performance.</p>
    </div>

    <div class="cards">
      <div class="card">
        <h2>Total Students</h2>
        <p><?php echo $totalStudents; ?></p>
      </div>
      <div class="card">
        <h2>Total Fees Collected</h2>
        <p>₦<?php echo number_format($totalFees, 2); ?></p>
      </div>
    </div>
<div class="top-bar">
        <a href="logout.php" class="back-btn">←Logout</a>
    </div>
  </div>
   
</body>
</html>
