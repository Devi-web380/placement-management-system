<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO internship_applications (name, roll_no, department, email, phone, company_name, duration) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssssss", $_POST['name'], $_POST['roll_no'], $_POST['department'], $_POST['email'], $_POST['phone'], $_POST['company_name'], $_POST['duration']);

if ($stmt->execute()) {
  echo "Application submitted successfully!";
} else {
  echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
