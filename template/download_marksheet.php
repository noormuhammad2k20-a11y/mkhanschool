<?php
include "include/db.php";

$student_id = $_GET['id'] ?? null;
if (!$student_id) die("❌ No student selected!");

$student_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($student_id <= 0) {
    die("❌ Invalid student ID!");
}


// Fetch marks
$result = $conn->query("
    SELECT sub.name, sub.min_marks, sub.total_marks, sm.marks_obtained
    FROM student_marks sm
    JOIN subjects sub ON sm.subject_id = sub.id
    WHERE sm.student_id = $student_id
");

$total_obtained = 0;
$total_max = 0;
$subjects = [];
while ($row = $result->fetch_assoc()) {
    $subjects[] = $row;
    $total_obtained += $row['marks_obtained'];
    $total_max += $row['total_marks'];
}

$percentage = ($total_max > 0) ? ($total_obtained / $total_max) * 100 : 0;
$final_result = ($total_obtained >= 264) ? "PASS" : "FAIL";

// Render HTML
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Marksheet - <?= $student['student_name'] ?></title>
<style>
body { font-family: Arial, sans-serif; }
.report-card { width: 210mm; min-height: 297mm; padding: 20px; border: 2px solid #555; border-radius: 10px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border: 1px solid #ccc; padding: 8px; text-align: center; }
th { background: #2b7cff; color: #fff; }
</style>
</head>
<body>
<div class="report-card">
<h2 style="text-align:center;">Government Boys Higher Secondary School Dhilyar</h2>
<p><b>Student Name:</b> <?= $student['student_name'] ?> | <b>Roll No:</b> <?= $student['exam_roll'] ?? 'N/A' ?> | <b>Class:</b> <?= $student['current_class'] ?></p>

<table>
<tr>
<th>Subject</th>
<th>Min Marks</th>
<th>Max Marks</th>
<th>Marks Obtained</th>
<th>Status</th>
</tr>
<?php foreach($subjects as $sub): 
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
<td><?= $total_max ?></td>
<td><?= $total_obtained ?></td>
<td><b><?= $final_result ?></b></td>
</tr>
</table>
<p><b>Percentage:</b> <?= round($percentage,2) ?>% | <b>Final Result:</b> <?= $final_result ?></p>
</div>
<script>window.print();</script>
</body>
</html>
