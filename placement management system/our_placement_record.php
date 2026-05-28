<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Our Placement Records</title>
  <style>
    body { font-family: 'Segoe UI', sans-serif; margin: 30px; background-color: #f4f6f8; }
    h1, h2, h3 { color: #2c3e50; }
    .section { background: #fff; padding: 20px; margin-bottom: 30px; border-radius: 8px; box-shadow: 0 0 10px #ccc; }
    .record-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    .record-table th, .record-table td {
      border: 1px solid #ccc; padding: 10px; text-align: left;
    }
    .record-table th { background-color: #ecf0f1; }
    .highlight { background-color: #dff9fb; }
  </style>
</head>
<body>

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
      The Placement Records section highlights the year-wise achievements and success story of our students.The placement 
      records section highlights the year_wise achievements, including the highest average and lowest salary packages.
      The number of students placed and the list of prominent recruiters, companies like Infosys ,TCS ,Wipro, Accenture,
       cognizant and other reputed organizations ahve offered multiple job opportunities to students.
    </p>
  </div>

  <div class="section">
    <h2>Recent Placements</h2>
    <p>
      In the past academic year, students were successfully placed in IT, Finance, and Core Companies 
      Many students received multiple offers, reflecting the quality of training and guidance provided. 
      The records also include details of top recruiters and the highest packages offered.students from all 
      Departments have secured placements reputed national and multinational campanies, reflecting the quality 
      of education and training provided.The placement cell regularly conducts pre-placement training programs,
      including apptitude test, Group Discussion,Mock Interviews, Resume Building session and softskill workshops.
    </p>
  </div>

  <div class="section">
    <h2>Alumni Success</h2>
    <p>
      The Placement Record not only shows student achievements but also serves as an inspiration for upcoming batches. 
      Alumni working in top positions across industries are a testimony to the effectiveness of our Placement Training 
      Programs. Over the years, students have received competative salary packages, with some securing offers in leading
      IT companies, core Industries, financial institutions, startups and emerging tech firms. Mnay students have also 
      been selected for internship opportunitues, which later convert into full time jobs. In addition to on campus drive 
      Our students have also excelled in off campus recruiitments and competative exams, further showcasing their talent 
      and potential. The success stories of our alumini serve as an Inspiration, Motivating future batches to aim higher
      and achieve great Milestones.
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

</body>
</html>

    <?php
  $conn = new mysqli("localhost", "root", "", "college_db");
  if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

  $result = $conn->query("SELECT * FROM placement_records ORDER BY id DESC");

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    echo "<div class='record-box'>
            <h2><center><strong>{$row['student_name']}<center></strong></h2>
            <p><center><strong><span class='label'>Roll No:</span> {$row['id']}</p></strong></center>
            <p><center><strong><span class='label'>Department:</span> CSE</p></strong></center>
            <p><center><strong><span class='label'>Batch:</span> {$row['year']}</p/></strong></center>
            <p><center><strong><span class='label'>Company:</span> {$row['company']}</p></strong></center>
            <p><center><strong><span class='label'>Role:</span> {$row['role']}</p></strong></center>
            <p><center><strong><span class='label'>Package:</span> {$row['package_lpa']} LPA</p></strong></center>  
          </div>";
  }
} else {
  echo "<p style='text-align:center;'>No placement records found.</p>";
}

$conn->close();
?>

</body>
</html>
   <div class="section contact">
    <h2>Placement Office</h2>
    <p>Career Development Centre</p>
    <p>Sri Paramakalyani College</p>
    <p>Alwarkurich - 627 412</p>
    <p><strong>Mobile:</strong> 123456789</p>
    <p>(For placement related queries only)</p>
    <p><strong>Email:</strong> SPKCPlacement@gmail.com</p>
   </div>
  </div>
  <footer>
    &copy; 2025 Sri Paramakalyani College, Alwarkurichi - 627 412
  </footer>


</body>
</html>
