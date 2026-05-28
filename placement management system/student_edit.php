<?php
session_start();

// ✅ Redirect if not logged in
if (!isset($_SESSION['student_id'])) {
    header("Location: student_login.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

$sql = "SELECT * FROM placement_records WHERE id = '$student_id'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
} else {
    die("No placement record found.");
}
?>


<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Edit Placement Record</title>
  <style>
    body {font-family: Arial; margin: 20px;}
    label {display: block; margin-top: 10px;}
    input, select {width: 100%; padding: 8px; margin-top: 4px;}
    button {margin-top: 15px; padding: 10px 15px;}
    .preview {margin-top: 10px;}
  </style>
</head>
<body>

<h2>Edit Your Placement Record</h2>
<form action="student_update.php" method="post" enctype="multipart/form-data">
  <input type="hidden" name="student_id" value="<?php echo $row['id']; ?>">

  <label>Student Name</label>
  <input type="text" name="student_name" value="<?php echo htmlspecialchars($row['student_name']); ?>" readonly>

  <label>Company</label>
  <input type="text" name="company" value="<?php echo htmlspecialchars($row['company']); ?>" readonly>

  <label>Role / Designation</label>
  <input type="text" name="role" value="<?php echo htmlspecialchars($row['role']); ?>" required>

  <label>Package (LPA)</label>
  <input type="number" step="0.1" name="package_lpa" value="<?php echo htmlspecialchars($row['package_lpa']); ?>" required>

  <label>Year of Placement</label>
  <input type="text" name="year" value="<?php echo htmlspecialchars($row['year']); ?>" readonly>

  <label>Upload Proof Document (PDF/Image)</label>
  <input type="file" name="proof_document" accept=".pdf,.jpg,.jpeg,.png">

  <?php if (!empty($row['proof_document'])): ?>
    <div class="preview">
      <strong>Current Proof:</strong> <a href="<?php echo $row['proof_document']; ?>" target="_blank">View Document</a>
    </div>
  <?php endif; ?>

  <button type="submit">Update</button>
</form>

</body>
</html>
