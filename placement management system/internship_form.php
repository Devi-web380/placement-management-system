<!DOCTYPE html>
<html>
<head>
  <title>Internship Form</title>
  <style>
    body {
      font-family: Arial;
      background: linear-gradient(135deg, #3deec8ff, #b38fecff);
      padding: 20px;
    }
    form {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      max-width: 600px;
      margin: auto;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
    }
    input, textarea {
      width: 100%;
      padding: 10px;
      margin: 8px 0;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    button {
      background: #4CAF50;
      color: white;
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      cursor: pointer;
    }
    button:hover {
      background: #45a049;
    }
  </style>
</head>
<body>

<form action="submit_internship.php" method="POST" enctype="multipart/form-data">
  <h2><center>INTERNSHIP FORM</center></h2>
  <input type="text" name="name" placeholder="Name" required>
  <input type="text" name="roll_no" placeholder="Roll No" required>
  <input type="text" name="department" placeholder="Department" required>
  <input type="text" name="year" placeholder="Year" required>
  <input type="email" name="mail_id" placeholder="Mail ID" required>
  <input type="text" name="phone_number" placeholder="Phone Number" required>
  <input type="text" name="company_name" placeholder="Company Name" required>
  <input type="text" name="role" placeholder="Role" required>
  <input type="text" name="duration" placeholder="Duration" required>
  <input type="text" name="location" placeholder="Location" required>
  <textarea name="skills" placeholder="Skills" required></textarea>
  <input type="number" step="0.01" name="cgpa" placeholder="CGPA" required>
  <input type="file" name="resume" required>
  <button type="submit">SUBMIT</button>
</form>

</body>
</html>
