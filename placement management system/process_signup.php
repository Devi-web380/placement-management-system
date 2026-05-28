<?php
$host = "localhost";
$db =  "college_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$signup_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $student_id = $_POST['student_id'];
  $password = $_POST['password'];
  $confirm = $_POST['confirm_password'];
  $usertype = $_POST['usertype'];

  if ($password !== $confirm) {
    $signup_message = "❌ Passwords do not match.";
  } else {
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin (name, email, student_id, password_hash, usertype) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $name, $email, $student_id, $password_hash, $usertype);

    if ($stmt->execute()) {
      $signup_message = "✅ Signup successful!";
      session_start();
      $_SESSION['username']=$username;
      header("Location: studenthome.html"); //redirect to student home
      exit();
    } else {
      $signup_message = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
  }

  $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Signup Page</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #a57addff, #d25df0ff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .signup-container {
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      width: 400px;
      text-align: center;
    }
    .signup-container img {
      width: 100px;
      margin-bottom: 20px;
    }
    .signup-container h2 {
      margin-bottom: 20px;
      color: #333;
    }
    input[type="text"], input[type="email"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .usertype {
      margin: 10px 0;
      text-align: left;
    }
    .usertype label {
      margin-right: 15px;
    }
    .btn {
      width: 100%;
      padding: 10px;
      background: #28a745;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }
    .message {
      margin-top: 15px;
      font-weight: bold;
      color: #d9534f;
    }
  </style>
</head>
<body>
  <div class="signup-container">
    <h2>Signup</h2>
    <div class="link">
        Already have an account? <a href="process_login.php">Login here</a>
    </div>    
    <form method="POST">
      <input type="text" name="name" placeholder="Name" required>
      <input type="email" name="email" placeholder="Email" required>
      <input type="text" name="student_id" placeholder="Student ID" required>
      <input type="password" name="password" placeholder="Password" required>
      <input type="password" name="confirm_password" placeholder="Confirm Password" required>
      <div class="usertype">
        <label><input type="radio" name="usertype" value="Student" required> Student</label>
        <label><input type="radio" name="usertype" value="Staff"> Staff</label>
      </div>
      <button class="btn" type="submit">Register</button>
    </form>
    <?php if ($signup_message): ?>
      <div class="message"><?= $signup_message ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
