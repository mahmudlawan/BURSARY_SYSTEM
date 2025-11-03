<?php
include('../config/db.php');
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $student_id = $_SESSION['student_id']; 
    $reason = trim($_POST['reason']);

    if (!empty($reason)) {
        $stmt = $conn->prepare("INSERT INTO bursary_applications (student_id, reason, status) VALUES (?, ?, 'pending')");
        $stmt->bind_param("is", $student_id, $reason);

        if ($stmt->execute()) {
            $success = "Application submitted successfully!";
        } else {
            $error = "Error submitting application.";
        }

        $stmt->close();
    } else {
        $error = "Please enter your reason!";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Apply for Bursary</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 50px auto; background: #fff; padding: 20px; border-radius: 8px; }
        h2 { text-align: center; }
        textarea { width: 100%; height: 100px; margin: 10px 0; padding: 10px; }
        button { padding: 10px 20px; background: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; }
        button:hover { background: #218838; }
        .msg { margin: 10px 0; padding: 10px; border-radius: 5px; }
        .success { background: #d4edda; color: #155724; }
        .error { background: #f8d7da; color: #721c24; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Apply for Bursary</h2>

        <?php if(isset($success)) echo "<div class='msg success'>$success</div>"; ?>
        <?php if(isset($error)) echo "<div class='msg error'>$error</div>"; ?>

        <form method="POST" action="">
            <label for="reason">Reason for Application:</label>
            <textarea name="reason" required></textarea>
            <button type="submit">Submit Application</button>
        </form>
    </div>
</body>
</html>
