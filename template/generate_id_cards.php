<?php
require '../vendor/autoload.php';
use Mpdf\Mpdf;

// Page size: 245mm x 105mm (approx 700x300 px)
$mpdf = new Mpdf([
    'mode' => 'utf-8',
    'format' => [245,105],
    'margin_left' => 0,
    'margin_right' => 0,
    'margin_top' => 0,
    'margin_bottom' => 0
]);

// --- FRONT SIDE ---
ob_start();
include __DIR__ . '/id card1.php'; // Front design
$frontHtml = ob_get_clean();

$frontHtml = '
<div style="
    width:245mm; 
    height:105mm; 
    position:relative; 
    overflow:hidden;
    transform: scale(0.24); 
    transform-origin: top left;
">
' . $frontHtml . '
</div>';

$mpdf->WriteHTML($frontHtml);

// --- BACK SIDE ---
$mpdf->AddPage();

ob_start();
include __DIR__ . '/id card2.php'; // Back design
$backHtml = ob_get_clean();

$backHtml = '
<div style="
    width:245mm; 
    height:105mm; 
    position:relative; 
    overflow:hidden;
    transform: scale(0.24); 
    transform-origin: top left;
">
' . $backHtml . '
</div>';

$mpdf->WriteHTML($backHtml);

// --- OUTPUT PDF ---
$mpdf->Output('student_id_card.pdf','D'); // Force download
exit;
