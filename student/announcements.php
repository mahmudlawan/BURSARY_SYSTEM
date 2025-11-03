<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT title, message, date_posted FROM announcements ORDER BY date_posted DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <title>Announcements</title>
  <style>
    body { font-family: Arial; background:#f4f7fa; padding:20px; }
    .announcement { background:white; padding:15px; margin:15px 0; border-radius:6px; border-left:5px solid #3498db; }
    h3 { margin:0; }
    small { color:gray; }
  </style>
</head>
<body>
  <h2>📢 Announcements</h2>
  <?php while($row = $result->fetch_assoc()): ?>
  <div class="announcement">
    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
    <p><?php echo htmlspecialchars($row['message']); ?></p>
    <small>Posted on: <?php echo $row['date_posted']; ?></small>
  </div>
  <?php endwhile; ?>
</body>
</html>
