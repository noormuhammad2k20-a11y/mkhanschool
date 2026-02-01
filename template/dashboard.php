<?php
// =========================================================================
// DYNAMIC DATA FETCHING LOGIC (Using SQL)
// =========================================================================

// Include database connection. Assuming 'include/db.php' provides $conn variable.
include 'include/db.php';
include 'include/header.php'; // Header include ko upar hi rakh dete hain

// --- Utility Date Variables ---
$today_date = date("Y-m-d"); // Aaj ki tareekh
$current_month_start = date('Y-m-01'); // Iss mahine ki pehli tareekh

// =======================================================
// DYNAMIC KPI CALCULATIONS
// =======================================================

// --- 1. TOTAL ENROLMENT (from students table) ---
$total_students = 0;

// Ab sirf gr_no (ya id) se total count karenge, status remove ho gaya
$sql_total_students = "SELECT COUNT(gr_no) AS total FROM `students`";
$result = mysqli_query($conn, $sql_total_students);

if ($result && $row = mysqli_fetch_assoc($result)) {
    $total_students = (int) $row['total'];
}

// --- 2. ATTENDANCE TODAY (from attendance table) ---
$present_today_count = 0;
// Counting distinct students marked as 'Present' today
$sql_present_today = "SELECT COUNT(DISTINCT student_id) AS present_count FROM `attendance` WHERE `date` = '{$today_date}' AND `status` = 'Present'";
$result = mysqli_query($conn, $sql_present_today);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $present_today_count = (int) $row['present_count'];
}

// Calculate Absent count and Percentage dynamically
$absent_today_count = $total_students - $present_today_count;
$attendance_percentage = ($total_students > 0) ? round(($present_today_count / $total_students) * 100, 1) : 0;

// --- 3. NEW ADMISSIONS (Current Month from students table) ---
$admissions_this_month = 0;
$current_month_start = date('Y-m-01'); // First day of current month

$sql_admissions_month = "SELECT COUNT(id) AS new_admissions 
                         FROM `students` 
                         WHERE `admission_date` >= '{$current_month_start}'";

$result = mysqli_query($conn, $sql_admissions_month);
if ($result && $row = mysqli_fetch_assoc($result)) {
    $admissions_this_month = (int) $row['new_admissions'];
}

$current_month_abbr = date('M'); // Month abbreviation

// Example: Count how many distinct students are missing marks for the latest exam type (needs logic)
// Simplification: Count students who haven't been promoted to the next class yet (assuming promotion is done at academic year end)
// We'll use a simpler, more direct approach for a basic dashboard: Count missing exam entries.
// Let's assume a required exam_type is 'Final_Term'.
// Pending Results based on exam_roll (students who do NOT have marks for a specific exam)
$sql_pending_results = "
    SELECT 
        COUNT(DISTINCT s.id) AS students_missing_marks
    FROM 
        `students` s
    LEFT JOIN 
        `student_marks` sm 
        ON s.id = sm.student_id AND sm.exam_type = 'Mid_Term'
    WHERE 
        s.status = 'Regular' AND sm.student_id IS NULL;
";

$result = mysqli_query($conn, $sql_pending_results);
$pending_results = 0;
if ($result && $row = mysqli_fetch_assoc($result)) {
    $pending_results = (int) $row['students_missing_marks'];
}


// --- 5. STAFF & ACADEMIC TASK ALERTS ---
$leave_requests_pending = '1'; // Placeholder (As 'staff_leave' table is missing)
$pending_certificates = '5'; // Placeholder: Number of students requiring leaving certificates
$inventory_alerts = '3'; // Placeholder: Low Stock or Maintenance needed

// =======================================================
?>

