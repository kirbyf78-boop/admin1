<?php
$conn = new mysqli("localhost", "root", "", "creme_haven");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
