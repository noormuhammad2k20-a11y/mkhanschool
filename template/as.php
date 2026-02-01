<?php
include 'include/db.php';

$date = date("Y-m-d");

// All students
$students = $conn->query("SELECT id, student_name, phone FROM students");
while($s = $students->fetch_assoc()){
    $sid = $s['id'];
    $name = $s['student_name'];
    $phone = $s['phone'];

    $check = $conn->query("SELECT id FROM attendance WHERE student_id='$sid' AND date='$date'");
    if($check->num_rows == 0){
        $msg = "Dear Parent, $name was absent on $date.";
        sendSMS($phone,$msg);
    }
}
echo "Absent SMS sent!";
?>
