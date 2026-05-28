<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Connect to database
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Validate and get student ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  die("Invalid or missing student record ID.");
}
$id = $_GET['id'];

// Fetch student record
$result = $conn->query("SELECT * FROM placement_records WHERE id = $id");
if ($result->num_rows != 1) {
  die("Record not found.");
}
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Placement Record</title>
  <style>
    body {font-family: Arial; margin: 20px;}
    label {display:block; margin-top:10px;}
    input, select {width: 100%; padding: 8px;}
    button {margin-top:15px; padding:10px;}
    .proof-link {margin-top: 10px;}
  </style>
</head>
<body>

<h2>Edit Your Placement Record</h2>
<form action="update_placement.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="id" value="<?= $row['id'] ?>">

  <label>Student ID</label>
  <input type="text" name="student_id" value="<?= htmlspecialchars($row['student_id']) ?>" required>

  <label>Student Name</label>
  <input type="text" name="student_name" value="<?= htmlspecialchars($row['student_name']) ?>" required>

  <label>Company</label>
  <input type="text" name="company" value="<?= htmlspecialchars($row['company']) ?>" required>

  <label>Role / Designation</label>
  <input type="text" name="role" value="<?= htmlspecialchars($row['role']) ?>" required>

  <label>Package (LPA)</label>
  <input type="number" step="0.1" name="package_lpa" value="<?= htmlspecialchars($row['package_lpa']) ?>" required>

  <label>Year of Placement</label>
  <select name="year" required>
    <option <?= $row['year'] == '2022' ? 'selected' : '' ?>>2022</option>
    <option <?= $row['year'] == '2023' ? 'selected' : '' ?>>2023</option>
    <option <?= $row['year'] == '2024' ? 'selected' : '' ?>>2024</option>
    <option <?= $row['year'] == '2025' ? 'selected' : '' ?>>2025</option>
  </select>

  <label>Upload New Proof Document (PDF/Image)</label>
  <input type="file" name="proof_document" accept=".pdf,.jpg,.jpeg,.png">

  <?php if (!empty($row['proof_document'])): ?>
    <div class="proof-link">
      <strong>Current Proof:</strong>
      <a href="uploads/<?= htmlspecialchars($row['proof_document']) ?>" target="_blank">View Document</a>
    </div>
  <?php endif; ?>

  <button type="submit">Update Record</button>
</form>

</body>
</html>
