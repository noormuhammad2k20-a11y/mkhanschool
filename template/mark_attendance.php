<?php
include 'include/db.php';
check_login();
if(!isset($_POST['exam_roll'])) exit;

$exam_roll = trim($_POST['exam_roll']);

// Fetch student
$stmt = $conn->prepare("SELECT id, student_name FROM students WHERE exam_roll=? LIMIT 1");
$stmt->bind_param("s", $exam_roll);

$stmt->execute();
$res=$stmt->get_result();
if($res->num_rows==0){
    echo json_encode(["status"=>"not_found","name"=>$exam_roll]);
    exit;
}
$student=$res->fetch_assoc();
$student_id=$student['id'];
$name=$student['student_name'];

// Check duplicate
$stmt2=$conn->prepare("SELECT id FROM attendance WHERE student_id=? AND date=CURDATE()");
$stmt2->bind_param("i",$student_id);
$stmt2->execute();
$res2=$stmt2->get_result();
if($res2->num_rows>0){
    echo json_encode(["status"=>"already_marked","name"=>$name]);
    exit;
}

// Insert attendance
$stmt3=$conn->prepare("INSERT INTO attendance(student_id,date,time,status) VALUES(?,CURDATE(),CURTIME(),'Present')");
$stmt3->bind_param("i",$student_id);
if($stmt3->execute()){
    echo json_encode(["status"=>"success","name"=>$name]);
}else{
    echo json_encode(["status"=>"error","name"=>$name]);
}
?>
