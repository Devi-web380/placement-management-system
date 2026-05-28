<?php
$host = "localhost";
$db   = "college_db";
$user = "root";
$pass = "";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$login_message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $username = $_POST['username'];
  $password = $_POST['password'];

  $stmt = $conn->prepare("SELECT password_hash FROM admin WHERE email = ? OR student_id = ?");
  $stmt->bind_param("ss", $username, $username);
  $stmt->execute();
  $stmt->store_result();

  if ($stmt->num_rows === 1) {
    $stmt->bind_result($hash);
    $stmt->fetch();

    if (password_verify($password, $hash)) {
      $login_message = "✅ Login successful!";
      session_start();
      $_SESSION['username']=$username;
     header("Location: studenthome.html"); //redirect to student home
      exit();
    } else {
      $login_message = "❌ Incorrect password.";
    }
  } else {
    $login_message = "❌ User not found.";
  }

  $stmt->close();
  $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Login Page</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #4fccfeff, #51ec9fff);
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .login-container {
      background: #fff;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
      text-align: center;
      width: 350px;
    }
    .login-container img {
      width: 100px;
      margin-bottom: 20px;
    }
    .login-container h2 {
      margin-bottom: 20px;
      color: #333;
    }
    input[type="text"], input[type="password"] {
      width: 100%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      width: 100%;
      padding: 10px;
      background: #007bff;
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
  <div class="login-container">
    <h2>Student Login</h2>
    <div class="link">
        Don't have an account? <a href="process_signup.php">Signup here</a>
    </div>    
    <form method="POST">
      <input type="text" name="username" placeholder="Email or Student ID" required>
      <input type="password" name="password" placeholder="Password" required>
      <button class="btn" type="submit">Login</button>
    </form>
    <?php if ($login_message): ?>
      <div class="message"><?= $login_message ?></div>
    <?php endif; ?>
  </div>
</body>
</html>
