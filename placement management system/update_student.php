<?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $stmt = $conn->prepare("UPDATE student_info SET
     name = ?, roll_no = ?, department = ?, year = ?, mail_id = ?, phone_no = ?, dob = ?,
     gender = ?, address = ?, city = ?, nationality = ?, father_name = ?, father_phone = ?,
     mother_name = ?, mother_phone = ?, highschool_name = ?, twelfth_percentage = ?,
     college_name = ?, cgpa = ?, graduation_year = ?
     WHERE id = ?");

  $stmt->bind_param("sssssssssssssssssssi",
    $_POST['name'], $_POST['roll_no'], $_POST['department'],
    $_POST['mail_id'], $_POST['phone_no'], $_POST['dob'],
    $_POST['gender'], $_POST['address'], $_POST['city'], $_POST['nationality'],
    $_POST['father_name'], $_POST['father_phone'], $_POST['mother_name'],
    $_POST['mother_phone'], $_POST['highschool_name'], $_POST['twelfth_percentage'],
    $_POST['college_name'], $_POST['cgpa'], $_POST['graduation_year']
  );
  $stmt->execute();
  $stmt->close();
}

$conn->close();
header("Location: admin_panel.php");
exit;
