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
  <title>Download Receipts</title>
  <style>
    body { font-family: Arial; background:#f4f7fa; padding:20px; }
    table { border-collapse: collapse; width: 100%; background: white; }
    th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
    th { background: #e67e22; color: white; }
    a.btn { padding:6px 12px; background:#e67e22; color:white; border-radius:4px; text-decoration:none; }
    a.btn:hover { background:#d35400; }
  </style>
</head>
<body>
  <h2>🧾 Download Receipts</h2>
  <table>
    <tr>
      <th>Payment ID</th>
      <th>Fee ID</th>
      <th>Amount Paid</th>
      <th>Payment Date</th>
      <th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['fee_id']; ?></td>
      <td>₦<?php echo $row['amount_paid']; ?></td>
      <td><?php echo $row['payment_date']; ?></td>
      <td><a href="generate_receipt.php?payment_id=<?php echo $row['id']; ?>" class="btn">Download PDF</a></td>
    </tr>
    <?php endwhile; ?>
  </table>
</body>
</html>
