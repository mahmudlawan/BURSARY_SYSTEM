<?php
session_start();
include('../config/db.php');

// Fetch only APPROVED grants
$sql = "SELECT grant_name, researcher_name, department, amount, awarded_date FROM grants WHERE status='Approved' ORDER BY awarded_date DESC";
$result = $conn->query($sql);

// Calculate total approved funds
$total_sql = "SELECT SUM(amount) AS total_funds FROM grants WHERE status='Approved'";
$total_result = $conn->query($total_sql);
$total_row = $total_result->fetch_assoc();
$total_funds = $total_row['total_funds'] ?? 0;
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
  <title>Student - Grants & Research Funds</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
   
<div class="container mt-5">
  <h2 class="text-center mb-4">Grants & Research Funds</h2>

  <div class="card p-3 mb-4">
    <h5>Total Approved Grants: <span class="text-success">₦<?php echo number_format($total_funds, 2); ?></span></h5>
  </div>

  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Grant Name</th>
        <th>Researcher</th>
        <th>Department</th>
        <th>Amount (₦)</th>
        <th>Awarded Date</th>
      </tr>
    </thead>
    <tbody>
      <?php if ($result->num_rows > 0) { ?>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['grant_name']); ?></td>
            <td><?php echo htmlspecialchars($row['researcher_name']); ?></td>
            <td><?php echo htmlspecialchars($row['department']); ?></td>
            <td>₦<?php echo number_format($row['amount'], 2); ?></td>
            <td><?php echo $row['awarded_date'] ? date("d M Y", strtotime($row['awarded_date'])) : '---'; ?></td>
          </tr>
        <?php } ?>
      <?php } else { ?>
        <tr><td colspan="5" class="text-center">No approved grants available.</td></tr>
      <?php } ?>
    </tbody>
  </table>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

</body>
</html>