<style>
    /* =================== Modern Dark Theme =================== */
    body {
        background: #0f1116;
        color: #e0e0e0;
        font-family: 'Inter', sans-serif;
    }

    .card {
        background-color: #1e1f29;
        border: 1px solid rgba(255, 255, 255, 0.05);
        color: #e0e0e0;
        border-radius: 12px;
    }

    /* KPI Card Styling */
    .card.simple-kpi-card {
        border-radius: 15px;
        min-height: 140px;
        transition: transform 0.3s, box-shadow 0.3s;
        background: #1e1f29;
        border-left-width: 6px !important;
    }

    .card.simple-kpi-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.5);
    }

    /* =================== PROFESSIONAL QUICK ACTION STYLE =================== */
    .action-tile-simple {
        min-height: 140px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        border-radius: 12px;
        background: #1e1f29;
        border: none;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        transition: all 0.3s ease-in-out;
        cursor: pointer;
        text-decoration: none !important;
    }

    .action-tile-simple:hover {
        transform: translateY(-5px);
        background-color: #262933;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.6);
    }

    .action-tile-simple .card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        width: 100%;
    }

    .action-tile-simple .mdi {
        font-size: 36px;
    }

    /* Utility Class Overrides for Text/Icon Colors */
    .text-info {
        color: #17a2b8 !important;
    }

    .text-success {
        color: #28a745 !important;
    }

    .text-warning {
        color: #ffc107 !important;
    }

    .text-danger {
        color: #dc3545 !important;
    }

    .badge-outline-success {
        color: #10b981;
        border: 1px solid #10b981;
    }

    .badge-outline-info {
        color: #17a2b8;
        border: 1px solid #17a2b8;
    }

    .badge-outline-warning {
        color: #ffc107;
        border: 1px solid #ffc107;
    }

    .badge-outline-danger {
        color: #ef4444;
        border: 1px solid #ef4444;
    }

    /* =================== NEW SMART TASK CARD STYLE =================== */
    .smart-task-card {
        border-radius: 12px;
        background: #1e1f29;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.4);
        transition: transform 0.3s, box-shadow 0.3s;
        min-height: 120px;
        /* Ensure visual height consistency */
        margin-bottom: 1rem;
        /* Space between tasks */
        border-left: 4px solid transparent;
        /* Base for border highlight */
        padding: 15px;
        cursor: pointer;
        text-decoration: none !important;
        /* Remove link underlines */
        display: flex;
        align-items: center;
    }

    .smart-task-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 15px rgba(0, 0, 0, 0.5);
    }

    .smart-task-card .mdi {
        font-size: 28px;
        /* Slightly smaller than main Quick Actions */
        margin-right: 15px;
    }

    /* Specific Border Colors for Visual Separation */
    .task-border-danger {
        border-left-color: #dc3545;
    }

    .task-border-info {
        border-left-color: #17a2b8;
    }

    .task-border-warning {
        border-left-color: #ffc107;
    }

    .task-content h6 {
        color: #ffffff;
        font-weight: 600;
        margin-bottom: 3px;
    }

    .task-content p {
        color: #b0b0b0;
        font-size: 0.85rem;
        margin-bottom: 0;
    }

    /* =================== NEW ALERT WIDGET STYLE (Replacing old table) =================== */
    .alert-widget-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .alert-widget-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 10px;
        margin: 0 -10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        transition: all 0.2s;
    }

    .alert-widget-item:last-child {
        border-bottom: none;
    }

    .alert-widget-item:hover {
        background-color: #262933;
        border-radius: 8px;
    }

    .alert-title {
        color: #ffffff;
        font-weight: 500;
    }

    .alert-status-action {
        display: flex;
        align-items: center;
    }

    .alert-status-action .badge {
        min-width: 90px;
        text-align: center;
        margin-left: 15px;
        transition: background-color 0.2s;
        text-transform: uppercase;
        font-size: 0.75rem;
        padding: 0.5em 0.8em;
        border-radius: 6px;
    }

    .badge-outline-success:hover {
        background-color: #28a745;
        color: #fff !important;
    }

    .badge-outline-danger:hover {
        background-color: #dc3545;
        color: #fff !important;
    }

    .badge-outline-warning:hover {
        background-color: #ffc107;
        color: #1e1f29 !important;
    }
</style>
</head>

