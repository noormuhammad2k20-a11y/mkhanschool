<?php
// save_admission.php
include 'include/db.php';
check_login(); // Protect this page

header('Content-Type: application/json'); // Response in JSON format

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Sanitize and validate inputs
    $gr_no = trim($_POST['gr_no']);
    $student_name = trim($_POST['student_name']);
    $father_name = trim($_POST['father_name']);
    $dob = trim($_POST['dob']);
    $gender = trim($_POST['gender']);
    $class_admitted = trim($_POST['class_admitted']);
    $current_class = trim($_POST['current_class']);
    $current_school = trim($_POST['current_school']); // 👈 new field
    $admission_date = trim($_POST['admission_date']);
    $previous_school = trim($_POST['previous_school']);
    $placeofbirth = trim($_POST['placeofbirth']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    $religion = trim($_POST['religion']);
    $caste = trim($_POST['caste']);
    $status = trim($_POST['status']);


    // Check for duplicate GR No.
    $check_gr = $conn->prepare("SELECT COUNT(*) FROM students WHERE gr_no = ?");
    $check_gr->bind_param("s", $gr_no);
    $check_gr->execute();
    $check_gr->bind_result($gr_count);
    $check_gr->fetch();
    $check_gr->close();

    if ($gr_count > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            'status' => 'error',
            'message' => 'Alert! The GR No. you entered already exists.',
            'field' => 'grNo'
        ]);
        exit();
    }

    // Check for duplicate Student Name + Father's Name combination
    $check_name_father = $conn->prepare("SELECT COUNT(*) FROM students WHERE student_name = ? AND father_name = ?");
    $check_name_father->bind_param("ss", $student_name, $father_name);
    $check_name_father->execute();
    $check_name_father->bind_result($name_father_count);
    $check_name_father->fetch();
    $check_name_father->close();

    if ($name_father_count > 0) {
        http_response_code(409); // Conflict
        echo json_encode([
            'status' => 'error',
            'message' => 'Alert! A student with the same name and father\'s name already exists.',
            'field' => 'studentName'
        ]);
        exit();
    }

    // Handle photo upload
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $ext = pathinfo($_FILES['photo']['name'], PATHINFO_EXTENSION);
        $photo = 'uploads/' . uniqid() . '.' . $ext;
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    // ============================
    // Generate exam_roll dynamically (sequential with prefix EX and 3 digits)
    $last_roll = $conn->query("SELECT exam_roll FROM students ORDER BY id DESC LIMIT 1")->fetch_assoc();
    $last_roll_no = $last_roll['exam_roll'] ?? 0;

    // Agar last_roll_exists nahi hai ya prefix EX ke saath hai to number extract karein
    if ($last_roll_no) {
        $last_number = (int) preg_replace('/[^0-9]/', '', $last_roll_no);
    } else {
        $last_number = 0;
    }

    $exam_roll = 'EX' . str_pad($last_number + 1, 3, '0', STR_PAD_LEFT);
    // ============================

    // Insert student record with current_school and exam_roll
    $stmt = $conn->prepare("INSERT INTO students 
(gr_no, student_name, father_name, dob, gender, class_admitted, current_class, admission_date, previous_school, placeofbirth, address, phone, religion, caste, current_school, photo, status, exam_roll) 
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");

    $stmt->bind_param(
        "ssssssssssssssssss",
        $gr_no,
        $student_name,
        $father_name,
        $dob,
        $gender,
        $class_admitted,
        $current_class,
        $admission_date,
        $previous_school,
        $placeofbirth,
        $address,
        $phone,
        $religion,
        $caste,
        $current_school,
        $photo,
        $status,
        $exam_roll
    );

    if ($stmt->execute()) {
        echo json_encode([
            'status' => 'success',
            'message' => 'Student admission saved successfully!',
            'exam_roll' => $exam_roll // Return new exam_roll
        ]);
    } else {
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to save data! ' . $stmt->error
        ]);
    }

    $stmt->close();
}
?>
