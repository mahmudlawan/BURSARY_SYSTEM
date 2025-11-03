<?php
include('../config/db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username   = trim($_POST['username']);
    $password   = trim($_POST['password']);
    $reg_no     = trim($_POST['reg_no']);
    $level      = trim($_POST['level']);
    $department = trim($_POST['department']);

    if (!empty($username) && !empty($password) && !empty($reg_no) && !empty($level) && !empty($department)) {
        // check if username already exists
        $stmt = $conn->prepare("SELECT 1 FROM students WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            echo "<script>alert('Username already taken!'); window.location='register.php';</script>";
        } else {
            // hash password
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            // insert new student
            $stmt = $conn->prepare("INSERT INTO students (username, password, reg_no, level, department) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $username, $hashedPassword, $reg_no, $level, $department);

            if ($stmt->execute()) {
                echo "<script>alert('Registration successful! Please login.'); window.location='login.php';</script>";
            } else {
                echo "<script>alert('Error during registration.'); window.location='register.php';</script>";
            }
        }

        $stmt->close();
    } else {
        echo "<script>alert('Please fill all fields!'); window.location='register.php';</script>";
    }

    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Student Register</title>
  <style>
    body {
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      background: linear-gradient(135deg, #74ebd5 0%, #9face6 100%);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .container {
      background: #fff;
      padding: 30px;
      border-radius: 12px;
      width: 400px;
      box-shadow: 0px 6px 18px rgba(0,0,0,0.2);
      text-align: center;
    }
    h2 {
      margin-bottom: 20px;
      color: #2c3e50;
    }
    input {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
    }
    button {
      width: 100%;
      padding: 12px;
      background: #3498db;
      color: #fff;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    button:hover {
      background: #2980b9;
    }
    p {
      margin-top: 15px;
      font-size: 14px;
    }
    a {
      color: #3498db;
      text-decoration: none;
      font-weight: bold;
    }
    a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Register Student</h2>
    <form method="POST" action="">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="text" name="reg_no" placeholder="Registration Number" required>
      <input type="text" name="level" placeholder="Level (e.g. 100, 200, 300)" required>
      <input type="text" name="department" placeholder="Department" required>
      <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
  </div>
</body>
</html>
