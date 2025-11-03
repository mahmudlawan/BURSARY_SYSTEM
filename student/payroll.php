<?php
session_start();
include('../config/db.php');

// Ensure only student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch payroll records (all or filtered by student if needed)
$sql = "SELECT staff_name, position, salary, month, status, payment_date FROM payroll ORDER BY payment_date DESC";
$result = $conn->query($sql);

// Calculate total salaries paid
$total_sql = "SELECT SUM(salary) AS total_paid FROM payroll WHERE status='Paid'";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_paid = $total_row['total_paid'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <style>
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
  <meta charset="UTF-8">
  <title>Student Payroll Report</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Payroll & Staff Remuneration</h2>

  <div class="card p-3 mb-4">
    <h5>Total Salaries Paid: <span class="text-success">₦<?php echo number_format($total_paid, 2); ?></span></h5>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Staff Name</th>
        <th>Position</th>
        <th>Salary (₦)</th>
        <th>Month</th>
        <th>Status</th>
        <th>Payment Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['staff_name']); ?></td>
            <td><?php echo htmlspecialchars($row['position']); ?></td>
            <td>₦<?php echo number_format($row['salary'], 2); ?></td>
            <td><?php echo htmlspecialchars($row['month']); ?></td>
            <td>
              <?php if ($row['status'] == 'Paid') { ?>
                <span class="badge bg-success">Paid</span>
              <?php } else { ?>
                <span class="badge bg-warning text-dark">Unpaid</span>
              <?php } ?>
            </td>
            <td><?php echo date("d M Y", strtotime($row['payment_date'])); ?></td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr>
          <td colspan="6" class="text-center">No payroll records available.</td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
