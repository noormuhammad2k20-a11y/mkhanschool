<?php
include 'include/db.php';
check_login();
ob_start();

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('max_execution_time', 300);
ini_set('memory_limit', '256M');

require '../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Writer\Pdf\Mpdf;

// ------------------ STATUS FILTER ------------------
$status_filter = '';
if (isset($_GET['status']) && in_array($_GET['status'], ['Regular', 'Irregular'])) {
    $status_filter = " WHERE status = '" . mysqli_real_escape_string($conn, $_GET['status']) . "'";
}

// ------------------ IMPORT DATA LOGIC ------------------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['import_data'])) {
    if (!isset($_FILES['importFile']) || $_FILES['importFile']['error'] !== UPLOAD_ERR_OK) {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = "File upload failed. Please try again.";
        header("Location: data_upload.php");
        exit;
    }

    $fileTmpPath = $_FILES['importFile']['tmp_name'];

    try {
        $spreadsheet = IOFactory::load($fileTmpPath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();
    } catch (\PhpOffice\PhpSpreadsheet\Reader\Exception $e) {
        $_SESSION['status'] = 'error';
        $_SESSION['message'] = "Invalid file format. Please upload a valid Excel or CSV file.";
        header("Location: data_upload.php");
        exit;
    }

    $header = array_shift($rows);
    $importedCount = 0;
    $updatedCount = 0;
    $failedCount = 0;
    $failedRecords = [];

    foreach ($rows as $row) {
        $gr_no = isset($row[1]) ? mysqli_real_escape_string($conn, trim($row[1])) : '';
        $student_name = isset($row[2]) ? mysqli_real_escape_string($conn, trim($row[2])) : '';
        $father_name = isset($row[3]) ? mysqli_real_escape_string($conn, trim($row[3])) : '';
        $status = isset($row[15]) ? mysqli_real_escape_string($conn, trim($row[15])) : 'Regular'; // Default Regular

        if (empty($gr_no)) {
            $failedCount++;
            continue;
        }

        $check_query = "SELECT gr_no, student_name, father_name FROM students WHERE gr_no = ? OR (student_name = ? AND father_name = ?)";
        $stmt_check = mysqli_prepare($conn, $check_query);
        mysqli_stmt_bind_param($stmt_check, 'sss', $gr_no, $student_name, $father_name);
        mysqli_stmt_execute($stmt_check);
        mysqli_stmt_store_result($stmt_check);

        if (mysqli_stmt_num_rows($stmt_check) > 0) {
            mysqli_stmt_bind_result($stmt_check, $db_gr_no, $db_student_name, $db_father_name);
            mysqli_stmt_fetch($stmt_check);

            $reason = '';
            if ($db_gr_no === $gr_no) $reason .= "Duplicate GR No. (Already exists: $db_gr_no). ";
            if ($db_student_name === $student_name && $db_father_name === $father_name) $reason .= "Duplicate Student Name and Father's Name. ";
            $failedRecords[] = [
                'gr_no' => $gr_no,
                'student_name' => $student_name,
                'father_name' => $father_name,
                'reason' => trim($reason)
            ];
            $failedCount++;
            continue;
        }

        $dob = isset($row[4]) ? mysqli_real_escape_string($conn, trim($row[4])) : '';
        $gender = isset($row[5]) ? mysqli_real_escape_string($conn, trim($row[5])) : '';
        $class_admitted = isset($row[6]) ? mysqli_real_escape_string($conn, trim($row[6])) : '';
        $current_class = isset($row[7]) ? mysqli_real_escape_string($conn, trim($row[7])) : '';
        $current_school = isset($row[8]) ? mysqli_real_escape_string($conn, trim($row[8])) : '';
        $admission_date = isset($row[9]) ? mysqli_real_escape_string($conn, trim($row[9])) : '';
        $previous_school = isset($row[10]) ? mysqli_real_escape_string($conn, trim($row[10])) : '';
        $address = isset($row[11]) ? mysqli_real_escape_string($conn, trim($row[11])) : '';
        $phone = isset($row[12]) ? mysqli_real_escape_string($conn, trim($row[12])) : '';
        $religion = isset($row[13]) ? mysqli_real_escape_string($conn, trim($row[13])) : '';
        $caste = isset($row[14]) ? mysqli_real_escape_string($conn, trim($row[14])) : '';

        $insert_query = "INSERT INTO students (gr_no, student_name, father_name, dob, gender, class_admitted, current_class, current_school, admission_date, previous_school, address, phone, religion, caste, status) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($conn, $insert_query);
        mysqli_stmt_bind_param($stmt, 'sssssssssssssss', $gr_no, $student_name, $father_name, $dob, $gender, $class_admitted, $current_class, $current_school, $admission_date, $previous_school, $address, $phone, $religion, $caste, $status);
        if (mysqli_stmt_execute($stmt)) {
            $importedCount++;
        } else {
            $failedCount++;
            $failedRecords[] = [
                'gr_no' => $gr_no,
                'student_name' => $student_name,
                'father_name' => $father_name,
                'reason' => 'Database error: ' . mysqli_error($conn)
            ];
        }
    }

    $import_success = ($importedCount + $updatedCount) > 0;
    if ($import_success) {
        $insert_op_query = "INSERT INTO operations (operation_type, timestamp) VALUES ('import', NOW())";
        mysqli_query($conn, $insert_op_query);
    }

    if (!empty($failedRecords)) {
        $_SESSION['failed_records'] = $failedRecords;
        $_SESSION['status'] = 'warning';
        $_SESSION['message'] = "Import complete! Imported: $importedCount, Failed: $failedCount. See details below.";
    } else {
        $_SESSION['status'] = 'success';
        $_SESSION['message'] = "All records imported successfully! Imported: $importedCount.";
    }

    header("Location: data_upload.php");
    exit;
}

