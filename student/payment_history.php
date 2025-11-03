<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT id, fee_id, amount_paid, payment_date FROM payments WHERE student_id = ?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Payment History</title>
  <style>
    body { font-family: Arial; background:#f4f7fa; padding:20px; }
    table { border-collapse: collapse; width: 100%; background: white; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #2ecc71; color: white; }
  </style>
</head>
<body>
  <h2>📊 Payment History</h2>
  <table>
    <tr>
      <th>Payment ID</th>
      <th>Fee ID</th>
      <th>Amount Paid</th>
      <th>Payment Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['fee_id']; ?></td>
      <td>₦<?php echo $row['amount_paid']; ?></td>
      <td><?php echo $row['payment_date']; ?></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
