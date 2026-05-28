<?php
$conn = new mysqli("localhost", "root", "", "college_db");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Collect data
$student_id   = $conn->real_escape_string($_POST['student_id']);
$role         = $conn->real_escape_string($_POST['role']);
$package_lpa  = $conn->real_escape_string($_POST['package_lpa']);

// Handle file upload
$proof_path = "";
if (!empty($_FILES["proof_document"]["name"])) {
    $target_dir = "uploads/";
    $filename = time() . "_" . basename($_FILES["proof_document"]["name"]);
    $target_file = $target_dir . $filename;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    $allowed = ["pdf", "jpg", "jpeg", "png"];

    if (in_array($file_type, $allowed)) {
        if (move_uploaded_file($_FILES["proof_document"]["tmp_name"], $target_file)) {
            $proof_path = $target_file;
        } else {
            die("File upload failed.");
        }
    } else {
        die("Invalid file type.");
    }
}

// Build update query
$sql = "UPDATE placement_records SET 
        role = '$role', 
        package_lpa = '$package_lpa'";

if ($proof_path !== "") {
    $sql .= ", proof_document = '$proof_path'";
}

$sql .= " WHERE id = '$student_id'";

if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully.";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>
