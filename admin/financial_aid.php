<?php
include('../config/db.php');
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

// Approve / Reject logic
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE financial_aid SET status='approved' WHERE id=?");
    } elseif ($action === 'reject') {
        $stmt = $conn->prepare("UPDATE financial_aid SET status='rejected' WHERE id=?");
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }

    header("Location: financial_aid.php");
    exit();
}

// Fetch all requests
$result = $conn->query("SELECT f.id, s.username, s.reg_no, f.aid_type, f.amount, f.status, f.date_requested 
                        FROM financial_aid f 
                        JOIN students s ON f.student_id = s.id 
                        ORDER BY f.date_requested DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin - Financial Aid & Loans</title>
    <style>
        body { font-family: Arial; margin: 20px; background: #f4f6f9; }
        h2 { color: #2c3e50; }
        .top-bar { margin-bottom: 20px; }
        .back-btn {
            display: inline-block;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
        }
        .back-btn:hover { background: #0056b3; }
        table { width: 100%; border-collapse: collapse; background: #fff; box-shadow: 0 0 6px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #2c3e50; color: white; }
        tr:nth-child(even) { background: #f9f9f9; }
        .btn { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; }
        .approve { background: #28a745; color: white; }
        .approve:hover { background: #218838; }
        .reject { background: #dc3545; color: white; }
        .reject:hover { background: #c82333; }
        .status { font-weight: bold; }
        .approved { color: green; }
        .rejected { color: red; }
        .pending { color: orange; }
    </style>
</head>
<body>
    <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <h2>Manage Financial Aid & Loans</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Student</th>
            <th>Reg No</th>
            <th>Aid Type</th>
            <th>Amount (₦)</th>
            <th>Status</th>
            <th>Date Requested</th>
            <th>Action</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['username']); ?></td>
                <td><?= htmlspecialchars($row['reg_no']); ?></td>
                <td><?= ucfirst($row['aid_type']); ?></td>
                <td><?= number_format($row['amount'], 2); ?></td>
                <td class="status <?= $row['status']; ?>"><?= ucfirst($row['status']); ?></td>
                <td><?= $row['date_requested']; ?></td>
                <td>
                    <?php if ($row['status'] === 'pending'): ?>
                        <a href="?action=approve&id=<?= $row['id']; ?>" class="btn approve">Approve</a>
                        <a href="?action=reject&id=<?= $row['id']; ?>" class="btn reject">Reject</a>
                    <?php else: ?>
                        ✅ Processed
                    <?php endif; ?>
                </td>
            </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>
