<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tax & Regulatory Compliance - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
  <h2 class="mb-4 text-center">Tax & Regulatory Compliance</h2>

  <!-- Add Tax Record Form -->
  <div class="card shadow-sm mb-4">
    <div class="card-header bg-primary text-white">
      Add Tax Record
    </div>
    <div class="card-body">
      <form method="POST" action="">
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label">Student ID</label>
            <input type="number" name="student_id" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Tax Type</label>
            <input type="text" name="tax_type" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Amount</label>
            <input type="number" step="0.01" name="amount" class="form-control" required>
          </div>
          <div class="col-md-4">
            <label class="form-label">Due Date</label>
            <input type="date" name="due_date" class="form-control" required>
          </div>
        </div>
        <button type="submit" name="add_tax" class="btn btn-success mt-3">Add Tax</button>
      </form>
    </div>
  </div>

  <!-- Tax Records Table -->
  <div class="card shadow-sm">
    <div class="card-header bg-secondary text-white">
      Tax Records
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
          <thead class="table-dark">
            <tr>
              <th>ID</th>
              <th>Reg No</th>
              <th>Student</th>
              <th>Tax Type</th>
              <th>Amount</th>
              <th>Due Date</th>
              <th>Created At</th>
            </tr>
          </thead>
          <tbody>
            <?php
              // Example fetching data
              $sql = "SELECT t.id, s.reg_no, s.username, t.tax_type, t.amount, t.due_date, t.created_at
                      FROM tax_records t
                      JOIN students s ON t.student_id = s.id
                      ORDER BY t.id DESC";
              $result = $conn->query($sql);
              if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr>
                          <td>{$row['id']}</td>
                          <td>{$row['reg_no']}</td>
                          <td>{$row['username']}</td>
                          <td>{$row['tax_type']}</td>
                          <td>₦{$row['amount']}</td>
                          <td>{$row['due_date']}</td>
                          <td>{$row['created_at']}</td>
                        </tr>";
                }
              } else {
                echo "<tr><td colspan='7' class='text-center text-muted'>No records found</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  <div class="top-bar">
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
