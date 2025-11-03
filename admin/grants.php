<?php
session_start();
include('../config/db.php');

// Add new grant
if (isset($_POST['add'])) {
    $grant_name = $_POST['grant_name'];
    $researcher_name = $_POST['researcher_name'];
    $department = $_POST['department'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $awarded_date = $_POST['awarded_date'];

    if (!empty($grant_name) && !empty($researcher_name) && !empty($amount)) {
        $stmt = $conn->prepare("INSERT INTO grants (grant_name, researcher_name, department, amount, status, awarded_date) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $grant_name, $researcher_name, $department, $amount, $status, $awarded_date);
        $stmt->execute();
        $msg = "Grant added successfully!";
    } else {
        $msg = "Please fill in all required fields.";
    }
}

// Fetch all grants
$result = $conn->query("SELECT * FROM grants ORDER BY awarded_date DESC");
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
  <title>Admin - Grants & Research Funds</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container mt-5">
  <h2 class="text-center">Manage Grants & Research Funds</h2>

  <?php if (isset($msg)) { ?>
    <div class="alert alert-info"><?php echo $msg; ?></div>
  <?php } ?>

  <!-- Add Grant Form -->
  <div class="card p-3 mb-4">
    <form method="POST">
      <div class="row">
        <div class="col-md-4"><input type="text" name="grant_name" class="form-control" placeholder="Grant Name" required></div>
        <div class="col-md-3"><input type="text" name="researcher_name" class="form-control" placeholder="Researcher Name" required></div>
        <div class="col-md-2"><input type="text" name="department" class="form-control" placeholder="Department"></div>
        <div class="col-md-2"><input type="number" name="amount" class="form-control" placeholder="Amount" required></div>
        <div class="col-md-2">
          <select name="status" class="form-control">
            <option value="Pending">Pending</option>
            <option value="Approved">Approved</option>
            <option value="Rejected">Rejected</option>
          </select>
        </div>
        <div class="col-md-2"><input type="date" name="awarded_date" class="form-control"></div>
        <div class="col-md-2"><button type="submit" name="add" class="btn btn-success w-100">Add</button></div>
      </div>
    </form>
  </div>

  <!-- Grants Table -->
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>Grant Name</th>
        <th>Researcher</th>
        <th>Department</th>
        <th>Amount (₦)</th>
        <th>Status</th>
        <th>Awarded Date</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = $result->fetch_assoc()) { ?>
        <tr>
          <td><?php echo htmlspecialchars($row['grant_name']); ?></td>
          <td><?php echo htmlspecialchars($row['researcher_name']); ?></td>
          <td><?php echo htmlspecialchars($row['department']); ?></td>
          <td>₦<?php echo number_format($row['amount'], 2); ?></td>
          <td>
            <?php if ($row['status'] == 'Approved') { ?>
              <span class="badge bg-success">Approved</span>
            <?php } elseif ($row['status'] == 'Pending') { ?>
              <span class="badge bg-warning text-dark">Pending</span>
            <?php } else { ?>
              <span class="badge bg-danger">Rejected</span>
            <?php } ?>
          </td>
          <td><?php echo $row['awarded_date'] ? date("d M Y", strtotime($row['awarded_date'])) : '---'; ?></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>
</body>
</html>
