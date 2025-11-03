<?php
include('../config/db.php');

// Handle Add Student
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_student'])) {
    $reg_no = trim($_POST['reg_no']);
    $level = trim($_POST['level']);
    $department = trim($_POST['department']);
    $username = trim($_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    if (!empty($reg_no) && !empty($level) && !empty($department) && !empty($username) && !empty($_POST['password'])) {
        $stmt = $conn->prepare("INSERT INTO students (reg_no, level, department, username, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $reg_no, $level, $department, $username, $password);
        $stmt->execute();
    }
}

// Handle Delete Student
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
}

// Fetch all students
$result = $conn->query("SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
      /* General Styling */
body {
  margin: 0;
  padding: 0;
  background: #f5f7fa;
  font-family: Arial, sans-serif;
  color: #333;
}

.container {
  max-width: 1000px;
  margin: 30px auto;
  padding: 20px;
}

/* Page Title */
.page-title {
  text-align: center;
  font-size: 28px;
  margin-bottom: 25px;
  color: #2c3e50;
  font-weight: bold;
}

/* Card Style */
.card {
  background: #fff;
  padding: 20px;
  margin-bottom: 25px;
  border-radius: 12px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
.card h3 {
  margin-bottom: 15px;
  color: #16a085;
}

/* Form Styling */
.form-group {
  display: flex;
  gap: 15px;
  margin-bottom: 15px;
  flex-wrap: wrap;
}
input {
  flex: 1;
  padding: 10px;
  border: 1px solid #ccc;
  border-radius: 8px;
  transition: 0.3s;
}
input:focus {
  border-color: #16a085;
  box-shadow: 0 0 8px rgba(22, 160, 133, 0.3);
  outline: none;
}

/* Buttons */
.btn {
  padding: 8px 14px;
  border-radius: 8px;
  text-decoration: none;
  font-size: 14px;
  cursor: pointer;
  transition: 0.3s;
}
.btn:hover {
  opacity: 0.8;
}
.btn.edit {
  background: #f39c12;
  color: #fff;
}
.btn.delete {
  background: #e74c3c;
  color: #fff;
}
form .btn {
  background: #16a085;
  color: #fff;
  font-weight: bold;
  margin-top: 5px;
}

/* Table Styling */
.styled-table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 15px;
}
.styled-table th, .styled-table td {
  padding: 12px;
  border: 1px solid #ddd;
  text-align: center;
}
.styled-table thead {
  background: #16a085;
  color: #fff;
}
.styled-table tbody tr:nth-child(even) {
  background: #f9f9f9;
}
.styled-table tbody tr:hover {
  background: #ecf0f1;
}

/* Responsive */
@media (max-width: 768px) {
  .form-group {
    flex-direction: column;
  }
  .styled-table th, .styled-table td {
    font-size: 12px;
    padding: 8px;
  }
}

    </style>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Students</title>
  <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4">
  <h2 class="text-center mb-4">Manage Students</h2>

  <!-- Add Student Form -->
  <div class="card p-3 mb-4 shadow-sm">
    <h4>Add New Student</h4>
    <form method="POST">
      <div class="row mb-2">
        <div class="col">
          <input type="text" name="reg_no" class="form-control" placeholder="Reg. No" required>
        </div>
        <div class="col">
          <input type="text" name="level" class="form-control" placeholder="Level" required>
        </div>
      </div>
      <div class="row mb-2">
        <div class="col">
          <input type="text" name="department" class="form-control" placeholder="Department" required>
        </div>
        <div class="col">
          <input type="text" name="username" class="form-control" placeholder="Username" required>
        </div>
      </div>
      <div class="row mb-3">
        <div class="col">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
      </div>
      <button type="submit" name="add_student" class="btn btn-success">Add Student</button>
    </form>
  </div>

  <!-- Student List -->
  <div class="card p-3 shadow-sm">
    <h4>Student List</h4>
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>ID</th>
          <th>Reg. No</th>
          <th>Level</th>
          <th>Department</th>
          <th>Username</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['reg_no'] ?></td>
          <td><?= $row['level'] ?></td>
          <td><?= $row['department'] ?></td>
          <td><?= $row['username'] ?></td>
          <td>
            <a href="edit_student.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="manage_students.php?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

<script src="../js/bootstrap.bundle.min.js"></script>
</body>
</html>
