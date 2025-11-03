<?php
include('../config/db.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$message = "";
$id = $_GET['student_id'] ?? null;

if (!$id) {
    header("Location: fees.php");
    exit();
}

// Fetch existing fee
$fee = $conn->query("SELECT * FROM fees WHERE student_id='$id'")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $due_date = $_POST['due_date'];

    $sql = "UPDATE fees SET amount='$amount', status='$status', due_date='$due_date' WHERE student_id='$id'";

    if ($conn->query($sql)) {
        $message = "<div class='alert alert-success'>Fee updated successfully.</div>";
        // Refresh fee details
        $fee = $conn->query("SELECT * FROM fees WHERE student_id='$id'")->fetch_assoc();
    } else {
        $message = "<div class='alert alert-danger'>Error: " . $conn->error . "</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Fee</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">✏ Edit Fee</h2>
    <?= $message ?>

    <form method="POST" class="card p-4 shadow">
        <div class="mb-3">
            <label class="form-label">Amount (₦)</label>
            <input type="number" step="0.01" name="amount" value="<?= $fee['amount'] ?>" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="unpaid" <?= $fee['status']=='unpaid'?'selected':'' ?>>Unpaid</option>
                <option value="paid" <?= $fee['status']=='paid'?'selected':'' ?>>Paid</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" value="<?= $fee['due_date'] ?>" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-warning">Update</button>
        <a href="fees.php" class="btn btn-secondary">Cancel</a>
    </form>
    <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
