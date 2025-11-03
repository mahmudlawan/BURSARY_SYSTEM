<?php
session_start();
include('../config/db.php');

// Make sure admin is logged in
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Fetch all fees with student info
$sql = "
    SELECT f.student_id, f.amount, f.status, f.due_date,
           s.reg_no, s.username, s.level, s.department
    FROM fees f
    JOIN students s ON f.student_id = s.id
";
$result = $conn->query($sql);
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
    <title>Manage Fees</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
    <h2 class="mb-4 text-center">Manage Student Fees</h2>

    <div class="d-flex justify-content-end mb-3">
        <a href="fees_add.php" class="btn btn-success">➕ Add Fee</a>
    </div>

    <div class="card shadow p-4">
        <?php
        if ($result && $result->num_rows > 0) {
            echo '<table class="table table-bordered table-striped">';
            echo '<thead class="table-dark">
                    <tr>
                        <th>Reg No</th>
                        <th>Username</th>
                        <th>Level</th>
                        <th>Department</th>
                        <th>Amount (₦)</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Actions</th>
                    </tr>
                  </thead>
                  <tbody>';

            while ($row = $result->fetch_assoc()) {
                $statusBadge = $row['status'] === 'paid'
                    ? "<span class='badge bg-success'>Paid</span>"
                    : "<span class='badge bg-danger'>Unpaid</span>";

                echo "<tr>
                        <td>{$row['reg_no']}</td>
                        <td>{$row['username']}</td>
                        <td>{$row['level']}</td>
                        <td>{$row['department']}</td>
                        <td>".number_format($row['amount'], 2)."</td>
                        <td>{$statusBadge}</td>
                        <td>{$row['due_date']}</td>
                        <td>
                            <a href='fees_edit.php?student_id={$row['student_id']}' class='btn btn-warning btn-sm'>✏ Edit</a>
                            <a href='fees_delete.php?student_id={$row['student_id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Are you sure you want to delete this fee?');\">🗑 Delete</a>
                        </td>
                      </tr>";
            }

            echo "</tbody></table>";
        } else {
            echo "<p class='text-center text-danger'>No fee records found.</p>";
        }
        ?>
    </div>
    <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
