<?php
include('../config/db.php');
session_start();

// Ensure student is logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Handle new request submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $aid_type = $_POST['aid_type'];
    $amount = $_POST['amount'];

    if (!empty($aid_type) && !empty($amount)) {
        $stmt = $conn->prepare("INSERT INTO financial_aid (student_id, aid_type, amount) VALUES (?, ?, ?)");
        $stmt->bind_param("isd", $student_id, $aid_type, $amount);
        if ($stmt->execute()) {
            $success = "Your request has been submitted successfully!";
        } else {
            $error = "Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "All fields are required.";
    }
}

// Fetch student's financial aid records
$result = $conn->query("SELECT * FROM financial_aid WHERE student_id=$student_id ORDER BY date_requested DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student - Financial Aid & Loans</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #eef2f3; }
        h2 { color: #2c3e50; }
        .top-bar { margin-bottom: 20px; }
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
        form { background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 0 6px rgba(0,0,0,0.1); }
        label { display: block; margin: 10px 0 5px; }
        select, input[type="number"], button { width: 100%; padding: 10px; margin-bottom: 15px; border: 1px solid #ccc; border-radius: 5px; }
        button { background: #007bff; color: white; cursor: pointer; font-weight: bold; }
        button:hover { background: #0056b3; }
        .msg { padding: 10px; margin-bottom: 15px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 6px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #007bff; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <h2>My Financial Aid & Loan Requests</h2>

    <?php if (isset($success)) echo "<div class='msg success'>$success</div>"; ?>
    <?php if (isset($error)) echo "<div class='msg error'>$error</div>"; ?>

    <!-- Request Form -->
    <form method="POST">
        <label for="aid_type">Aid Type</label>
        <select name="aid_type" required>
            <option value="">-- Select Aid Type --</option>
            <option value="loan">Loan</option>
            <option value="grant">Grant</option>
            <option value="scholarship">Scholarship</option>
        </select>

        <label for="amount">Amount (₦)</label>
        <input type="number" name="amount" step="0.01" required>

        <button type="submit">Submit Request</button>
    </form>

    <!-- Requests History -->
    <table>
        <tr>
            <th>ID</th>
            <th>Aid Type</th>
            <th>Amount (₦)</th>
            <th>Status</th>
            <th>Date Requested</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= ucfirst($row['aid_type']); ?></td>
                <td><?= number_format($row['amount'], 2); ?></td>
                <td><?= ucfirst($row['status']); ?></td>
                <td><?= $row['date_requested']; ?></td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
