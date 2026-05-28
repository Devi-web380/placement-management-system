<?php
// ---- Database Connection ----
$host     = "localhost";        // database host
$username = "root";             // MySQL username
$password = "";                 // MySQL password
$database = "college_db"; // database name

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8");
?>
