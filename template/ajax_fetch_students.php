<?php
include 'include/db.php';

// Fetch all students
$students_all = mysqli_query($conn, "SELECT id, gr_no, student_name, gender, current_class FROM students ORDER BY current_class, student_name ASC");

// Prepare array for JSON
$data = [];
while($row = mysqli_fetch_assoc($students_all)) {
    $data[] = [
        'gr_no' => $row['gr_no'],
        'student_name' => $row['student_name'],
        'gender' => $row['gender'],
        'current_class' => $row['current_class']
    ];
}

// Return JSON
header('Content-Type: application/json');
echo json_encode([
    'success' => true,
    'students' => $data
]);
