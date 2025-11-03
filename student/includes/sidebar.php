<div class="sidebar">
    <h2>Student Dashboard</h2>
    <a href="payroll.php">Payroll & Staff Remuneration</a>
    <a href="fees.php">Student Fees & Billing</a>
    <a href="grants.php">Grants & Research Funds</a>
    <a href="aid.php">Financial Aid & Loans</a>
    <a href="treasury.php">Treasury & Cash Management</a>
    <a href="reports.php">Financial Reporting</a>
    <a href="tax.php">Tax & Regulatory</a>
</div>
<div class="content">
    <div class="student-info">
        <h3>Welcome, <?= htmlspecialchars($student['username']) ?></h3>
        <p><strong>Registration No:</strong> <?= htmlspecialchars($student['reg_no']) ?></p>
        <p><strong>Level:</strong> <?= htmlspecialchars($student['level']) ?></p>
        <p><strong>Department:</strong> <?= htmlspecialchars($student['department']) ?></p>
    </div>
