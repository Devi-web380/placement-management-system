<?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch student data by ID
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = $_GET['id'];
  $stmt = $conn->prepare("SELECT * FROM student_info WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();
  $result = $stmt->get_result();
  $student = $result->fetch_assoc();
  $stmt->close();
} else {
  echo "Invalid ID.";
  exit;
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Edit Student</title>
  <style>
    body { font-family: Arial; background: #f2f2f2; padding: 20px; }
    form { background: #fff; padding: 20px; border-radius: 8px; max-width: 800px; margin: auto; }
    h2 { text-align: center; color: #333; }
    label { display: block; margin-top: 10px; font-weight: bold; }
    input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; border: 1px solid #ccc; border-radius: 4px; }
    button { margin-top: 20px; padding: 10px 20px; background: #2196F3; color: white; border: none; border-radius: 4px; cursor: pointer; }
    button:hover { background: #0b7dda; }
  </style>
</head>
<body>

<form action="update_student.php" method="POST">
  <h2>Edit Student Information</h2>
  <input type="hidden" name="id" value="<?= $student['id'] ?>">

  <label>Name</label><input name="name" value="<?= $student['name'] ?>" >
  <label>Roll no</label><input name="roll_no" value="<?= $student['roll_no'] ?>"  required>
  <label>Department</label><input name="department" value="<?= $student['department'] ?>">
  <label>year</label><input name="year" value="<?= $student['year'] ?>" required>
  <label>Mail id</label><input name="mail_id" value="<?= $student['mail_id'] ?>"  required>
  <label>Phone number</label><input name="phone_no" value="<?= $student['phone_no'] ?>">
  <label>DOB</label><input name="dob" value="<?= $student['dob'] ?>">
  <label>Gender</label>
  <select name="gender">
    <option value="Male" <?= $student['gender'] == 'Male' ? 'selected' : '' ?>>Male</option>
    <option value="Female" <?= $student['gender'] == 'Female' ? 'selected' : '' ?>>Female</option>
  </select>
  <label>Address</label><input name="address" value="<?= $student['address'] ?>" required>
  <label>City</label><input name="city" value="<?= $student['city'] ?>">
  <label>Nationality</label><input name="nationality" value="<?= $student['nationality'] ?>">
  <label>Father Name</label><input name="father_name" value="<?= $student['father_name'] ?>" required>
  <label>Father phn no</label><input name="father_phone" value="<?= $student['father_phone'] ?>">
  <label>Mother Name</label><input name="mother_name" value="<?= $student['mother_name'] ?>">
  <label>Mother phn no</label><input name="mother_phone" value="<?= $student['mother_phone'] ?>">
  <label>school name</label><input name="highschool_name" value="<?= $student['highschool_name'] ?>" required>
  <label>12th percentage</label><input name="twelfth_percentage" value="<?= $student['twelfth_percentage'] ?>">
  <label>College Name</label><input name="college_name" value="<?= $student['college_name'] ?>">
  <label>CGPA</label><input name="cgpa" value="<?= $student['cgpa'] ?>" required>
  <label>Year of Graduation</label><input name="graduation_year" value="<?= $student['graduation_year'] ?>">

  <button type="submit">Update</button>
</form>

</body>
</html>
