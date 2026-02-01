<?php
include "include/db.php";
require('fpdf/fpdf.php');

class PDF extends FPDF {
    var $colWidths = [8, 15, 30, 30, 10, 18];
    var $totalWidth;

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

// Fetch students
$query = "SELECT exam_roll, student_name, father_name, current_class, status 
          FROM students
          ORDER BY current_class, exam_roll";
$result = $conn->query($query);

// Create PDF
$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','',8);

$colWidths = [8, 15, 41, 41, 15, 23];
$totalWidth = array_sum($colWidths);

// --- Heading sirf 1st page par ---
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,8,'Government Boys Higher Secondary School Dhilyar',0,1,'C');
$pdf->SetFont('Arial','',11);
$pdf->Cell(0,6,'Annual Exam Roll Number List',0,1,'C');
$pdf->Ln(4);

// --- Table Header bhi sirf 1st page par ---
$pdf->SetFont('Arial','B',8);
$pdf->SetFillColor(50,50,50);
$pdf->SetTextColor(255,255,255);
$pdf->SetX(($pdf->GetPageWidth() - $totalWidth) / 2);
$pdf->Cell($colWidths[0],6,'SR',1,0,'C',true);
$pdf->Cell($colWidths[1],6,'Roll No',1,0,'C',true);
$pdf->Cell($colWidths[2],6,'Student Name',1,0,'C',true);
$pdf->Cell($colWidths[3],6,'Father Name',1,0,'C',true);
$pdf->Cell($colWidths[4],6,'Class',1,0,'C',true);
$pdf->Cell($colWidths[5],6,'Status',1,1,'C',true);

$pdf->SetTextColor(0,0,0);
$pdf->SetFont('Arial','',8);

// --- Data Rows ---
$sr=1;
$fill=false;
$rowCount = 0;
$maxRowsPerPage = 100; // limit 100 students per page

while($row = $result->fetch_assoc()){
    $pdf->SetX(($pdf->GetPageWidth() - $totalWidth) / 2);

    if ($fill) {
        $pdf->SetFillColor(240,240,240);
    } else {
        $pdf->SetFillColor(255,255,255);
    }

    $pdf->Cell($colWidths[0],6,$sr++,1,0,'C',true);
    $pdf->Cell($colWidths[1],6,$row['exam_roll'],1,0,'C',true);
    $pdf->Cell($colWidths[2],6,$row['student_name'],1,0,'L',true);
    $pdf->Cell($colWidths[3],6,$row['father_name'],1,0,'L',true);
    $pdf->Cell($colWidths[4],6,$row['current_class'],1,0,'C',true);
    $pdf->Cell($colWidths[5],6,$row['status'],1,1,'C',true);

    $fill = !$fill;
    $rowCount++;

    // agar 100 rows ho gai to naya page add karo (heading repeat nahi hogi)
    if ($rowCount >= $maxRowsPerPage) {
        $pdf->AddPage();
        $rowCount = 0;
    }
}

// Agar koi record hi na ho
if ($sr == 1) {
    $pdf->Ln(10);
    $pdf->SetFont('Arial','I',10);
    $pdf->Cell(0,10,'No students found in database.',0,1,'C');
}

$pdf->Output("D","Roll_Number_List.pdf");
?>
