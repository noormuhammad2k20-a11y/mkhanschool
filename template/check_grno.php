<?php
include 'include/db.php';

if(isset($_POST['gr_no'])){
    $gr_no = trim($_POST['gr_no']);
    $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE gr_no=?");
    $stmt->bind_param("s",$gr_no);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if($count>0){
        echo json_encode(["exists"=>true,"message"=>"GR No. already registered!"]);
    } else {
        echo json_encode(["exists"=>false,"message"=>"GR No. available"]);
    }
}

// if(isset($_POST['student_name'])){
//     $name = trim($_POST['student_name']);
//     $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE student_name=?");
//     $stmt->bind_param("s",$name);
//     $stmt->execute();
//     $stmt->bind_result($count);
//     $stmt->fetch();
//     $stmt->close();

//     if($count>0){
//         echo json_encode(["exists"=>true,"message"=>"Student Name already registered!"]);
//     } else {
//         echo json_encode(["exists"=>false,"message"=>"Student Name available"]);
//     }
// }

// if(isset($_POST['father_name'])){
//     $name = trim($_POST['father_name']);
//     $stmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE father_name=?");
//     $stmt->bind_param("s",$name);
//     $stmt->execute();
//     $stmt->bind_result($count);
//     $stmt->fetch();
//     $stmt->close();

//     if($count>0){
//         echo json_encode(["exists"=>true,"message"=>"Father Name already registered!"]);
//     } else {
//         echo json_encode(["exists"=>false,"message"=>"Father Name available"]);
//     }
// }
?>
