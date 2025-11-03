<?php
include('../config/db.php');

$result = $conn->query("
    SELECT b.id, s.username, s.reg_no, s.level, s.department, b.reason, b.status
    FROM bursary_applications b
    JOIN students s ON b.student_id = s.id
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Bursary Applications</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; margin: 0; padding: 20px; }
        h2 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 12px; border: 1px solid #ddd; text-align: center; }
        th { background: #007bff; color: white; }
        form { display: flex; gap: 5px; justify-content: center; }
        input[type="number"] { width: 100px; padding: 5px; }
        button { padding: 5px 10px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #218838; }
    </style>
</head>
<body>
    <h2>Bursary Applications</h2>

    <table>
        <tr>
            <th>Student Name</th>
            <th>Reg No</th>
            <th>Level</th>
            <th>Department</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Assign Fee</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?= $row['username'] ?></td>
            <td><?= $row['reg_no'] ?></td>
            <td><?= $row['level'] ?></td>
            <td><?= $row['department'] ?></td>
            <td><?= $row['reason'] ?></td>
            <td><?= ucfirst($row['status']) ?></td>
            <td>
                <form method="POST" action="assign_fee.php">
                    <input type="hidden" name="application_id" value="<?= $row['id'] ?>">
                    <input type="number" name="fee_amount" placeholder="Enter Fee" required>
                    <button type="submit">Assign</button>
                </form>
            </td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
