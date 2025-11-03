<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include("../config/db.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = $_POST['student_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];

    $stmt = $conn->prepare("INSERT INTO fees (student_id, amount, due_date) VALUES (?, ?, ?)");
    $stmt->bind_param("ids", $student_id, $amount, $due_date);
    if ($stmt->execute()) {
        $success = "Fee assigned successfully!";
    } else {
        $error = "Error: " . $conn->error;
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Assign Fee - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="flex bg-gray-100 min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-gray-800 text-white flex flex-col">
    <div class="p-4 text-center font-bold text-xl border-b border-gray-700">
      Admin Panel
    </div>
    <nav class="flex-1 p-4">
      <ul>
        <li class="mb-2"><a href="dashboard.php" class="block p-2 rounded hover:bg-gray-700">Dashboard</a></li>
        <li class="mb-2"><a href="admin_add_fee.php" class="block p-2 rounded bg-gray-700">Assign Fee</a></li>
        <li class="mb-2"><a href="view_fees.php" class="block p-2 rounded hover:bg-gray-700">View Fees</a></li>
        <li class="mb-2"><a href="logout.php" class="block p-2 rounded hover:bg-red-600">Logout</a></li>
      </ul>
    </nav>
  </aside>

  <!-- Main content -->
  <main class="flex-1 p-8">
    <h1 class="text-2xl font-bold mb-6 text-gray-800">Assign Fee to Student</h1>

    <?php if (!empty($success)): ?>
      <div class="mb-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded">
        <?= $success ?>
      </div>
    <?php elseif (!empty($error)): ?>
      <div class="mb-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded">
        <?= $error ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="bg-white p-6 rounded-lg shadow-md w-full max-w-lg">
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Student ID:</label>
        <input type="number" name="student_id" required class="w-full p-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Amount (₦):</label>
        <input type="number" step="0.01" name="amount" required class="w-full p-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
      </div>
      <div class="mb-4">
        <label class="block text-gray-700 mb-2">Due Date:</label>
        <input type="date" name="due_date" required class="w-full p-2 border rounded focus:outline-none focus:ring focus:ring-blue-300">
      </div>
      <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Assign Fee</button>
    </form>
  </main>

</body>
</html>
