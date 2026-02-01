<?php
include "../include/db.php";

// student id GET se
$student_id = $_GET['id'] ?? null;

if (!$student_id) {
    $row = $conn->query("SELECT id FROM students LIMIT 1")->fetch_assoc();
    $student_id = $row['id'] ?? 0;
}

// Fetch student record
$student = $conn->query("SELECT * FROM students WHERE id = $student_id")->fetch_assoc();
if (!$student) {
    die("❌ Student record not found for ID: $student_id");
}

// subjects marks
$result = $conn->query("SELECT sub.name, sub.min_marks, sub.total_marks, sm.marks_obtained
                        FROM student_marks sm
                        JOIN subjects sub ON sm.subject_id = sub.id
                        WHERE sm.student_id = $student_id");

// summary calculation
$total_obtained = 0;
$total_max = 0;
$subjects = [];

while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
    $total_obtained += $row['marks_obtained'];
    $total_max += $row['total_marks'];
}

// Percentage calculation
$percentage = ($total_max > 0) ? ($total_obtained / $total_max) * 100 : 0;

// Final Result based only on total marks ≥ 264
$final_result = ($total_obtained >= 264) ? "PASS" : "FAIL";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Annual Exam Report Card</title>
<style>
body { font-family: 'Segoe UI', Arial, sans-serif; background: #f0f2f5; margin: 0; padding: 10px; }
.report-card { width: 210mm; min-height: 297mm; margin: 10px auto; background: #fff; padding: 10mm; box-sizing: border-box; border: 2px solid #555; border-radius: 10px; box-shadow: 0 6px 18px rgba(0,0,0,0.1); position: relative; }
.watermark-img { position: absolute; bottom: 400px; left: 50%; transform: translateX(-50%); width: 300px; opacity: 0.15; z-index: 2; pointer-events: none; }
.header { text-align: center; border-bottom: 3px solid #2b7cff; padding-bottom: 8px; margin-bottom: 12px; position: relative; z-index: 1; }
.header img { width: 130px; height: auto; margin-bottom: 5px; display: block; margin-left: auto; margin-right: auto; }
.header h1 { margin-top: 1px; margin-bottom: 5px; color: #2b7cff; font-size: 26px; }
.header p { margin: 2px; font-size: 14px; color: #555; }
.student-info { margin-bottom: 12px; position: relative; z-index: 1; }
.student-info table { width: 100%; border-collapse: collapse; }
.student-info td { padding: 8px 10px; font-size: 14px; border-bottom: 1px solid #eee; }
table.marks { width: 100%; border-collapse: collapse; margin-bottom: 20px; position: relative; z-index: 1; }
table.marks th, table.marks td { border: 1px solid #ccc; padding: 10px; text-align: center; font-size: 14px; }
table.marks th { background: #2b7cff; color: #fff; font-size: 15px; }
table.marks tr:nth-child(even) td { background: #f9f9f9; }
.summary { font-size: 15px; font-weight: bold; margin: 15px 0; text-align: center; color: #333; position: relative; z-index: 1; }
.remarks { display: flex; justify-content: space-between; gap: 20px; margin-top: 20px; position: relative; z-index: 1; }
.remarks-box { flex: 1; border: 1px solid #ddd; padding: 14px; min-height: 100px; font-size: 13px; border-radius: 8px; background: #fdfdfd; }
.remarks-box h4 { margin-top: 0; margin-bottom: 10px; color: #2b7cff; font-size: 14px; text-align: center; }
.stamp-box { width: 130px; height: 130px; border: 2px dashed #aaa; border-radius: 6px; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #999; background: rgba(250,250,250,0.7); }
.sign-row { display: flex; justify-content: space-between; align-items: flex-end; gap: 20px; margin-top: 80px; position: relative; z-index: 1; }
.sign { text-align: center; flex: 1; }
.sign .line { border-top: 1px solid #333; margin-bottom: 6px; width: 160px; margin-left: auto; margin-right: auto; height: 6px; }
.sign label { display: block; font-size: 12px; color: #333; margin-top: 4px; }
.headmaster label { font-weight: bold; color: #111; }
.print-btn { display: block; margin: 20px auto; padding: 10px 20px; font-size: 16px; background: #2b7cff; color: #fff; border: none; border-radius: 6px; cursor: pointer; box-shadow: 0 3px 6px rgba(0,0,0,0.2); }
.print-btn:hover { background: #1a5fd1; }
@page { size: A4; margin: 10mm; }
@media print { body { background: #fff; padding: 0; } .report-card { border: 2px solid #000; box-shadow: none; padding: 5mm; min-height: auto; } .sign-row { margin-top: 60px !important; } .stamp-box { border: 2px dashed #666; opacity: 0.6; } .print-btn { display: none; } }
</style>
</head>
<body>

<button class="print-btn" onclick="window.print()">Print Report Card</button>

<div class="report-card">
  <img src="../assets/images/2logo.png" alt="Watermark" class="watermark-img">

  <div class="header">
    <img src="../assets/images/2logo.png" alt="School Logo">
    <h1>Government Boys Higher Secondary School Dhilyar</h1>
    <p>Address: Dhilyar, Karachi</p>
    <p>Phone: +92 300 0000000 | Email: info@ghssdhilyar.edu.pk</p>
  </div>

  <div class="student-info">
    <table>
      <tr>
        <td><b>Name:</b> <?= $student['student_name'] ?></td>
        <td><b>Roll No:</b> <?= $student['exam_roll'] ?></td>
      </tr>
      <tr>
        <td><b>Class:</b> <?= $student['current_class'] ?></td>
        <td><b>Year:</b> <?= date("Y") ?></td>
      </tr>
      <tr>
        <td><b>Date of Birth:</b> <?= $student['dob'] ?></td>
        <td><b>Attendance %:</b> <?= $student['attendance'] ?? "N/A" ?></td>
      </tr>
    </table>
  </div>

  <table class="marks">
    <tr>
      <th>Subjects</th>
      <th>Min Marks</th>
      <th>Max Marks</th>
      <th>Marks Obtained</th>
      <th>Status</th>
    </tr>
    <?php foreach ($subjects as $sub): 
      $status = ($sub['marks_obtained'] >= $sub['min_marks']) ? "PASS" : "FAIL";
    ?>
    <tr>
      <td><?= $sub['name'] ?></td>
      <td><?= $sub['min_marks'] ?></td>
      <td><?= $sub['total_marks'] ?></td>
      <td><?= $sub['marks_obtained'] ?></td>
      <td><?= $status ?></td>
    </tr>
    <?php endforeach; ?>
    <tr>
      <td><b>Total</b></td>
      <td>-</td>
      <td><b><?= $total_max ?></b></td>
      <td><b><?= $total_obtained ?></b></td>
      <td><b><?= $final_result ?></b></td>
    </tr>
  </table>

  <div class="summary">
    Percentage: <?= round($percentage,2) ?>% &nbsp; | &nbsp; Final Result: <?= $final_result ?>
  </div>

  <div class="remarks">
    <div class="remarks-box">
      <h4>Teacher's Remarks</h4>
      <?= ($final_result == "PASS") ? "Good performance, keep it up!" : "Needs improvement, focus on studies." ?>
    </div>
    <div class="stamp-box">Official School Stamp</div>
  </div>

  <div class="sign-row">
    <div class="sign">
      <div class="line"></div>
      <label>Class Teacher</label>
    </div>
    <div class="sign headmaster">
      <div class="line"></div>
      <label>Headmaster</label>
    </div>
    <div class="sign">
      <div class="line"></div>
      <label>Date</label>
    </div>
  </div>
</div>
</body>
</html>
