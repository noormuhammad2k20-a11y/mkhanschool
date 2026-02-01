<?php
include 'include/db.php';
require('fpdf/fpdf.php');

// =====================
// Get selected date
// =====================
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

// Validate request
if(!isset($_GET['download']) || !in_array($_GET['download'], ['Present','Absent','All'])){
    die("Invalid request");
}

$statusFilter = $_GET['download'];
$classFilter = isset($_GET['class']) ? $_GET['class'] : '';

// =====================
// Fetch students
// =====================
$query = "
SELECT s.exam_roll, s.student_name, s.father_name, s.current_class,
       IFNULL(a.status,'Absent') AS status, IFNULL(a.time,'--') AS time
FROM students s
LEFT JOIN attendance a ON s.id = a.student_id AND a.date='$date'
ORDER BY s.current_class, s.student_name
";
$result = $conn->query($query);

// =====================
// Generate PDF
// =====================
$pdf = new FPDF('P','mm','A4');
$pdf->AddPage();

// Title
$pdf->SetFont('Arial','B',14);
$pdf->SetTextColor(0,51,102);
$pdf->Cell(0,10,"$statusFilter Attendance - $date",0,1,'C');
$pdf->Ln(2);

// Table header
$pdf->SetFont('Arial','B',11);
$pdf->SetFillColor(0,102,204);
$pdf->SetTextColor(255,255,255);
$header = ['#','Roll','Student','Father','Class','Status','Time'];
$widths = [8,20,50,50,20,20,20];
foreach($header as $i=>$h){
    $pdf->Cell($widths[$i],8,$h,1,0,'C',true);
}
$pdf->Ln();

// Table body with totals
$pdf->SetFont('Arial','',10);
$pdf->SetTextColor(0,0,0);
$fill = false;
$i=1;
$currentClass = '';
$classPresent = $classAbsent = 0;
$totalPresent = $totalAbsent = 0;

while($row = $result->fetch_assoc()){
    if($statusFilter != 'All' && $row['status'] != $statusFilter) continue;
    if($classFilter && $row['current_class'] != $classFilter) continue;

    // Class subtotal
    if($currentClass != '' && $currentClass != $row['current_class']){
        $pdf->SetFont('Arial','B',10);
        $pdf->Cell(array_sum($widths)-40,7,"Subtotal for Class $currentClass: Present=$classPresent, Absent=$classAbsent",1,0,'C',$fill);
        $pdf->Ln();
        $classPresent = $classAbsent = 0;
        $pdf->SetFont('Arial','',10);
    }
    $currentClass = $row['current_class'];

    // Row color
    $pdf->SetFillColor($fill ? 240 : 255, $fill ? 240 : 255, $fill ? 240 : 255);
    $pdf->Cell($widths[0],7,$i,1,0,'C',$fill);
    $pdf->Cell($widths[1],7,$row['exam_roll'],1,0,'C',$fill);
    $pdf->Cell($widths[2],7,$row['student_name'],1,0,'L',$fill);
    $pdf->Cell($widths[3],7,$row['father_name'],1,0,'L',$fill);
    $pdf->Cell($widths[4],7,$row['current_class'],1,0,'C',$fill);

    // Status color
    if($row['status']=='Absent'){
        $pdf->SetTextColor(255,0,0);
        $classAbsent++;
        $totalAbsent++;
    } else {
        $pdf->SetTextColor(0,128,0);
        $classPresent++;
        $totalPresent++;
    }
    $pdf->Cell($widths[5],7,$row['status'],1,0,'C',$fill);
    $pdf->SetTextColor(0,0,0);

    $pdf->Cell($widths[6],7,$row['time'],1,0,'C',$fill);
    $pdf->Ln();
    $fill = !$fill;
    $i++;
}

// Final class subtotal
if($currentClass != ''){
    $pdf->SetFont('Arial','B',10);
    $pdf->Cell(array_sum($widths)-40,7,"Subtotal for Class $currentClass: Present=$classPresent, Absent=$classAbsent",1,0,'C',$fill);
    $pdf->Ln();
}

// Overall total
$pdf->SetFont('Arial','B',12);
$pdf->Cell(array_sum($widths),7,"Total: Present=$totalPresent, Absent=$totalAbsent",1,0,'C',true);

$pdf->Output('D', "Attendance_{$date}.pdf");
exit;
?>
