<?php
session_start();
include('../config/db.php');

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get fee summary for the logged-in student
$query = "SELECT 
            SUM(amount) AS total_amount,
            SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) AS total_paid,
            SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END) AS total_unpaid
          FROM fees 
          WHERE student_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
$summary = $result->fetch_assoc();

// Get individual fee records
$fees = $conn->prepare("SELECT amount, status, due_date FROM fees WHERE student_id = ?");
$fees->bind_param("i", $student_id);
$fees->execute();
$fee_result = $fees->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Financial Report</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">My Financial Report & Audit</h2>

  <!-- Summary -->
  <div class="row mb-4">
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h5>Total Fees</h5>
          <p class="fw-bold text-primary">₦<?php echo number_format($summary['total_amount'] ?? 0, 2); ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h5>Total Paid</h5>
          <p class="fw-bold text-success">₦<?php echo number_format($summary['total_paid'] ?? 0, 2); ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body text-center">
          <h5>Outstanding Balance</h5>
          <p class="fw-bold text-danger">₦<?php echo number_format($summary['total_unpaid'] ?? 0, 2); ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Detailed Fee Records -->
  <div class="card shadow-sm">
    <div class="card-body">
      <h5 class="mb-3">Fee Details</h5>
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Amount</th>
            <th>Status</th>
            <th>Due Date</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $fee_result->fetch_assoc()) { ?>
            <tr>
              <td>₦<?php echo number_format($row['amount'], 2); ?></td>
              <td>
                <?php if ($row['status'] == 'paid') { ?>
                  <span class="badge bg-success">Paid</span>
                <?php } else { ?>
                  <span class="badge bg-danger">Unpaid</span>
                <?php } ?>
              </td>
              <td><?php echo $row['due_date']; ?></td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
