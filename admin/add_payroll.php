<?php
session_start();
include('../config/db.php');

// Ensure only admin can access
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $staff_name = trim($_POST['staff_name']);
    $position   = trim($_POST['position']);
    $salary     = trim($_POST['salary']);
    $month      = trim($_POST['month']);
    $status     = $_POST['status'];

    // ✅ Validation
    if (empty($staff_name)) {
        $errors[] = "Staff Name is required.";
    }
    if (empty($position)) {
        $errors[] = "Position is required.";
    }
    if (empty($salary) || !is_numeric($salary) || $salary <= 0) {
        $errors[] = "Salary must be a positive number.";
    }
    if (empty($month)) {
        $errors[] = "Month is required.";
    }

    // If no errors, insert into DB
    if (empty($errors)) {
        $stmt = $conn->prepare("INSERT INTO payroll (staff_name, position, salary, month, status, payment_date) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssdss", $staff_name, $position, $salary, $month, $status);

        if ($stmt->execute()) {
            $success = "✅ Payroll record added successfully.";
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Add Payroll Record</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center mb-4">Add Payroll Record</h2>

  <?php if (!empty($errors)) { ?>
    <div class="alert alert-danger">
      <?php foreach ($errors as $error) { echo "<p>$error</p>"; } ?>
    </div>
  <?php } ?>

  <?php if (!empty($success)) { ?>
    <div class="alert alert-success">
      <?php echo $success; ?>
    </div>
  <?php } ?>

  <form method="POST" action="">
    <div class="mb-3">
      <label class="form-label">Staff Name</label>
      <input type="text" name="staff_name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Position</label>
      <input type="text" name="position" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Salary (₦)</label>
      <input type="number" name="salary" class="form-control" step="0.01" min="0" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Month</label>
      <input type="text" name="month" class="form-control" placeholder="e.g. August 2025" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Status</label>
      <select name="status" class="form-control" required>
        <option value="Unpaid">Unpaid</option>
        <option value="Paid">Paid</option>
      </select>
    </div>

    <button type="submit" class="btn btn-success">Save Payroll</button>
    <a href="payroll.php" class="btn btn-secondary">Back</a>
  </form>
</div>
</body>
</html>
