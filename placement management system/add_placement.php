<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "college_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO placements (company_name, job_location, package, criteria, orientation, date, time, place, department)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssss", $_POST['company_name'], $_POST['job_location'], $_POST['package'],
                  $_POST['criteria'], $_POST['orientation'], $_POST['date'],
                  $_POST['time'], $_POST['place'], $_POST['department']);

if ($stmt->execute()) {
  echo "Placement added successfully!";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
