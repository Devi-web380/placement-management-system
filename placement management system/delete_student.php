<?php
// Connect to the database
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Check if ID is passed and is numeric
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $id = $_GET['id'];

  // Prepare and execute delete query
  $stmt = $conn->prepare("DELETE FROM student_info WHERE id = ?");
  $stmt->bind_param("i", $id);
  $stmt->execute();

  // Optional: check if deletion was successful
  if ($stmt->affected_rows > 0) {
    // Record deleted
  } else {
    echo "No matching record found.";
  }

  $stmt->close();
}

// Close connection and redirect
$conn->close();
header("Location: admin_panel.php");
exit;
?>
