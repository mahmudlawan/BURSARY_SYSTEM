<?php
include('../config/db.php');
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $sql = "INSERT INTO fees (student_id, amount, status, due_date) 
            VALUES ('$student_id', '$amount', '$status', '$due_date')";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Fee added successfully.</div>";
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}

// Fetch students for dropdown
$students = $conn->query("SELECT id, reg_no, username FROM students");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <style>
        .back-btn {
            display: inline-block;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
    </style>
    <meta charset="UTF-8">
    <title>Add Fee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">➕ Add Fee</h2>
    <?= $message ?>

    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Student</label>
            <select name="student_id" class="form-control" required>
                <option value="">Select Student</option>
                <?php while ($s = $students->fetch_assoc()) { ?>
                    <option value="<?= $s['id'] ?>"><?= $s['reg_no'] ?> - <?= $s['username'] ?></option>
                <?php } ?>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Amount (₦)</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="unpaid">Unpaid</option>
                <option value="paid">Paid</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-success">Save</button>
        <a href="fees.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
