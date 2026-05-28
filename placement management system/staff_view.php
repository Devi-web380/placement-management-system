<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if (isset($_POST['update'])) {
  $stmt = $conn->prepare("UPDATE internship_applications SET status=? WHERE id=?");
  $stmt->bind_param("si", $_POST['status'], $_POST['id']);
  $stmt->execute();
  $stmt->close();
}

$result = $conn->query("SELECT * FROM internship_applications ORDER BY applied_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Staff Module - Applications</title>
  <style>
    body {
      font-family: Arial;
      background: #f4f6f9;
      padding: 20px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }
    th, td {
      padding: 12px;
      border: 1px solid #ccc;
      text-align: left;
    }
    th {
      background: #2a5d84;
      color: white;
    }
    select, button {
      padding: 6px;
    }
  </style>
</head>
<body>
  <h2>Student Internship Applications</h2>
  <table>
    <tr>
      <th>Name</th><th>Roll No</th><th>Company</th><th>Status</th><th>Action</th>
    </tr>
    <?php while($row = $result->fetch_assoc()) { ?>
    <tr>
      <td><?= $row['name'] ?></td>
      <td><?= $row['roll_no'] ?></td>
      <td><?= $row['company_name'] ?></td>
      <td><?= $row['status'] ?></td>
      <td>
        <form method="POST">
          <input type="hidden" name="id" value="<?= $row['id'] ?>">
          <select name="status">
            <option value="Pending" <?= $row['status']=='Pending'?'selected':'' ?>>Pending</option>
            <option value="Selected" <?= $row['status']=='Selected'?'selected':'' ?>>Selected</option>
            <option value="Rejected" <?= $row['status']=='Rejected'?'selected':'' ?>>Rejected</option>
          </select>
          <button type="submit" name="update">Update</button>
        </form>
      </td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
