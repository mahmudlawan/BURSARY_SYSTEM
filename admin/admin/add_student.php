<?php
session_start();
include('../config/db.php');

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_name = trim($_POST['student_name']);
    $stmt = $conn->prepare("INSERT INTO students (name) VALUES (?)");
    $stmt->bind_param("s", $student_name);
    if ($stmt->execute()) {
        $msg = "Student added successfully!";
    } else {
        $msg = "Error adding student.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Student</title>
</head>
<body>
  <h2>Add Student</h2>
  <?php if (!empty($msg)) echo "<p>$msg</p>"; ?>
  <form method="POST" action="">
    <input type="text" name="student_name" placeholder="Student Name" required><br><br>
    <button type="submit">Add</button>
  </form>
  <a href="dashboard.php">Back</a>
</body>
</html>
