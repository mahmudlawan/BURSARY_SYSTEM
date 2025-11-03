<?php
include("../config/db.php");

// Fetch Summary
$paid = $conn->query("SELECT SUM(amount) AS total_paid FROM tax_records WHERE status='Paid'")->fetch_assoc()['total_paid'];
$pending = $conn->query("SELECT SUM(amount) AS total_pending FROM tax_records WHERE status='Pending'")->fetch_assoc()['total_pending'];
$overdue = $conn->query("SELECT SUM(amount) AS total_overdue FROM tax_records WHERE status='Overdue'")->fetch_assoc()['total_overdue'];

// Fetch Latest Records
$result = $conn->query("SELECT * FROM tax_records ORDER BY due_date DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student - Tax & Compliance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2 class="mb-4 text-center">Tax & Regulatory Compliance (Student View)</h2>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Paid</h5>
                    <p class="fs-4">₦<?= number_format($paid, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-warning">
                <div class="card-body">
                    <h5 class="card-title">Pending</h5>
                    <p class="fs-4">₦<?= number_format($pending, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Overdue</h5>
                    <p class="fs-4">₦<?= number_format($overdue, 2); ?></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Tax Records -->
    <h3>Recent Tax Records</h3>
    <table class="table table-hover table-bordered">
        <thead class="table-dark">
            <tr>
                <th>Tax Type</th><th>Amount</th><th>Status</th><th>Due Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['tax_type']; ?></td>
                <td>₦<?= number_format($row['amount'], 2); ?></td>
                <td>
                    <?php if($row['status'] == "Paid"): ?>
                        <span class="badge bg-success"><?= $row['status']; ?></span>
                    <?php elseif($row['status'] == "Pending"): ?>
                        <span class="badge bg-warning"><?= $row['status']; ?></span>
                    <?php else: ?>
                        <span class="badge bg-danger"><?= $row['status']; ?></span>
                    <?php endif; ?>
                </td>
                <td><?= $row['due_date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</body>
</html>
