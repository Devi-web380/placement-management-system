<?php
require_once 'db_connect.php';
$result = $conn->query("SELECT * FROM users");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Users</title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 20px; }
h2 { text-align: center; color: #333; margin-bottom: 20px; }
table { border-collapse: collapse; width: 100%; background: #fff; box-shadow: 0 0 10px rgba(0,0,0,0.15); }
th, td { border: 1px solid #ccc; padding: 10px 12px; text-align: left; font-size: 14px; }
th { background: #4CAF50; color: white; }
tr:nth-child(even) { background: #f9f9f9; }
tr:hover { background: #f1f1f1; }
.btn { display: inline-block; padding: 5px 10px; background: #2196F3; color: white; text-decoration: none; border-radius: 4px; font-size: 12px; }
.btn-danger { background: #f44336; }
</style>
</head>
<body>

<h2>Registered Users</h2>

<table>
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Login ID</th>
    <th>Mobile</th>
    <th>User Type</th>
    <th>Department</th>
    <th>Year</th>
    <th>Address</th>
    <th>Gender</th>
    <th>Actions</th>
  </tr>

  <?php if ($result->num_rows > 0): ?>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['id'] ?></td>
        <td><?= htmlspecialchars($row['name']) ?></td>
        <td><?= htmlspecialchars($row['email']) ?></td>
        <td><?= htmlspecialchars($row['loginid']) ?></td>
        <td><?= htmlspecialchars($row['mobile']) ?></td>
        <td><?= htmlspecialchars($row['usertype']) ?></td>
        <td><?= htmlspecialchars($row['department']) ?></td>
        <td><?= htmlspecialchars($row['year']) ?></td>
        <td><?= htmlspecialchars($row['address']) ?></td>
        <td><?= htmlspecialchars($row['gender']) ?></td>
        <td>
          <a class="btn" href="add_user.php?id=<?= $row['id'] ?>">Edit</a>
          <a class="btn btn-danger" href="delete_user.php?id=<?= $row['id'] ?>" onclick="return confirm('Are you sure you want to delete this user?')">Delete</a>
        </td>
      </tr>
    <?php endwhile; ?>
  <?php else: ?>
    <tr><td colspan="11" style="text-align:center;">No users found.</td></tr>
  <?php endif; ?>
</table>

</body>
</html>
