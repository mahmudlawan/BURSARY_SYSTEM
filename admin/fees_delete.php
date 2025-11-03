<?php
include('../config/db.php');
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['student_id'] ?? null;

if ($id) {
    $sql = "DELETE FROM fees WHERE student_id='$id'";
    $conn->query($sql);
}

header("Location: fees.php");
exit();
