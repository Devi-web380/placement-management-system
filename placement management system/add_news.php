<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$title = $_POST['title'];
$details = $_POST['details'];
$date_time = $_POST['date_time'];
$place = $_POST['place'];

$sql = "INSERT INTO placement_news (title, details, date_time, place) 
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $title, $details, $date_time, $place);

if ($stmt->execute()) {
    echo "<script>alert('News added successfully'); window.location.href='index.php';</script>";
} else {
    echo "Error: " . $stmt->error;
}
