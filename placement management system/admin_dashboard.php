<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: admin_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Admin Dashboard</title>
  <style>
    body { font-family: Arial; background: #dfe9f3; text-align: center; padding: 50px; }
    h1 { color: navy; }
    a { text-decoration: none; color: red; font-weight: bold; }
  </style>
</head>
<body>
  <h1>Welcome, <?php echo $_SESSION['admin']; ?>!</h1>
  
</body>
</html>
