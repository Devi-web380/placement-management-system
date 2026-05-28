<?php
include 'db.php';

$name = $_POST['name'];
$email = $_POST['email'];
$staff = isset($_POST['staff']) ? 1 : 0;
$password = $_POST['password'];
$confirm = $_POST['confirm_password'];

if ($password !== $confirm) {
  echo "Passwords do not match.";
  exit;
}

$sql = "INSERT INTO staff (name, email, staff, password) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssis", $name, $email, $staff, $password);

if ($stmt->execute()) {
  echo "Registration successful!";
} else {
  echo "Error: " . $stmt->error;
}
?>
