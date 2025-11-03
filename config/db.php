<?php
// config/db.php
$host = "localhost";
$user = "root"; // XAMPP default
$pass = "";     // XAMPP default (no password)
$db   = "schema"; // <-- as requested

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
