<?php
session_start();
if (!isset($_SESSION['student_id'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");

$student_id = $_SESSION['student_id'];
$stmt = $conn->prepare("SELECT * FROM fees WHERE student_id=?");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<h2>Your Fees</h2>
<table border="1">
    <tr>
        <th>Amount</th>
        <th>Status</th>
        <th>Due Date</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['amount']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['due_date']; ?></td>
        </tr>
    <?php } ?>
</table>
