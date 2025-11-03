<?php
include('../config/db.php');


// Handle Add Transaction
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $type = $_POST['transaction_type'];
    $desc = $_POST['description'];
    $amount = $_POST['amount'];
    $date = $_POST['transaction_date'];

    $stmt = $conn->prepare("INSERT INTO treasury (transaction_type, description, amount, transaction_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $type, $desc, $amount, $date);
    $stmt->execute();
    $stmt->close();
}

// Fetch Records
$result = $conn->query("SELECT * FROM treasury ORDER BY transaction_date DESC");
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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Treasury & Cash Management - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

    <h2 class="mb-4 text-center">Treasury & Cash Management (Admin)</h2>

    <div class="card mb-4">
        <div class="card-header">Add New Transaction</div>
        <div class="card-body">
            <form method="POST" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Transaction Type</label>
                    <select name="transaction_type" class="form-select" required>
                        <option value="income">Income</option>
                        <option value="expense">Expense</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Amount</label>
                    <input type="number" step="0.01" name="amount" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date</label>
                    <input type="date" name="transaction_date" class="form-control" required>
                </div>
                <div class="col-12 text-end">
                    <button type="submit" name="add" class="btn btn-primary">Add Transaction</button>
                </div>
            </form>
        </div>
    </div>

    <h3 class="mb-3">Transaction Records</h3>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th><th>Type</th><th>Description</th><th>Amount</th><th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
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
