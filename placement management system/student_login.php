<?php
session_start();
$conn = new mysqli("localhost", "root", "", "college_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $conn->real_escape_string($_POST['email']);
    $password = $conn->real_escape_string($_POST['password']);

    $sql = "SELECT id FROM users WHERE email = '$email' AND password = '$password'";
    $result = $conn->query($sql);

    if ($result && $result->num_rows == 1) {
        $row = $result->fetch_assoc();
        $_SESSION['student_id'] = $row['id'];
        header("Location: student_edit.php");
        exit();
    } else {
        echo "Invalid login.";
    }
}
?>
