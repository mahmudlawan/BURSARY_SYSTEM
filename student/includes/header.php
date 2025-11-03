<?php
session_start();
include('../config/db.php');

// Get student info
$student_id = $_SESSION['student_id'] ?? null;
if ($student_id) {
    $stmt = $conn->prepare("SELECT username, reg_no, level, department FROM students WHERE id=?");
    $stmt->bind_param("i", $student_id);
    $stmt->execute();
    $student = $stmt->get_result()->fetch_assoc();
} else {
    $student = [
        'username' => 'Guest',
        'reg_no' => 'N/A',
        'level' => 'N/A',
        'department' => 'N/A'
    ];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Dashboard</title>
    <style>
        body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f9; display: flex; height: 100vh; overflow: hidden; }
        .sidebar { width: 260px; background: #1a237e; color: #fff; display: flex; flex-direction: column; padding: 20px 0; }
        .sidebar h2 { text-align: center; margin-bottom: 20px; font-size: 20px; color: #ffeb3b; }
        .sidebar a { display: block; padding: 14px 20px; color: #fff; text-decoration: none; font-size: 15px; transition: background 0.3s; }
        .sidebar a:hover { background: #3949ab; }
        .content { flex: 1; padding: 20px; background: #fff; overflow-y: auto; }
        .student-info { background: #e3f2fd; padding: 20px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .student-info h3 { margin-top: 0; color: #1a237e; }
        .student-info p { margin: 6px 0; font-size: 15px; }
    </style>
</head>
<body>
