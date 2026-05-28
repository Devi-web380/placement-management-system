<?php
session_start();
if (!isset($_SESSION['hr_loggedin'])) {
    header("Location: hr_login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>HR Dashboard</title>
    <style>
        body { font-family: Arial, sans-serif; background: #e9f7ef; padding: 20px; }
        h1 { color: #2e8b57; }
        a { text-decoration: none; color: red; }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $_SESSION['hr_username']; ?> </h1>
    <p>This is the HR Dashboard.</p>
    <a href="post_job.php">Post Jobs</a><br>
    <a href="logout.php">Logout</a>
</body>
</html>
