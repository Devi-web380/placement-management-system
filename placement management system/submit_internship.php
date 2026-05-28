<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $resume_name = $_FILES['resume']['name'];
    $resume_tmp = $_FILES['resume']['tmp_name'];
    $resume_path = "uploads/" . $resume_name;
    move_uploaded_file($resume_tmp, $resume_path);

    $stmt = $conn->prepare("INSERT INTO internship_applications 
        (name, roll_no, department, year, mail_id, phone_number, company_name, role, duration, location, skills, cgpa, resume) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssssssdss",
        $_POST['name'], $_POST['roll_no'], $_POST['department'], $_POST['year'],
        $_POST['mail_id'], $_POST['phone_number'], $_POST['company_name'], $_POST['role'],
        $_POST['duration'], $_POST['location'], $_POST['skills'], $_POST['cgpa'], $resume_path);

    $stmt->execute();
    echo "Application submitted successfully!";
}
?>
