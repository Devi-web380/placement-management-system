<?php
$conn = new mysqli("localhost", "root", "", "college_db");

$status = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $roll_no = $_POST['roll_no'];
  $stmt = $conn->prepare("SELECT name, company_name, status FROM internship_applications WHERE roll_no = ?");
  $stmt->bind_param("s", $roll_no);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $status = "<strong>Name:</strong> {$row['name']}<br>
               <strong>Company:</strong> {$row['company_name']}<br>
               <strong>Status:</strong> <span style='color:" . 
               ($row['status'] == 'Selected' ? 'green' : ($row['status'] == 'Rejected' ? 'red' : 'orange')) . 
               "'>{$row['status']}</span>";
  } else {
    $status = "<span style='color:red;'>No application found for this Roll Number.</span>";
  }

  $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Check Internship Status</title>
  <style>
    body {
      background: linear-gradient(to right, #2a5d84, #6fb1fc);
      font-family: Arial, sans-serif;
      padding: 40px;
      color: #fff;
    }
    .status-box {
      background: #fff;
      color: #333;
      padding: 30px;
      border-radius: 10px;
      max-width: 500px;
      margin: auto;
      text-align: center;
    }
    input {
      width: 80%;
      padding: 10px;
      margin: 10px 0;
      border-radius: 6px;
      border: 1px solid #ccc;
    }
    button {
      background: #2a5d84;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    button:hover {
      background: #1a3d59;
    }
    .result {
      margin-top: 20px;
      font-size: 16px;
    }
  </style>
</head>
<body>
  <div class="status-box">
    <h2>Check Your Internship Application Status</h2>
    <form method="POST">
      <input type="text" name="roll_no" placeholder="Enter your Roll Number" required>
      <br>
      <button type="submit">Check Status</button>
    </form>
    <div class="result"><?= $status ?></div>
  </div>
</body>
</html>
