<?php
session_start();
include('../config/db.php');

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student info (only available columns)
$stmt = $conn->prepare("SELECT username, level, department FROM students WHERE id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$student = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: #f4f6f9;
        }
        header {
            background: #2c3e50;
            color: white;
            padding: 15px;
            text-align: center;
        }
        .container {
            display: flex;
            padding: 20px;
        }
        .sidebar {
            width: 25%;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            margin-right: 20px;
        }
        .sidebar h3 {
            margin-bottom: 10px;
            color: #2c3e50;
        }
        .sidebar p {
            margin: 5px 0;
        }
        .dashboard {
            flex: 1;
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }
        .card {
            background: #fff;
            padding: 20px;
            text-align: center;
            border-radius: 8px;
            box-shadow: 0 0 5px rgba(0,0,0,0.1);
            transition: 0.3s;
        }
        .card:hover {
            background: #2c3e50;
            color: white;
            cursor: pointer;
        }
        a {
            text-decoration: none;
            color: inherit;
            display: block;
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
<header>
<img src="FUTB-LOGO.jpg" width="100px" height="90px">    <h1>Student Dashboard</h1>
</header>

<div class="container">
    <!-- Student Info Sidebar -->
    <div class="sidebar">
        <h3>Student Information</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($student['username']); ?></p>
        <p><strong>Level:</strong> <?php echo htmlspecialchars($student['level']); ?></p>
        <p><strong>Department:</strong> <?php echo htmlspecialchars($student['department']); ?></p>
    </div>

    <!-- Dashboard Tasks -->
    <div class="dashboard">
        <a href="payroll.php"><div class="card">Payroll & Staff Remuneration</div></a>
        <a href="fees.php"><div class="card">Student Fees & Billing</div></a>
        <a href="grants.php"><div class="card">Grants & Research Funds</div></a>
        <a href="financial_aid.php"><div class="card">Financial Aid & Loans</div></a>
        <a href="treasury.php"><div class="card">Treasury & Cash Management</div></a>
        <a href="financial_report.php"><div class="card">Financial Reporting & Audit</div></a>
        <a href="tax.php"><div class="card">Tax & Regulatory Compliance</div></a>
    </div>
   
</div>
 <div class="top-bar">
        <a href="logout.php" class="back-btn">←Logout</a>
    </div>
</body>
</html>
