<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = intval($_POST['student_id']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $student_id);
    if ($stmt->execute()) {
        $msg = "Student deleted successfully!";
    } else {
        $msg = "Error deleting student.";
    }
}

$result = $conn->query("SELECT * FROM students");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Delete Student</title>
</head>
<body>
  <h2>Delete Student</h2>
  <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>
  <form method="POST" action="">
    <select name="student_id" required>
      <option value="">Select Student</option>
      <?php while($row = $result->fetch_assoc()): ?>
        <option value="<?= $row['id']; ?>"><?= $row['name']; ?></option>
      <?php endwhile; ?>
    </select>
    <button type="submit">Delete</button>
  </form>
  <a href="dashboard.php">Back</a>
</body>
</html>
