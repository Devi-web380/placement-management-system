<?php
$host     = "localhost";   // your database host
$username = "root";        // your MySQL username
$password = "";            // your MySQL password
$dbname   = "college_db";  // your database name

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>