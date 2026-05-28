 <?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM placements");

echo "<h2>Available Placements</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>Company</th><th>Location</th><th>Package</th><th>Orientation</th><th>Date</th><th>Time</th><th>Place</th><th>Department</th><th>Action</th></tr>";

while ($row = $result->fetch_assoc()) {
  echo "<tr>
          <td>{$row['company_name']}</td>
          <td>{$row['job_location']}</td>
          <td>{$row['package']}</td>
          <td>{$row['orientation']}</td>
          <td>{$row['date']}</td>
          <td>{$row['time']}</td>
          <td>{$row['place']}</td>
          <td>{$row['department']}</td>
          <td><a class='apply-btn' href='apply.php?id={$row['id']}'>Apply</a></td>
        </tr>";
}
echo "</table>";
$conn->close();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Available Placements</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f0f4f8;
      margin: 0;
      padding: 20px;
    }

    .container {
      max-width: 1000px;
      margin: auto;
      background: #ffffff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #2c3e50;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
    }

    th, td {
      padding: 12px 15px;
      text-align: center;
    }

    th {
      background-color: #3498db;
      color: white;
    }

    tr:nth-child(even) {
      background-color: #ecf0f1;
    }

    tr:hover {
      background-color: #d6eaf8;
    }

    a.apply-btn {
      background-color: #2ecc71;
      color: white;
      padding: 8px 12px;
      text-decoration: none;
      border-radius: 5px;
      font-weight: bold;
    }

    a.apply-btn:hover {
      background-color: #27ae60;
    }
  </style>
</head>
<body>
</body>
</html>
