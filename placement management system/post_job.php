
<?php
session_start();
include 'db.php';

if(!isset($_SESSION['hr_id'])){
    header("Location: hr_login.php");
    exit();
}

if(isset($_POST['post_job'])){
    $title = $_POST['title'];
    $desc = $_POST['description'];
    $eligibility = $_POST['eligibility'];
    $salary = $_POST['salary'];
    $hr_id = $_SESSION['hr_id'];

    $query = "INSERT INTO jobs (hr_id, job_title, description, eligibility, salary)
              VALUES ('$hr_id', '$title', '$desc', '$eligibility', '$salary')";
    if(mysqli_query($conn, $query))
    {
    $success = "Job Posted Successfully!";
    }
    else{
        echo "Job Not Posted";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Job</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(120deg, #6dd5fa, #ffffff, #2980b9);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .form-box {
            background: #fff;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0px 5px 20px rgba(0,0,0,0.2);
            width: 450px;
        }
        .form-box h2 {
            margin-bottom: 20px;
            text-align: center;
            color: #2980b9;
        }
        .form-box input, .form-box textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 10px;
            border: 1px solid #ccc;
        }
        .form-box button {
            width: 100%;
            padding: 12px;
            background: #2980b9;
            border: none;
            border-radius: 10px;
            color: #fff;
            font-size: 16px;
            cursor: pointer;
        }
        .form-box button:hover {
            background: #2573a6;
        }
        .success {
            color: green;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Post a Job</h2>
        <?php if(!empty($success)) echo "<p class='success'>$success</p>"; ?>
        <form method="POST">
            <input type="text" name="title" placeholder="Job Title" required><br>
            <textarea name="description" placeholder="Job Description" required></textarea><br>
            <input type="text" name="eligibility" placeholder="Eligibility (e.g., CGPA > 7.0)" required><br>
            <input type="text" name="salary" placeholder="Salary Package" required><br>
            <button type="submit" name="post_job">Post Job</button>
        </form>
    </div>
</body>
</html>
