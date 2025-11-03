<?php
session_start();
include('../config/db.php');


// Admin authentication check
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Total summary
$summary = $conn->query("
    SELECT 
        SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) AS total_paid,
        SUM(CASE WHEN status = 'unpaid' THEN amount ELSE 0 END) AS total_unpaid,
        SUM(amount) AS total_expected
    FROM fees
")->fetch_assoc();

// Detailed records with student info
$records = $conn->query("
    SELECT s.reg_no, s.username, f.amount, f.status, f.due_date
    FROM fees f
    JOIN students s ON f.student_id = s.id
    ORDER BY s.reg_no ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Financial Report & Audit</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4">📊 Financial Report & Audit</h2>

    <!-- Summary -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card shadow p-3 bg-success text-white">
                <h5>Total Paid</h5>
                <h3>₦<?= number_format($summary['total_paid'], 2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 bg-danger text-white">
                <h5>Total Unpaid</h5>
                <h3>₦<?= number_format($summary['total_unpaid'], 2) ?></h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 bg-primary text-white">
                <h5>Total Expected</h5>
                <h3>₦<?= number_format($summary['total_expected'], 2) ?></h3>
            </div>
        </div>
    </div>

    <!-- Detailed Table -->
    <div class="card shadow p-4">
        <h5>📋 Fee Breakdown by Student</h5>
        <?php if ($records->num_rows > 0) { ?>
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Reg No</th>
                        <th>Name</th>
                        <th>Amount (₦)</th>
                        <th>Status</th>
                        <th>Due Date</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $records->fetch_assoc()) { ?>
                    <tr>
                        <td><?= $row['reg_no'] ?></td>
                        <td><?= $row['username'] ?></td>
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
            <div class="alert alert-info mt-3">No financial records available.</div>
        <?php } ?>
    </div>

    <a href="dashboard.php" class="btn btn-secondary mt-3">⬅ Back to Dashboard</a>
    <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
