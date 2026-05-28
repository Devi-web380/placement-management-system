<?php
session_start();

$err = "";
// Keep username value so the user doesn't have to retype on error
$enteredUsername = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Use null coalescing in case fields are missing
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $enteredUsername = $username;

    // Hardcoded credentials (for demo only). In production store hashed passwords.
    $adminUser = "admin";
    $adminPass = "admin123";

    // Strict comparison
    if ($username === $adminUser && $password === $adminPass) {
        // set session and redirect
        $_SESSION['admin'] = $username;
        header("Location: admin_dashboard.php");
        exit();
    } else {
        $err = "Invalid login! Please try again.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-box {
            background: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0px 4px 15px rgba(0,0,0,0.2);
            text-align: center;
            width: 320px;
        }
        .login-box h2 {
            margin-bottom: 12px;
            color: #333;
        }
        .login-box input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 6px;
            outline: none;
            font-size: 14px;
        }
        .login-box input:focus {
            border-color: #4facfe;
            box-shadow: 0 0 5px rgba(79,172,254,0.5);
        }
        .login-box button {
            background: #4facfe;
            color: white;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }
        .login-box button:hover {
            background: #00c6ff;
        }
        .error {
            color: #b00020;
            margin-bottom: 8px;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Admin Login</h2>

        <?php if (!empty($err)): ?>
            <div class="error"><?php echo htmlspecialchars($err); ?></div>
        <?php endif; ?>


    <!-- action posts to the same PHP file so the top PHP processes the login -->
        <form method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
            <input type="text" name="username" placeholder="Username" required autofocus
                   value="<?php echo htmlspecialchars($enteredUsername); ?>">
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
    </div>
</body>
</html>

       