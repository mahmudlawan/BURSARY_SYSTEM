<?php
include('../config/db.php');
session_start();

// Check if student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Fetch student details
$student = $conn->query("SELECT * FROM students WHERE id='$student_id'")->fetch_assoc();

// Fetch fees
$fees = $conn->query("SELECT * FROM fees WHERE student_id='$student_id'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Fees</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">💰 My Fees</h2>

    <div class="card shadow p-4 mb-4">
        <h5>👤 Student Info</h5>
        <p><strong>Reg No:</strong> <?= $student['reg_no'] ?></p>
        <p><strong>Name:</strong> <?= $student['username'] ?></p>
    </div>

    <div class="card shadow p-4">
        <h5>📋 Fee Records</h5>
        <?php if ($fees->num_rows > 0) { ?>
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Amount (₦)</th>
                        <th>Status</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $fees->fetch_assoc()) { ?>
                    <tr>
                        <td><?= number_format($row['amount'], 2) ?></td>
                        <td>
                            <?php if ($row['status'] == 'paid') { ?>
                                <span class="badge bg-success">Paid</span>
                            <?php } else { ?>
                                <span class="badge bg-danger">Unpaid</span>
                            <?php } ?>
                        </td>
                        <td><?= $row['due_date'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        <?php } else { ?>
            <div class="alert alert-info mt-3">No fees assigned yet.</div>
        <?php } ?>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
</div>
</body>
</html>