// ------------------ EXPORT TO EXCEL LOGIC ------------------
if (isset($_GET['export_excel'])) {
    ob_end_clean();
    ob_start();

    $query = "SELECT * FROM students $status_filter ORDER BY student_name ASC";
    $result = mysqli_query($conn, $query);
    $allData = [];
    if ($result && mysqli_num_rows($result) > 0) $allData = mysqli_fetch_all($result, MYSQLI_ASSOC);

    // ------------------ Empty Data Check ------------------
    if (empty($allData)) {
        $_SESSION['status'] = 'warning';
        $_SESSION['message'] = "No student data found for export!";
        header("Location: data_upload.php");
        exit;
    }

    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    $headers = [
        'S.No.',
        'GR No',
        'Student Name',
        'Father\'s Name',
        'DOB',
        'Gender',
        'Class Admitted',
        'Current Class',
        'Current School',
        'Admission Date',
        'Previous School',
        'Address',
        'Phone',
        'Religion',
        'Caste',
        'Status'
    ];

    $col = 'A';
    foreach ($headers as $header) $sheet->setCellValue($col++ . '1', $header);

    $rowNum = 2;
    $serial = 1;
    foreach ($allData as $row) {
        $sheet->setCellValue('A' . $rowNum, $serial++);
        $sheet->setCellValue('B' . $rowNum, $row['gr_no']);
        $sheet->setCellValue('C' . $rowNum, $row['student_name']);
        $sheet->setCellValue('D' . $rowNum, $row['father_name']);
        $sheet->setCellValue('E' . $rowNum, $row['dob']);
        $sheet->setCellValue('F' . $rowNum, $row['gender']);
        $sheet->setCellValue('G' . $rowNum, $row['class_admitted']);
        $sheet->setCellValue('H' . $rowNum, $row['current_class']);
        $sheet->setCellValue('I' . $rowNum, $row['current_school']);
        $sheet->setCellValue('J' . $rowNum, $row['admission_date']);
        $sheet->setCellValue('K' . $rowNum, $row['previous_school']);
        $sheet->setCellValue('L' . $rowNum, $row['address']);
        $sheet->setCellValue('M' . $rowNum, $row['phone']);
        $sheet->setCellValue('N' . $rowNum, $row['religion']);
        $sheet->setCellValue('O' . $rowNum, $row['caste']);
        $sheet->setCellValue('P' . $rowNum, $row['status']);
        $rowNum++;
    }

    foreach (range('A', 'P') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);

    // ------------------ Log Export Operation ------------------
    mysqli_query($conn, "INSERT INTO operations (operation_type, timestamp) VALUES ('export_excel', NOW())");

    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="students_data.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}

// ------------------ EXPORT TO PDF LOGIC ------------------
// ------------------ EXPORT TO PDF LOGIC ------------------
if (isset($_GET['export_pdf'])) {
    ob_end_clean();
    ob_start();

    $query = "SELECT * FROM students $status_filter ORDER BY student_name ASC";
    $result = mysqli_query($conn, $query);
    $allData = [];
    if ($result && mysqli_num_rows($result) > 0) $allData = mysqli_fetch_all($result, MYSQLI_ASSOC);

    if (empty($allData)) {
        $_SESSION['status'] = 'warning';
        $_SESSION['message'] = "No student data found for export!";
        header("Location: data_upload.php");
        exit;
    }

    function safe($value)
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }

    $html = '<html><head><meta charset="UTF-8">
        <style> 
        body { font-family: Arial, sans-serif; background: #fff; }
        h1{text-align:center;color:#2c3e50;margin-bottom:2px;font-size:12pt;}
        h3{text-align:center;color:#555;margin-top:0;margin-bottom:8px;font-size:8pt;}
        .line{width:120px;height:1px;margin:0 auto 8px auto;background:#3498db;border-radius:1px;}
        table{width:100%;border-collapse:collapse;font-size:6pt; table-layout: fixed; word-wrap: break-word;}
        thead th{background:#d6e9f9;color:#000;font-weight:bold;font-size:6.2pt;padding:1px;border:0.4px solid #999;}
        td{border:0.4px solid #999;padding:1px;text-align:center;font-size:6pt; line-height:1;}
        tbody tr:nth-child(even){background-color:#f9f9f9;}
        .footer{margin-top:3px;text-align:right;font-size:6.5pt;color:#7f8c8d;}
        </style></head><body>';

    $html .= '<h1>📘 Government Higher Secondary School Dhilyar</h1>';
    $html .= '<h3>Students Enrollment Report</h3>';
    $html .= '<div class="line"></div>';
    $html .= '<table><thead><tr>
        <th>S.No.</th><th>GR No</th><th>Student Name</th><th>Father\'s Name</th>
        <th>DOB</th><th>Gender</th><th>Class Admitted</th><th>Current Class</th>
        <th>Admission Date</th><th>Previous School</th><th>Address</th>
        <th>Phone</th><th>Religion</th><th>Caste</th><th>Status</th>
    </tr></thead><tbody>';

    $serial_number = 1;
    foreach ($allData as $row) {
        $html .= '<tr>
            <td>' . $serial_number++ . '</td>
            <td>' . safe($row['gr_no']) . '</td>
            <td>' . safe($row['student_name']) . '</td>
            <td>' . safe($row['father_name']) . '</td>
            <td>' . safe($row['dob']) . '</td>
            <td>' . safe($row['gender']) . '</td>
            <td>' . safe($row['class_admitted']) . '</td>
            <td>' . safe($row['current_class']) . '</td>
            <td>' . safe($row['admission_date']) . '</td>
            <td>' . safe($row['previous_school']) . '</td>
            <td>' . safe($row['address']) . '</td>
            <td>' . safe($row['phone']) . '</td>
            <td>' . safe($row['religion']) . '</td>
            <td>' . safe($row['caste']) . '</td>
            <td>' . safe($row['status']) . '</td>
        </tr>';
    }

    $html .= '</tbody></table>';
    $html .= '<div class="footer">📅 Generated on ' . date("d M Y h:i A") . '</div>';
    $html .= '</body></html>';

    $mpdf = new \Mpdf\Mpdf([
        'mode' => 'utf-8',
        'format' => 'A4',
        'margin_left' => 4,
        'margin_right' => 4,
        'margin_top' => 4,
        'margin_bottom' => 4
    ]);

    $mpdf->WriteHTML($html);

    mysqli_query($conn, "INSERT INTO operations (operation_type, timestamp) VALUES ('export_pdf', NOW())");

    $mpdf->Output('students_data.pdf', 'D');
    exit;
}



// ------------------ DOWNLOAD TEMPLATE LOGIC ------------------
if (isset($_GET['download_template'])) {
    $spreadsheet = new Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();

    // Headers (Query ke hisaab se)
    $headers = [
        'S.No.',
        'GR No',
        'Exam Roll',
        'Student Name',
        'Father\'s Name',
        'DOB',
        'Gender',
        'Class Admitted',
        'Current Class',
        'Current School',
        'Admission Date',
        'Previous School',
        'Address',
        'Phone',
        'Religion',
        'Caste',
        'Photo',
        'Status'
    ];

    // Placeholders (User ko guide karne ke liye)
    $placeholders = [
        '1',
        'GR1234',
        'EX001',
        'John Doe',
        'Robert Doe',
        'YYYY-MM-DD',
        'Male/Female',
        '1',
        '2',
        'School Name',
        'YYYY-MM-DD',
        'Previous School Name',
        '123 Street, City',
        '0300XXXXXXX',
        'Religion Name',
        'Caste Name',
        'uploads/name.jpg',
        'Active/Inactive'
    ];

    // Set headers
    $col = 'A';
    foreach ($headers as $header) {
        $sheet->setCellValue($col . '1', $header);
        $col++;
    }

    // Set placeholder row
    $col = 'A';
    foreach ($placeholders as $placeholder) {
        $sheet->setCellValue($col . '2', $placeholder);
        $col++;
    }

    // Style header row
    $sheet->getStyle('A1:R1')->applyFromArray([
        'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
        'fill' => [
            'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
            'startColor' => ['rgb' => '3498db']
        ],
        'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER]
    ]);

    // Auto size columns
    foreach (range('A', 'R') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }

    // Download
    $writer = new Xlsx($spreadsheet);
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment;filename="student_import_template.xlsx"');
    header('Cache-Control: max-age=0');
    $writer->save('php://output');
    exit;
}

// ------------------ FETCH DATA FOR DISPLAY ------------------
$query = "SELECT * FROM students $status_filter ORDER BY student_name ASC";
$result = mysqli_query($conn, $query);
$allData = [];
if ($result && mysqli_num_rows($result) > 0) $allData = mysqli_fetch_all($result, MYSQLI_ASSOC);

// ------------------ TOTAL RECORDS ------------------
$total_records = 0;
$query_count = "SELECT COUNT(*) as total FROM students";
$result_count = mysqli_query($conn, $query_count);
if ($result_count) {
    $row_count = mysqli_fetch_assoc($result_count);
    $total_records = $row_count['total'];
}

// ------------------ LAST IMPORT & EXPORT ------------------
$last_import = '--';
$last_export = '--';
$query_import = "SELECT timestamp FROM operations WHERE operation_type='import' ORDER BY timestamp DESC LIMIT 1";
$result_import = mysqli_query($conn, $query_import);
if ($result_import && mysqli_num_rows($result_import) > 0) {
    $row_import = mysqli_fetch_assoc($result_import);
    $last_import = date('d-M-Y H:i A', strtotime($row_import['timestamp']));
}
$query_export = "SELECT timestamp FROM operations WHERE operation_type LIKE '%export%' ORDER BY timestamp DESC LIMIT 1";
$result_export = mysqli_query($conn, $query_export);
if ($result_export && mysqli_num_rows($result_export) > 0) {
    $row_export = mysqli_fetch_assoc($result_export);
    $last_export = date('d-M-Y H:i A', strtotime($row_export['timestamp']));
}

include 'include/header.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Notyf library ko initialize karein
        var notyf = new Notyf({
            position: {
                x: 'right',
                y: 'top'
            },
            duration: 5000,
            dismissible: true
        });

        // Check karein ke PHP session mein koi message hai ya nahi
        <?php if (isset($_SESSION['status']) && isset($_SESSION['message'])) : ?>
            <?php if ($_SESSION['status'] === 'success') : ?>
                notyf.success('<?php echo addslashes($_SESSION['message']); ?>');
            <?php elseif ($_SESSION['status'] === 'warning') : ?>
                notyf.open({
                    type: 'warning',
                    message: '<?php echo addslashes($_SESSION['message']); ?>',
                    background: '#ffc107',
                    icon: {
                        className: 'fas fa-exclamation-triangle',
                        tagName: 'i',
                        color: 'white'
                    },
                    duration: 10000 // Long duration for warning
                });
            <?php else : ?>
                notyf.error('<?php echo addslashes($_SESSION['message']); ?>');
            <?php endif; ?>
            <?php
            // Message display hone ke baad session ko clear kar dein taake dobara na dikhe
            unset($_SESSION['status']);
            unset($_SESSION['message']);
            ?>
        <?php endif; ?>
    });
</script>



<div class="col-lg-12 grid-margin stretch-card">
    <div class="card bg-dark text-white">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="card-title text-white">Data Management</h4>
                <div class="d-flex flex-wrap gap-2">
                    <!-- <a href="add_student.php" class="btn btn-primary btn-custom">
        <i class="fas fa-plus-circle me-1"></i> Add New Student
    </a> -->

                    <a href="?download_template=1" class="btn btn-success btn-custom mr-2">
                        <i class="fas fa-file-download me-1"></i> Download Import Template
                    </a>

                    <button class="btn btn-warning btn-custom mr-2" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-1"></i> Import Data
                    </button>
                    <style>
                        /* Dropdown dark menu text fix */
                        .dropdown-menu-dark .dropdown-item {
                            color: #fff;
                            /* default text color */
                        }

                        .dropdown-menu-dark .dropdown-item:hover,
                        .dropdown-menu-dark .dropdown-item:focus {
                            color: #fff !important;
                            /* text white on hover/focus */
                            background-color: #790057 !important;
                            /* slightly lighter dark bg */
                        }
                    </style>

                    <div class="dropdown me-2">
                        <button class="btn btn-info btn-custom dropdown-toggle" type="button" id="exportExcelDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-excel me-1"></i> Export to Excel
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="exportExcelDropdownBtn">
                            <li><a class="dropdown-item <?php echo ($current_status == 'Regular') ? 'bg-success text-white' : ''; ?>" href="?export_excel=1&status=Regular">Regular Students</a></li>
                            <li><a class="dropdown-item <?php echo ($current_status == 'Irregular') ? 'bg-danger text-white' : ''; ?>" href="?export_excel=1&status=Irregular">Irregular Students</a></li>
                            <li><a class="dropdown-item <?php echo (empty($current_status)) ? 'bg-primary text-white' : ''; ?>" href="?export_excel=1">All Students</a></li>
                        </ul>
                    </div>

                    <div class="dropdown">
                        <button class="btn btn-info btn-custom dropdown-toggle" type="button" id="exportPdfDropdownBtn" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-file-pdf me-1"></i> Export to PDF
                        </button>
                        <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="exportPdfDropdownBtn">
                            <li><a class="dropdown-item <?php echo ($current_status == 'Regular') ? 'bg-success text-white' : ''; ?>" href="?export_pdf=1&status=Regular">Regular Students</a></li>
                            <li><a class="dropdown-item <?php echo ($current_status == 'Irregular') ? 'bg-danger text-white' : ''; ?>" href="?export_pdf=1&status=Irregular">Irregular Students</a></li>
                            <li><a class="dropdown-item <?php echo (empty($current_status)) ? 'bg-primary text-white' : ''; ?>" href="?export_pdf=1">All Students</a></li>
                        </ul>
                    </div>

                </div>

                <style>
                    .btn-custom {
                        padding: 0.35rem 0.7rem;
                        font-size: 0.85rem;
                    }
                </style>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Excel dropdown toggle
                        document.getElementById('exportExcelDropdownBtn').addEventListener('click', function() {
                            document.getElementById('exportExcelDropdownMenu').classList.toggle('show');
                        });

                        // PDF dropdown toggle
                        document.getElementById('exportPdfDropdownBtn').addEventListener('click', function() {
                            document.getElementById('exportPdfDropdownMenu').classList.toggle('show');
                        });

                        // Click outside to close dropdowns
                        document.addEventListener('click', function(event) {
                            if (!document.getElementById('exportExcelDropdownBtn').contains(event.target) &&
                                !document.getElementById('exportExcelDropdownMenu').contains(event.target)) {
                                document.getElementById('exportExcelDropdownMenu').classList.remove('show');
                            }
                            if (!document.getElementById('exportPdfDropdownBtn').contains(event.target) &&
                                !document.getElementById('exportPdfDropdownMenu').contains(event.target)) {
                                document.getElementById('exportPdfDropdownMenu').classList.remove('show');
                            }
                        });
                    });
                </script>



                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        // Excel dropdown toggle
                        document.getElementById('exportExcelDropdownBtn').addEventListener('click', function() {
                            document.getElementById('exportExcelDropdownMenu').classList.toggle('show');
                        });

                        // PDF dropdown toggle
                        document.getElementById('exportPdfDropdownBtn').addEventListener('click', function() {
                            document.getElementById('exportPdfDropdownMenu').classList.toggle('show');
                        });

                        // Click outside to close dropdowns
                        document.addEventListener('click', function(event) {
                            if (!document.getElementById('exportExcelDropdownBtn').contains(event.target) &&
                                !document.getElementById('exportExcelDropdownMenu').contains(event.target)) {
                                document.getElementById('exportExcelDropdownMenu').classList.remove('show');
                            }
                            if (!document.getElementById('exportPdfDropdownBtn').contains(event.target) &&
                                !document.getElementById('exportPdfDropdownMenu').contains(event.target)) {
                                document.getElementById('exportPdfDropdownMenu').classList.remove('show');
                            }
                        });
                    });
                </script>

                <style>
                    .dropdown-menu.show {
                        display: block;
                        position: absolute;
                        z-index: 1000;
                    }

                    /* Chhoti buttons ke liye */
                    .btn-custom {
                        padding: 0.4rem 0.8rem;
                        /* upar-neeche 0.4rem, left-right 0.8rem */
                        font-size: 0.875rem;
                        /* thoda chhota font */
                    }
                </style>


            </div>
        </div>


        <div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content bg-dark text-white">
                    <form action="data_upload.php" method="post" enctype="multipart/form-data">
                        <div class="modal-header border-bottom border-secondary">
                            <h5 class="modal-title" id="importModalLabel">Import Student Data</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <p class="text-muted">Upload a CSV or Excel file to import student data. The file must have columns in the following order: `gr_no`, `student_name`, `father_name`, `dob`, `gender`, `class_admitted`, `admission_date`, `previous_school`, `address`, `phone`, `religion`, `caste`.</p>
                            <div class="mb-3">
                                <label for="importFile" class="form-label">Choose File</label>
                                <input class="form-control bg-dark text-white border-secondary" type="file" id="importFile" name="importFile" accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel" required>
                            </div>
                        </div>
                        <div class="modal-footer border-top border-secondary">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" name="import_data" class="btn btn-warning">Import Data</button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
        <div class="p-4">
            <div class="row">
                <div class="col-md-6 mb-4">
                    <h5 class="text-info">How to Use</h5>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item bg-dark text-white">
                            <i class="fas fa-plus-circle mr-1 text-success"></i> <b>Add New Student</b>: Manually add a new student record to the database.
                        </li>
                        <li class="list-group-item bg-dark text-white">
                            <i class="fas fa-file-import mr-1 text-warning"></i> <b>Import Data</b>: Click to upload a CSV or Excel file. Ensure your file's columns match the required order.
                        </li>
                        <li class="list-group-item bg-dark text-white">
                            <i class="fas fa-file-export mr-1 text-info"></i> <b>Export Data</b>: Click the dropdown to export your entire student database to either an Excel or PDF file.
                        </li>
                        <li class="list-group-item bg-dark text-white">
                            <i class="fas fa-download mr-1 text-primary"></i> <b>Download Import Template</b>: Click here to download a CSV/Excel template to fill student data correctly.
                        </li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <h5 class="text-info">Data Overview</h5>
                    <div class="table-responsive">
                        <table class="table table-dark table-bordered table-hover">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Status</th>
                                    <th>Description</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total Records</td>
                                    <td><?php echo $total_records; ?></td>
                                </tr>
                                <tr>
                                    <td>Last Import</td>
                                    <td><?php echo $last_import; ?></td>
                                </tr>
                                <tr>
                                    <td>Last Export</td>
                                    <td><?php echo $last_export; ?></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<style>
.custom-dark-table {
    background-color: #000 !important; /* पूरा table black */
    color: #fff !important;           /* text white */
    border: 1px solid #444;           /* हल्का सा border */
}

.custom-dark-table th {
    background-color: #949494 !important;
    color: #fff !important;
    text-align: center;
    border: 1px solid #555 !important; /* white/grey border */
}

.custom-dark-table td {
    background-color: #2200 !important;
    color: #fff !important;
    border: 1px solid #333 !important; /* हल्का border */
}

/* striped rows */
.custom-dark-table tbody tr:nth-of-type(odd) {
    background-color: #111 !important; /* हल्का dark */
}

.custom-dark-table tbody tr:nth-of-type(even) {
    background-color: #2200 !important; /* pure black */
}

/* hover effect */
.custom-dark-table tbody tr:hover {
    background-color: #222 !important; /* hover पर dark grey */
    color: #fff !important;
}
</style>

<?php if (isset($_SESSION['failed_records']) && !empty($_SESSION['failed_records'])) : ?>
    <div class="col-lg-12 grid-margin stretch-card">
        <div class="card bg-dark text-white mt-4">
            <div class="card-body">
                <h4 class="card-title text-warning">Import Failed Records</h4>
                <p class="text-muted">The following records were not imported due to duplicates or other errors.</p>
                <div class="table-responsive">
                    <table class="table custom-dark-table">
                        <thead>
                            <tr>
                                <th>GR No.</th>
                                <th>Student Name</th>
                                <th>Father's Name</th>
                                <th>Reason</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($_SESSION['failed_records'] as $record) : ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($record['gr_no']); ?></td>
                                    <td><?php echo htmlspecialchars($record['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['father_name']); ?></td>
                                    <td><?php echo htmlspecialchars($record['reason']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['failed_records']); ?>
<?php endif; ?>


<?php include 'include/footer.php'; ?>