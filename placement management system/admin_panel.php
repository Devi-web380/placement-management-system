<?php
// Connect to database
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch student records
$sql = "SELECT * FROM student_info ORDER BY id DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title> STUDENT PROFILE </title>
  <style>
    body { font-family: Arial; background: #f9f9f9; padding: 20px; }
    h2 { text-align: center; color: #333; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; font-size: 14px; }
    th { background-color: #eee; }
    a.button {
      padding: 6px 12px;
      text-decoration: none;
      border-radius: 4px;
      color: white;
      font-weight: bold;
    }
    .edit { background-color: #4CAF50; }
    .edit:hover { background-color: #45a049; }
    .delete { background-color: #f44336; }
    .delete:hover { background-color: #d32f2f; }
  </style>
</head>
<body>

<h2> STUDENTS INFORMATION </h2>

<table>
  <tr>
    <th>Name</th>
    <th>Roll no</th>
    <th>Department</th>
    <th>year</th>
    <th>Mail ID</th>
    <th>Phone Number</th>
    <th>DOB</th>
    <th>Gender</th>
    <th>Address</th>
    <th>City</th>
    <th>Nationality</th>
    <th>Father Name</th>
    <th>Father phone number</th>
    <th>Mother Name</th>
    <th>Mother phone number</th>
    <th>School Name</th>
    <th>12th percentage</th>
    <th>College name</th>
    <th>CGPA</th>
    <th>Year of Graduation</th>
   </tr>

  <?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['name'] ?></td>
        <td><?= $row['roll_no'] ?></td>
        <td><?= $row['department'] ?></td>
        <td><?= $row['year'] ?></td>
        <td><?= $row['mail_id'] ?></td>
        <td><?= $row['phone_no'] ?></td>
        <td><?= $row['dob'] ?></td>
        <td><?= $row['gender'] ?></td>
        <td><?= $row['address'] ?></td>
        <td><?= $row['city'] ?></td>
        <td><?= $row['nationality'] ?></td>
        <td><?= $row['father_name'] ?></td>
        <td><?= $row['father_phone'] ?></td>
        <td><?= $row['mother_name'] ?></td>
        <td><?= $row['mother_phone'] ?></td>
        <td><?= $row['highschool_name'] ?></td>
        <td><?= $row['twelfth_percentage'] ?></td>
        <td><?= $row['college_name'] ?></td>
        <td><?= $row['cgpa'] ?></td>
        <td><?= $row['graduation_year'] ?></td>
        <td>
          <a class="button edit" href="edit_student.php?id=<?= $row['id'] ?>">Edit</a>

          <a class="button delete" href="delete_student.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="7">No records found.</td></tr>
  <?php endif; ?>

</table>

</body>
</html>
