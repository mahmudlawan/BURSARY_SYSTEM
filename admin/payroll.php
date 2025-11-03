<?php
session_start();
include('../config/db.php');

// Ensure only admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch payroll data
$result = $conn->query("SELECT * FROM payroll ORDER BY payment_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payroll & Staff Remuneration</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Payroll & Staff Remuneration</h2>

  <a href="add_payroll.php" class="btn btn-primary mb-3">➕ Add Payroll Record</a>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Staff Name</th>
        <th>Position</th>
        <th>Salary (₦)</th>
        <th>Month</th>
        <th>Status</th>
        <th>Payment Date</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
      <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['staff_name']; ?></td>
        <td><?php echo $row['position']; ?></td>
        <td>₦<?php echo number_format($row['salary'], 2); ?></td>
        <td><?php echo $row['month']; ?></td>
        <td>
          <?php if ($row['status'] == 'Paid') { ?>
            <span class="badge bg-success">Paid</span>
          <?php } else { ?>
            <span class="badge bg-danger">Unpaid</span>
          <?php } ?>
        </td>
        <td><?php echo $row['payment_date']; ?></td>
        <td>
          <a href="edit_payroll.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
          <a href="delete_payroll.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">Delete</a>
        </td>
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
