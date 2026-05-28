<?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("INSERT INTO placement_applications 
  (placement_id, company_name, student_id, student_name, department, mobile_id, phone_no, skills, cgpa, resume) 
  VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$stmt->bind_param("isssssssss",
  $_POST['placement_id'],
  $_POST['company_name'],
  $_POST['student_id'],
  $_POST['student_name'],
  $_POST['department'],
  $_POST['mobile_id'],
  $_POST['phone_no'],
  $_POST['skills'],
  $_POST['cgpa'],
  $_POST['resume']
);

if ($stmt->execute()) {
  echo "<h3 style='text-align:center;color:green;'>? Application submitted successfully!</h3>";
  echo "<p style='text-align:center;'><a href='view_placement.php'>? Back to Placements</a></p>";
} else {
  echo "<h3 style='text-align:center;color:red;'>? Failed to submit application.</h3>";
}

$stmt->close();
$conn->close();
?>
