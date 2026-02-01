<?php
include '../include/db.php';
check_login();

if (isset($_POST['exam_roll'])) {
    $exam_roll = trim($_POST['exam_roll']);

    // Insert attendance directly using exam_roll
    $stmt = $conn->prepare("
        INSERT IGNORE INTO attendance (student_id, date, time, status)
        SELECT id, CURDATE(), CURTIME(), 'Present'
        FROM students
        WHERE exam_roll = ?
    ");
    $stmt->bind_param("s", $exam_roll);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        echo "success";
    } else {
        echo "duplicate_or_error";
    }
}
?>
