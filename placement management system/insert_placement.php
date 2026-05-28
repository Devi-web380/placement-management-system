 <?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Collect input
$student_id   = $conn->real_escape_string($_POST['student_id']);
$student_name = $conn->real_escape_string($_POST['student_name']);
$company      = $conn->real_escape_string($_POST['company']);
$role         = $conn->real_escape_string($_POST['role']);
$package_lpa  = $conn->real_escape_string($_POST['package_lpa']);
$year         = $conn->real_escape_string($_POST['year']);

// Handle file upload
$proof_document = '';
if (!empty($_FILES['proof_document']['name'])) {
    $target_dir = "uploads/";
    $filename = time() . "_" . basename($_FILES["proof_document"]["name"]);
    $target_file = $target_dir . $filename;

    if (move_uploaded_file($_FILES["proof_document"]["tmp_name"], $target_file)) {
        $proof_document = $filename;
    }

}

// Insert query
$sql = "INSERT INTO placement_records 
        (student_id, student_name, company, role, package_lpa, year, proof_document)
        VALUES ('$student_id', '$student_name', '$company', '$role', '$package_lpa', '$year', '$proof_document')";

if ($conn->query($sql) === TRUE) {
    echo "Placement record saved successfully.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
