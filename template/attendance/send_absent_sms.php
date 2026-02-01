<?php
include '../include/db.php';
check_login();

$date = date('Y-m-d');
$school_start_time = "08:00:00"; // School start
$grace_period_minutes = 15;      // Grace period

$current_time = date('H:i:s');
$grace_end_time = date('H:i:s', strtotime($school_start_time . " +$grace_period_minutes minutes"));

if($current_time >= $grace_end_time){
    $sql = "SELECT s.id, s.student_name, s.phone AS parent_mobile
            FROM students s
            LEFT JOIN attendance a ON s.id = a.student_id AND a.date = '$date'
            WHERE a.id IS NULL";

    $result = $conn->query($sql);

    if($result->num_rows > 0){
        while($row = $result->fetch_assoc()){
            $name = $row['student_name'];
            $mobile = $row['parent_mobile'];
            $msg = "Alert: $name aaj school mein absent hai.";
            sendSMS($mobile, $msg);
        }
        echo "Absent SMS sent for unmarked students.";
    } else {
        echo "No absent students or everyone marked present.";
    }
} else {
    echo "Grace period not over yet. SMS not sent.";
}
?>
