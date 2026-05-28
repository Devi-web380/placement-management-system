<?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$placement_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$company_name = "";

if ($placement_id > 0) {
  $query = $conn->prepare("SELECT company_name FROM placements WHERE id = ?");
  $query->bind_param("i", $placement_id);
  $query->execute();
  $result = $query->get_result();
  if ($row = $result->fetch_assoc()) {
    $company_name = $row['company_name'];
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Apply Placement</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      padding: 20px;
    }

    .form-box {
      max-width: 700px;
      margin: auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 25px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, textarea {
      width: 100%;
      padding: 10px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }

    input[type="file"]{
        padding: 8px;
        background-color:#f9f9f9;
        border: 1px solid #ccc;
        border-radius: 5px;
    }
    button {
      margin-top: 20px;
      padding: 10px 20px;
      background-color: #3498db;
      color: white;
      border: none;
      border-radius: 5px;
      cursor: pointer;
    }

    button:hover {
      background-color: #2980b9;
    }
  </style>
</head>
<body>
  <div class="form-box">
    <h2>Apply for <?php echo htmlspecialchars($company_name); ?></h2>
    <form action="submit_application.php" method="POST">
      <input type="hidden" name="placement_id" value="<?php echo $placement_id; ?>">
      <input type="hidden" name="company_name" value="<?php echo htmlspecialchars($company_name); ?>">

      <label>Student ID</label>
      <input type="text" name="student_id" required>

      <label>Student Name</label>
      <input type="text" name="student_name" required>

      <label>Department</label>
      <input type="text" name="department" required>

      <label>Email ID</label>
      <input type="text" name="Email_id" required>

      <label>Phone No</label>
      <input type="text" name="phone_no" required>

      <label>Skills</label>
      <textarea name="skills" rows="3" required></textarea>

      <label>CGPA</label>
      <input type="text" name="cgpa" required>

      <form action="submit_application.php" method="POST" enctype="multipart/form-data">

      <label>Resume</label>
      <input type="file" name="resume_file" accept=".pdf,.doc,.docx"required>
      
      <button type="submit">SUBMIT</button>
    </form>
  </div>
</body>
</html>
