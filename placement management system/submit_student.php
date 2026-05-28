<?php
$conn = new mysqli("localhost", "root", "", "college_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle image upload
$target_dir = "uploads/";
if (!is_dir($target_dir)) {
    mkdir($target_dir, 0777, true);
}

 {
    // Prepare and bind
    $stmt = $conn->prepare("INSERT INTO student_info (
        name, roll_no, department, year, mail_id, phone_no, dob, gender, address, city, nationality,
        father_name, father_phone, mother_name, mother_phone, highschool_name, twelfth_percentage,
        college_name, cgpa, graduation_year, student_image
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param("sssssssssssssssssssss",
        $_POST['name'], $_POST['roll_no'], $_POST['department'], $_POST['year'], $_POST['mail_id'],
        $_POST['phone_no'], $_POST['dob'], $_POST['gender'], $_POST['address'], $_POST['city'],
        $_POST['nationality'], $_POST['father_name'], $_POST['father_phone'], $_POST['mother_name'],
        $_POST['mother_phone'], $_POST['highschool_name'], $_POST['twelfth_percentage'],
        $_POST['college_name'], $_POST['cgpa'], $_POST['graduation_year'], $target_file
    );

    if ($stmt->execute()) {
        echo "<script>alert('Student information submitted successfully'); window.location.href='student_form.html';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
} 

$conn->close();
?>
