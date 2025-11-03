<?php
// index.php - landing page
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bursary System</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <center><img src="FUTB-LOGO.jpg" width="100px" height="100px"></center>
    <h1 class="heading">FUTB Bursary System</h1>
    <p>Choose a portal:</p>
    <div class="grid">
      <a class="button" href="student/login.php">Student Login</a>
      <a class="button" href="student/register.php">Student Register</a>
      <a class="button secondary" href="admin/login.php">Admin Login</a>
      <a class="button secondary" href="admin/register.php">Admin Register</a>
    </div>
  </div>
</body>
</html>
