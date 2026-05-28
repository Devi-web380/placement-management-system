<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>View News</title>
  <style>
    body { font-family: Arial; background: #f9f9f9; padding: 20px; }
    .news-box {
      background: #fff;
      padding: 15px;
      margin-bottom: 15px;
      border-left: 5px solid #4CAF50;
      box-shadow: 0 0 5px #ccc;
    }
    .news-box h3 { margin: 0; color: #333; }
    .news-box p { margin: 5px 0; }
    .news-box small { color: #777; }
  </style>
</head>
<body>
  <h2>All News Entries</h2>
  <?php
    $result = $conn->query("SELECT * FROM news ORDER BY datetime DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<div class='news-box'>
              <h3>{$row['title']}</h3>
              <p>{$row['details']}</p>
              <small>{$row['datetime']} | {$row['place']}</small>
            </div>";
    }
  ?>
</body>
</html>
