<?php
include 'include/db.php';
require('fpdf/fpdf.php');

$date = $_GET['date'] ?? date('Y-m-d');
$classFilter = $_GET['class'] ?? '';

// Fetch students
$sqlStudents = "SELECT id, student_name, father_name, current_class FROM students WHERE 1";
if($classFilter){
    $sqlStudents .= " AND current_class='".mysqli_real_escape_string($conn, $classFilter)."'";
}
$sqlStudents .= " ORDER BY student_name ASC";
$resStudents = $conn->query($sqlStudents);

// Fetch attendance
$sqlAttendance = "SELECT student_id, status FROM attendance WHERE date='$date'";
$resAttendance = $conn->query($sqlAttendance);
$attendance = [];
while($row = $resAttendance->fetch_assoc()) $attendance[$row['student_id']] = $row['status'];

// Separate Present/Absent
$present=[]; $absent=[];
while($row=$resStudents->fetch_assoc()){
    if(isset($attendance[$row['id']]) && $attendance[$row['id']]=='Present') $present[]=$row;
    else $absent[]=$row;
}

// Initialize PDF
$pdf = new FPDF('P','mm','A4');
$pdf->SetMargins(10,10,10);
$pdf->AddPage();

// Title
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,8,'Attendance Report',0,1,'C');

// Date on top-right
$pdf->SetFont('Arial','',11);
$pdf->SetXY(-60, 10); // approx 10mm from right margin
$pdf->Cell(50,6,"Date: $date",0,1,'R');

$pdf->Ln(8); // spacing after title

// Function to print table centered
function printTable($pdf, $title, $data){
    $pdf->SetFont('Arial','B',12);
    
    // Table width
    $tableWidth = 65 + 65 + 25; // Name + Father + Class
    $startX = ($pdf->GetPageWidth() - $tableWidth) / 2; // center horizontally
    
    // Title
    $pdf->SetX($startX);
    $pdf->Cell($tableWidth,7,$title.' ('.count($data).')',0,1,'C');
    $pdf->Ln(1);

    if(count($data)==0){
        $pdf->SetFont('Arial','',11);
        $pdf->SetX($startX);
        $pdf->Cell($tableWidth,6,'No records found.',1,1,'C');
        $pdf->Ln(3);
        return;
    }

    // Header
    $pdf->SetFont('Arial','B',11);
    $pdf->SetFillColor(200,200,200);
    $pdf->SetTextColor(0,0,0);
    $pdf->SetDrawColor(180,180,180);
    $header = ['Student Name'=>65,'Father Name'=>65,'Class'=>25];

    $pdf->SetX($startX);
    foreach($header as $col=>$w){
        $pdf->Cell($w,7,$col,1,0,'C',true);
    }
    $pdf->Ln();

    // Body
    $pdf->SetFont('Arial','',10);
    $fill=false;
    foreach($data as $row){
        if($pdf->GetY() > 270){
            $pdf->AddPage();
            $pdf->SetX($startX);
            foreach($header as $col=>$w){
                $pdf->Cell($w,7,$col,1,0,'C',true);
            }
            $pdf->Ln();
            $fill=false;
        }
        $pdf->SetX($startX);
        $pdf->SetFillColor($fill?245:255,$fill?245:255,$fill?245:255);
        $pdf->Cell(65,6,$row['student_name'],1,0,'L',$fill);
        $pdf->Cell(65,6,$row['father_name'],1,0,'L',$fill);
        $pdf->Cell(25,6,$row['current_class'],1,1,'C',$fill);
        $fill = !$fill;
    }
    $pdf->Ln(3);
}

// Present Table
printTable($pdf,'Present Students',$present);

// Absent Table
printTable($pdf,'Absent Students',$absent);

$pdf->Output('I','Attendance_'.$date.($classFilter?'_Class_'.$classFilter:'').'.pdf');
