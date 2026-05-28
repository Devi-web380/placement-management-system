<?php
require_once 'db_connect.php';
$message = "";
$edit = false;
$user = [
  "name" => "", "email" => "", "loginid" => "", "mobile" => "",
  "usertype" => "", "department" => "", "year" => "",
  "address" => "", "gender" => ""
];

// Check if editing
if (isset($_GET['id'])) {
    $edit = true;
    $id = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM users WHERE id=$id");
    if ($res->num_rows > 0) $user = $res->fetch_assoc();
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $loginid    = trim($_POST['loginid']);
    $mobile     = trim($_POST['mobile']);
    $usertype   = $_POST['usertype'];
    $department = trim($_POST['department']);
    $year       = trim($_POST['year']);
    $address    = trim($_POST['address']);
    $gender     = $_POST['gender'];

    if ($edit) {
        $stmt = $conn->prepare("UPDATE users SET name=?, email=?, loginid=?, mobile=?, usertype=?, department=?, year=?, address=?, gender=? WHERE id=?");
        $stmt->bind_param("sssssssssi", $name,$email,$loginid,$mobile,$usertype,$department,$year,$address,$gender,$id);
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name,email,loginid,password,mobile,usertype,department,year,address,gender) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("ssssssssss", $name,$email,$loginid,$password,$mobile,$usertype,$department,$year,$address,$gender);
    }

    if ($stmt->execute()) $message = $edit ? "✔ User updated successfully!" : "✔ User added successfully!";
    else $message = "✘ Error: " . $stmt->error;

    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $edit ? "Edit User" : "Add User" ?></title>
<style>
body { font-family: Arial, sans-serif; background: #f4f6f9; display: flex; justify-content: center; align-items: center; min-height: 100vh; }
.form-container { background: #fff; padding: 30px 40px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.15); width: 350px; }
h2 { text-align: center; margin-bottom: 20px; color: #333; }
.msg { text-align:center; color: green; font-weight: bold; margin-bottom: 15px; }
.form-group { margin-bottom: 15px; }
.form-group label { display:block; margin-bottom: 6px; font-weight:bold; color:#444; }
.form-group input[type="text"], .form-group input[type="email"], .form-group input[type="password"] { width: 100%; padding: 8px 10px; border: 1px solid #ccc; border-radius: 5px; font-size: 14px; }
.radio-group { display: flex; gap: 15px; margin-top: 5px; }
.submit-btn { display: block; width: 100%; padding: 10px; background: #4CAF50; color: #fff; border: none; border-radius: 5px; font-size: 16px; cursor: pointer; }
.submit-btn:hover { background: #45a049; }
</style>
</head>
<body>

<form class="form-container" method="POST" action="">
  <h2><?= $edit ? "Edit User" : "Add User" ?></h2>
  <?php if($message) echo "<div class='msg'>$message</div>"; ?>

  <div class="form-group">
    <label for="name">Name:</label>
    <input type="text" id="name" name="name" value="<?= htmlspecialchars($user['name']) ?>" required>
  </div>

  <div class="form-group">
    <label for="email">Email:</label>
    <input type="email" id="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required>
  </div>

  <div class="form-group">
    <label for="loginid">Login ID:</label>
    <input type="text" id="loginid" name="loginid" value="<?= htmlspecialchars($user['loginid']) ?>" required>
  </div>

  <?php if(!$edit): ?>
  <div class="form-group">
    <label for="password">Password:</label>
    <input type="password" id="password" name="password" required>
  </div>
  <?php endif; ?>

  <div class="form-group">
    <label for="mobile">Mobile:</label>
    <input type="text" id="mobile" name="mobile" value="<?= htmlspecialchars($user['mobile']) ?>" required>
  </div>

  <div class="form-group">
    <label>User Type:</label>
    <div class="radio-group">
      <label><input type="radio" name="usertype" value="student" <?= ($user['usertype']=='student')?'checked':'' ?> required> Student</label>
      <label><input type="radio" name="usertype" value="staff" <?= ($user['usertype']=='staff')?'checked':'' ?>> Placement Staff</label>
    </div>
  </div>

  <div class="form-group">
    <label for="department">Department:</label>
    <input type="text" id="department" name="department" value="<?= htmlspecialchars($user['department']) ?>">
  </div>

  <div class="form-group">
    <label for="year">Year:</label>
    <input type="text" id="year" name="year" value="<?= htmlspecialchars($user['year']) ?>">
  </div>

  <div class="form-group">
    <label for="address">Address:</label>
    <input type="text" id="address" name="address" value="<?= htmlspecialchars($user['address']) ?>">
  </div>

  <div class="form-group">
    <label>Gender:</label>
    <div class="radio-group">
      <label><input type="radio" name="gender" value="male" <?= ($user['gender']=='male')?'checked':'' ?> required> Male</label>
      <label><input type="radio" name="gender" value="female" <?= ($user['gender']=='female')?'checked':'' ?>> Female</label>
    </div>
  </div>

  <button type="submit" class="submit-btn"><?= $edit ? "Update" : "Submit" ?></button>
</form>

</body>
</html>
