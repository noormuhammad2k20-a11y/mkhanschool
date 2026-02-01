<?php
include "../include/db.php";

$student_id = $_GET['id'] ?? null;

// Agar ID na ho to pehla record fetch karein
if (!$student_id) {
    $row = $conn->query("SELECT id FROM students LIMIT 1")->fetch_assoc();
    $student_id = $row['id'] ?? 0;
}

// Student details fetch
$student = $conn->query("SELECT * FROM students WHERE id = $student_id")->fetch_assoc();

if (!$student) {
    die("❌ Student not found");
}

$school_name = "Government Boys Higher Secondary School Dhilyar";
$issue_date = date("d-m-Y");

// Use exam_roll as ID No
$student_id_no = $student['exam_roll'] ?? 'N/A';

$qr_data = json_encode([
    "name" => $student['student_name'],
    "studentId" => $student_id_no
]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student ID Card</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:Arial,sans-serif;background-color:#f0f0f0;display:flex;flex-direction:column;gap:30px;justify-content:center;align-items:center;min-height:100vh;padding:20px;}
.id-card{width:340px;height:215px;border-radius:10px;box-shadow:0 8px 20px rgba(0,0,0,0.15);overflow:hidden;position:relative;background:linear-gradient(135deg,#e8e8e8 0%,#d0d0d0 100%);}
.bottom-strip{position:absolute;bottom:0;width:100%;height:8px;background-color:navy;border-radius:0 0 10px 10px;}
@media print{
    body{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .id-card{box-shadow:none;}
    @page{size:landscape;margin:0;}
}
.header{position:relative;padding:10px;font-weight:bold;color:white;}
.card-content{display:flex;gap:12px;padding:12px;}
.left-section{display:flex;flex-direction:column;align-items:center;gap:10px;}
.left-section .photo{width:90px;height:120px;background-color:#ccc;border-radius:5px;overflow:hidden;}
.left-section .photo img{width:100%;height:100%;object-fit:cover;}
.right-section{flex:1;display:flex;flex-direction:column;justify-content:flex-end;padding-bottom:10px;}
.info-block{display:flex;flex-direction:column;gap:2px;}
.info-row{display:flex;justify-content:space-between;align-items:center;}
.info-label{font-size:10px;font-weight:bold;color:navy;text-transform:uppercase;}
.info-value{font-size:11px;color:#333;border-bottom:1px solid #ccc;flex:1;margin-left:5px;}
.university-badge{position:absolute;top:0;right:0;width:70px;height:90px;background-color:navy;clip-path: polygon(0 0, 100% 0, 100% 85%, 50% 100%, 0 85%);display:flex;align-items:center;justify-content:center;}
.university-badge img{width:75px;height:75px;object-fit:contain;}
.qr-placeholder{width:65px;height:65px;display:flex;justify-content:center;align-items:center;background-color:#fff;border:1px solid #ccc;margin-right:15px;}
</style>
</head>
<body>

<!-- FRONT CARD -->
<div class="id-card" id="idCardFront">
    <div class="header" style="background-color:navy;color:white;font-size:15px;line-height:1.3;">
        <?= $school_name ?>
        <div class="university-badge">
            <img src="../assets/images/done1.png" alt="School Logo">
        </div>
    </div>

    <div class="card-content">
        <div class="left-section">
            <div class="photo">
                <img src="../<?= $student['photo'] ?? 'uploads/default.png' ?>" alt="Student Photo">
            </div>
        </div>

        <div class="right-section">
            <div class="info-block">
                <div class="info-row"><div class="info-label">ID No:</div><div class="info-value"><?= $student_id_no ?></div></div>
                <div class="info-row"><div class="info-label">Student Name:</div><div class="info-value"><?= $student['student_name'] ?></div></div>
                <div class="info-row"><div class="info-label">Class:</div><div class="info-value"><?= $student['current_class'] ?></div></div>
                <div class="info-row"><div class="info-label">Caste:</div><div class="info-value"><?= $student['caste'] ?></div></div>
                <div class="info-row"><div class="info-label">Gender:</div><div class="info-value"><?= $student['gender'] ?></div></div>
            </div>
        </div>
    </div>
    <div class="bottom-strip"></div>
</div>

<!-- BACK CARD -->
<div class="id-card" id="idCardBack">
    <div class="header" style="background-color:navy;color:white;font-size:14px;text-align:center;border-radius:5px;">
        Student Smart Card
    </div>

    <div class="card-content" style="flex-direction:column;padding:10px;gap:8px;margin-top:5px;">
        <div style="display:flex;flex-direction:row;align-items:flex-start;gap:10px;">
            <div style="flex:1;display:flex;flex-direction:column;gap:5px;">
                <div><div class="info-label">Date of Birth:</div><div class="info-value"><?= $student['dob'] ?></div></div>
                <div><div class="info-label">Emergency Contact:</div><div class="info-value"><?= $student['phone'] ?></div></div>
                <div><div class="info-label">Address:</div><div class="info-value"><?= $student['address'] ?></div></div>
            </div>
            <div class="qr-placeholder">
                <div id="qrCode"></div>
            </div>
        </div>
        <div class="info-row" style="display:flex;justify-content:space-between;align-items:center;margin-top:5px;">
            <div style="flex-grow:1;"><div class="info-label">School Rules:</div></div>
            <div style="flex-shrink:0;font-size:8px;color:red;font-weight:bold;align-self:center;">Students Must Carry Their ID Cards at All Times in School</div>
        </div>
    </div>
    <div class="bottom-strip"></div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const qrText = '<?= $qr_data ?>';
new QRCode(document.getElementById("qrCode"), {
    text: qrText,
    width: 63,
    height: 63,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});
</script>

</body>
</html>