<body>
    <div class="row">
        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
            <div class="card simple-kpi-card" style="border-left: 4px solid #17a2b8;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold">TOTAL ENROLMENT</h6>
                    <h3 class="mb-0 text-info"><?php echo number_format($total_students); ?></h3>
                    <p class="text-success mt-2 mb-0 font-weight-medium">Active Students</p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
            <div class="card simple-kpi-card" style="border-left: 4px solid #28a745;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold">ATTENDANCE TODAY</h6>
                    <h3 class="mb-0 text-success"><?php echo $attendance_percentage; ?>%</h3>
                    <p class="text-warning mt-2 mb-0 font-weight-medium"><?php echo number_format($present_today_count); ?> Present <span class="text-danger mt-2 mb-0 font-weight-medium">(<?php echo $absent_today_count; ?> Absent)</span></p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
            <div class="card simple-kpi-card" style="border-left: 4px solid #ffc107;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold">NEW ADMISSIONS (<?php echo $current_month_abbr; ?>)</h6>
                    <h3 class="mb-0 text-warning"><?php echo $admissions_this_month; ?></h3>
                    <p class="text-info mt-2 mb-0 font-weight-medium">Since <?php echo date('F 1'); ?></p>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
            <div class="card simple-kpi-card" style="border-left: 4px solid #dc3545;">
                <div class="card-body">
                    <h6 class="text-muted font-weight-bold">PENDING ACADEMICS</h6>
                    <h3 class="mb-0 text-danger"><?php echo $pending_results; ?></h3>
                    <p class="text-warning mt-2 mb-0 font-weight-medium">Exams & Results</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3 grid-margin stretch-card">
            <a href="add_student.php" class="card action-tile-simple text-white">
                <div class="card-body">
                    <i class="mdi mdi-account-plus mdi-36px text-info"></i>
                    <p class="mt-3 font-weight-bold mb-0 text-white">Add New Student</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 grid-margin stretch-card">
            <a href="view_attendance.php" class="card action-tile-simple text-white">
                <div class="card-body">
                    <i class="mdi mdi-qrcode-scan mdi-36px text-success"></i>
                    <p class="mt-3 font-weight-bold mb-0 text-white">Check Attendance</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 grid-margin stretch-card">
            <a href="marksheetnew.php" class="card action-tile-simple text-white">
                <div class="card-body">
                    <i class="mdi mdi-file-document-box-outline mdi-36px text-warning"></i>
                    <p class="mt-3 font-weight-bold mb-0 text-white">Generate Marksheets</p>
                </div>
            </a>
        </div>
        <div class="col-md-3 grid-margin stretch-card">
            <a href="id card new.php" class="card action-tile-simple text-white">
                <div class="card-body">
                    <i class="mdi mdi-account-badge-horizontal mdi-36px text-primary"></i>
                    <p class="mt-3 font-weight-bold mb-0 text-white">Generate Id Cards</p>
                </div>
            </a>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-info">Staff & Academic Tasks</h4>
                    <div class="d-flex flex-column">
                        <a href="certificatenew.php" class="smart-task-card task-border-warning">
                            <i class="mdi mdi-certificate-outline text-warning"></i>
                            <div class="task-content flex-grow">
                                <h6>Generate Certificates</h6>
                                <p>**<?php echo $pending_certificates; ?>** leaving certificates to print/issue.</p>
                            </div>
                        </a>
                        <a href="id card new.php" class="smart-task-card task-border-info">
                            <i class="mdi mdi-account-badge-horizontal text-info"></i>
                            <div class="task-content flex-grow">
                                <h6>Generate ID Cards</h6>
                                <p>Bulk ID card generation required for new students.</p>
                            </div>
                        </a>

                        <a href="roll_number_list_pdf.php" class="smart-task-card task-border-danger">
                            <i class="mdi mdi-file-pdf-box text-danger"></i>
                            <div class="task-content flex-grow">
                                <h6>Download Roll Number List</h6>
                                <p>Click here to download the PDF</p>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title mb-4 text-warning">System Alerts & Reports</h4>
                    <ul class="alert-widget-list">
                        <li class="alert-widget-item">
                            <span class="alert-title">Daily Attendance Report</span>
                            <div class="alert-status-action">
                                <span class="text-success mr-2 font-weight-bold">Ready</span>
                                <a href="view_attendance.php" class="badge badge-outline-success">View</a>
                            </div>
                        </li>
                        <li class="alert-widget-item">
                            <span class="alert-title">Exams & Results Entry</span>
                            <div class="alert-status-action">
                                <span class="text-danger mr-2 font-weight-bold">Pending</span>
                                <a href="exam_marks.php" class="badge badge-outline-danger">Start Entry</a>
                            </div>
                        </li>
                        <li class="alert-widget-item">
                            <span class="alert-title">Maintenance / Infra</span>
                            <div class="alert-status-action">
                                <span class="text-warning mr-2 font-weight-bold"><?php echo $inventory_alerts; ?> Alerts</span>
                                <a href="#" class="badge badge-outline-warning">Review</a>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        const notyf = new Notyf({
            duration: 3000,
            position: {
                x: 'right',
                y: 'top'
            }
        });

        <?php
        if (isset($_SESSION['login_success'])) {
            echo "notyf.success('Login Successful!');";
            unset($_SESSION['login_success']);
        }
        ?>
    </script>

    <?php include 'include/footer.php'; ?>