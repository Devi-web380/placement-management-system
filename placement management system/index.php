<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
  <title>News Manager</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f2f2f2;
      padding: 20px;
    }
    .container {
      background: #fff;
      padding: 20px;
      max-width: 600px;
      margin: auto;
      border-radius: 8px;
      box-shadow: 0 0 10px #ccc;
    }
    h2 {
      text-align: right;
      color: #333;
    }
    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }
    input, textarea {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    .buttons {
      margin-top: 20px;
      display: flex;
      justify-content: space-between;
    }
    button {
      padding: 10px 20px;
      border: none;
      border-radius: 4px;
      color: white;
      cursor: pointer;
    }
    .submit { background-color: #4CAF50; }
    .update { background-color: #2196F3; }
    .delete { background-color: #f44336; }
  </style>
</head>
<body>
  <div class="container">
    <h2><center>ADD NEWS</center></h2>
    <form method="POST">
      <label for="title">TITLE</label>
      <input type="text" name="title" required>

      <label for="details">DETAILS</label>
      <textarea name="details" rows="4" required></textarea>

      <label for="datetime">DATE & TIME</label>
      <input type="datetime-local" name="datetime" required>

      <label for="place">PLACE</label>
      <input type="text" name="place" required>

      <div class="buttons">
        <button type="submit" name="update" class="update">UPDATE</button>
        <button type="submit" name="submit" class="submit">SUBMIT</button>
      </div>
    </form>
  </div>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  $title = $_POST['title'];
  $details = $_POST['details'];
  $datetime = $_POST['datetime'];
  $place = $_POST['place'];

  if (isset($_POST['submit'])) {
    $sql = "INSERT INTO news (title, details, datetime, place) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $title, $details, $datetime, $place);
    $stmt->execute();
    echo "<p style='text-align:center;color:green;'>News submitted successfully!</p>";
  }

  if (isset($_POST['update'])) {
    $sql = "UPDATE news SET details=?, datetime=?, place=? WHERE title=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssss", $details, $datetime, $place, $title);
    $stmt->execute();
    echo "<p style='text-align:center;color:blue;'>News updated successfully!</p>";
  }

  if (isset($_POST['delete'])) {
    $sql = "DELETE FROM news WHERE title=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $title);
    $stmt->execute();
    echo "<p style='text-align:center;color:red;'>News deleted successfully!</p>";
  }
}
?>
</body>
</html>
