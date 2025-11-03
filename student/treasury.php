<?php
include('../config/db.php');

// Fetch Summary
$income = $conn->query("SELECT SUM(amount) AS total_income FROM treasury WHERE transaction_type='income'")->fetch_assoc()['total_income'];
$expense = $conn->query("SELECT SUM(amount) AS total_expense FROM treasury WHERE transaction_type='expense'")->fetch_assoc()['total_expense'];
$balance = $income - $expense;

// Fetch Last Transactions
$result = $conn->query("SELECT * FROM treasury ORDER BY transaction_date DESC LIMIT 10");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <style>
         .back-btn {
            display: inline-block;
            padding: 10px 15px;
            background: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .back-btn:hover { background: #218838; }
    </style>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student - Treasury & Cash Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2 class="mb-4 text-center">Treasury & Cash Management (Student View)</h2>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-bg-success">
                <div class="card-body">
                    <h5 class="card-title">Total Income</h5>
                    <p class="fs-4">₦<?= number_format($income, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-danger">
                <div class="card-body">
                    <h5 class="card-title">Total Expense</h5>
                    <p class="fs-4">₦<?= number_format($expense, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-bg-primary">
                <div class="card-body">
                    <h5 class="card-title">Balance</h5>
                    <p class="fs-4">₦<?= number_format($balance, 2); ?></p>
                </div>
            </div>
        </div>
    </div>

    <h3>Recent Transactions</h3>
    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Type</th><th>Description</th><th>Amount</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= ucfirst($row['transaction_type']); ?></td>
                <td><?= $row['description']; ?></td>
                <td>₦<?= number_format($row['amount'],2); ?></td>
                <td><?= $row['transaction_date']; ?></td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
<div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</body>
</html>
