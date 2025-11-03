<?php
include("../config/db.php");
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$query = "SELECT f.id, f.student_id, f.amount, f.due_date, f.status, s.username 
          FROM fees f 
          LEFT JOIN students s ON f.student_id = s.id 
          ORDER BY f.due_date DESC";

$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Fees</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">

<div class="flex">
  <!-- Sidebar -->
  <div class="w-64 bg-gray-900 min-h-screen text-white p-6">
    <h2 class="text-2xl font-bold mb-8">Admin Panel</h2>
    <ul>
      <li class="mb-4"><a href="dashboard.php" class="hover:text-yellow-400">Dashboard</a></li>
      <li class="mb-4"><a href="admin_add_fee.php" class="hover:text-yellow-400">Add Fee</a></li>
      <li class="mb-4"><a href="view_fees.php" class="text-yellow-400 font-bold">View Fees</a></li>
      <li class="mb-4"><a href="../logout.php" class="hover:text-red-400">Logout</a></li>
    </ul>
  </div>

  <!-- Main content -->
  <div class="flex-1 p-8">
    <h1 class="text-3xl font-bold mb-6">Assigned Fees</h1>
    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow-lg rounded-lg overflow-hidden">
        <thead class="bg-gray-800 text-white">
          <tr>
            <th class="p-3 text-left">ID</th>
            <th class="p-3 text-left">Student</th>
            <th class="p-3 text-left">Amount</th>
            <th class="p-3 text-left">Due Date</th>
            <th class="p-3 text-left">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()) { ?>
            <tr class="border-b hover:bg-gray-100">
              <td class="p-3"><?= $row['id'] ?></td>
              <td class="p-3"><?= $row['username'] ?? 'N/A' ?></td>
              <td class="p-3">₦<?= number_format($row['amount'], 2) ?></td>
              <td class="p-3"><?= $row['due_date'] ?></td>
              <td class="p-3">
                <span class="px-3 py-1 rounded-full text-sm 
                  <?= $row['status'] == 'paid' ? 'bg-green-200 text-green-800' : 'bg-red-200 text-red-800' ?>">
                  <?= ucfirst($row['status']) ?>
                </span>
              </td>
            </tr>
          <?php } ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

</body>
</html>
