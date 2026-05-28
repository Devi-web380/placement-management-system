<?php
$conn = new mysqli("localhost", "root", "", "campus placement");
$result = $conn->query("SELECT * FROM placement_records");
?> 
</html>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Placement Records</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
      padding: 20px;
      background: linear-gradient(to right, #e0f7fa, #fce4ec);
      color: #333;
    }
  label {display:block; margin-top:10px; font-weight:bold;}
  input, select, textarea {
      width: 100%;
      padding: 8px;
      margin-top:4px;
      box-sizing: border-box;
  }
  button {margin-top:15px; padding:10px 15px;}

    h1, h2 {
      text-align: center;
      color: #2c3e50;
    }

    .section {
      background: #ffffff;
      padding: 25px;
      margin: 30px auto;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
      max-width: 950px;
    }

    ul {
      margin-left: 20px;
    }

    .highlight {
      font-weight: bold;
      color: #e91e63;
    }

    .placement-card {
      text-align: center;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      padding: 20px;
      margin: 30px auto;
      background: #f9fbe7;
      max-width: 600px;
      box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }

    .placement-card img {
      width: 120px;
      height: 120px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 15px;
      border: 3px solid #4db6ac;
    }

    .placement-card p {
      margin: 6px 0;
      font-size: 16px;
    }

    .contact {
      text-align: center;
      font-size: 15px;
      margin-top: 30px;
    }

    .contact p {
      margin: 6px 0;
    }

    footer {
      text-align: center;
      padding: 20px;
      background: #2c3e50;
      color: #fff;
      margin-top: 40px;
      border-radius: 8px;
    }
  </style>
</head>
<body>

  <h1>PLACEMENT RECORDS</h1>

  <div class="section">
    <p>
      Our college has consistently achieved strong placement results, with leading companies visiting the campus every year. 
      Students from different departments have been placed in reputed organizations with competitive salary packages. 
      The Placement Records section highlights the year-wise achievements and success story of our students.
    </p>
  </div>

  <div class="section">
    <h2>Recent Placements</h2>
    <p>
      In the past academic year, students were successfully placed in <span class="highlight">IT, Finance, and Core Companies</span>. 
      Many students received multiple offers, reflecting the quality of training and guidance provided. 
      The records also include details of top recruiters and the highest packages offered.
    </p>
  </div>

  <div class="section">
    <h2>Alumni Success</h2>
    <p>
      The Placement Record not only shows student achievements but also serves as an inspiration for upcoming batches. 
      Alumni working in top positions across industries are a testimony to the effectiveness of our Placement Training Programs.
    </p>
  </div>

  <div class="section">
    <h2>Our Highlights</h2>
    <ul>
      <li> Internship opportunities</li>
      <li>️ Soft skill training</li>
      <li> Mock interviews to ensure students are industry-ready</li>
      <li> Support for pursuing higher studies</li>
      <li>️ Guidance to join government sectors</li>
    </ul>
  </div>

  <div class="section">
    <h2>Eligibility Criteria for Placement</h2>
    <ul>
      <li><strong>Minimum Academic Performance:</strong> 60% with no active backlogs.</li>
      <li><strong>Attendance Requirement:</strong> Minimum 75% in classes and training.</li>
      <li><strong>No Arrears:</strong> All arrears must be cleared before placement drives.</li>
      <li><strong>Skill Readiness:</strong> Completion of training, GDs, and internships.</li>
      <li><strong>Disciplinary Standards:</strong> Good behavior record required.</li>
      <li><strong>Multiple Offer Policy:</strong> Subject to college placement rules.</li>
    </ul>
  </div>

  <div class="section">
    <h2>Our Placement Records</h2>
<form action="insert_placement.php" method="post">
  <label for="studentName">Student Name</label>
  <input type="text" id="studentName" name="student_name" required>

  <label for="company">Company</label>
  <input type="text" id="company" name="company" required>

  <label for="role">Role / Designation</label>
  <input type="text" id="role" name="role" required>

  <label for="package">Package (LPA)</label>
  <input type="number" step="0.1" id="package" name="package_lpa" required>

  <label for="year">Year of Placement</label>
  <select id="year" name="year" required>
    <option value="">Select Year</option>
    <option>2023</option>
    <option>2024</option>
    <option>2025</option>
  </select>

  <label for="remarks">Remarks</label>
  <textarea id="remarks" name="remarks" rows="4"></textarea>

  <button type="submit">Submit</button>
</form>
 
  <div class="section contact">
    <h2>Placement Office</h2>
    <p>Career Development Centre</p>
    <p>Sri Paramakalyani College</p>
    <p>Alwarkurich - 627 412</p>
    <p><strong>Mobile:</strong> 123456789</p>
    <p>(For placement related queries only)</p>
    <p><strong>Email:</strong> SPKCPlacement@gmail.com</p>
  </div>

  <footer>
    &copy; 2025 Sri Paramakalyani College | Designed by Guna
  </footer>

</body>
</html>
