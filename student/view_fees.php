<?php
session_start();
include('../config/db.php');

// Ensure student logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student fees
$stmt = $conn->prepare("SELECT id, amount, due_date, status FROM fees WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>View Fees</title>
  <style>
    body { font-family: Arial; background:#f4f7fa; padding:20px; }
    table { border-collapse: collapse; width: 100%; background: white; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #3498db; color: white; }
  </style>
</head>
<body>
  <h2>💰 Your Assigned Fees</h2>
  <table>
    <tr>
      <th>Fee ID</th>
      <th>Amount</th>
      <th>Due Date</th>
      <th>Status</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td>₦<?php echo $row['amount']; ?></td>
      <td><?php echo $row['due_date']; ?></td>
      <td><?php echo ucfirst($row['status']); ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
