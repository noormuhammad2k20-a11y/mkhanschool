<?php
include 'include/db.php';
$exam_roll = $_POST['exam_roll'] ?? '';
if(!$exam_roll) exit;

$stmt = $conn->prepare("SELECT student_name, current_class FROM students WHERE exam_roll=? LIMIT 1");
$stmt->bind_param("s", $exam_roll);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
echo json_encode($data ?: ['student_name'=>'Unknown','current_class'=>'N/A']);
