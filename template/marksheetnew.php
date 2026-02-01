<?php

ini_set('log_errors', 1);
ini_set('error_log', __DIR__ . '/php_errors.log'); // error log file
error_reporting(E_ALL);
ini_set('display_errors', 0); // Keep 0 for production, use 1 for debugging if needed

include_once 'include/db.php';
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// 2. DATA FETCHING FUNCTION (MODIFIED FOR CORRECT COLUMN NAMES)
// =================================================================
function get_unique_exam_data($conn)
{
    $exams = [];
    $years = [];
    // FIX: Using 'exam_type'
    $sql_exams = "SELECT DISTINCT exam_type FROM student_marks WHERE exam_type IS NOT NULL AND exam_type != '' ORDER BY exam_type ASC";
    $res_exams = mysqli_query($conn, $sql_exams);
    if ($res_exams) {
        while ($row = mysqli_fetch_assoc($res_exams)) {
            $exams[] = htmlspecialchars($row['exam_type']);
        }
    }

    // FIX: Using 'academic_year'
    $sql_years = "SELECT DISTINCT academic_year FROM student_marks WHERE academic_year IS NOT NULL AND academic_year != '0000' ORDER BY academic_year DESC";
    $res_years = mysqli_query($conn, $sql_years);
    if ($res_years) {
        while ($row = mysqli_fetch_assoc($res_years)) {
            $years[] = htmlspecialchars($row['academic_year']);
        }
    }
    return ['exams' => $exams, 'years' => $years];
}
$exam_data = get_unique_exam_data($conn);
// 3. AJAX HANDLER
// =================================================================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_action'])) {
    $ajax_action = $_POST['ajax_action'];

    // --------- Fetch Students (Unchanged) ---------
    if ($ajax_action == 'filter_students') {
        $class_name = $_POST['class_name'] ?? '';
        $search_query = $_POST['search_query'] ?? '';

        // Only fetch students if user selected class or typed search
        if (empty($class_name) && empty($search_query)) {
            echo '';
            exit;
        }

        $sql = "SELECT `id`,`exam_roll`,`student_name`,`father_name`,`current_class`,`status`,`dob` FROM `students` WHERE 1";
        if (!empty($class_name)) $sql .= " AND `current_class`='" . mysqli_real_escape_string($conn, $class_name) . "'";
        if (!empty($search_query)) $sql .= " AND (`student_name` LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%' OR `exam_roll` LIKE '%" . mysqli_real_escape_string($conn, $search_query) . "%')";
        $sql .= " ORDER BY `student_name` ASC LIMIT 100";

        $res = mysqli_query($conn, $sql);
        if (mysqli_num_rows($res) > 0) {
            echo '<form id="marksheetForm">';
            echo '<table class="table table-dark table-hover table-striped text-white">';
            echo '<thead><tr>
            <th>
                <div class="checkbox-wrapper-1">
                    <input id="selectAll" class="substituted" type="checkbox" aria-hidden="true" />
                    <label for="selectAll"></label>
                </div>
            </th>
            <th class="text-white">Name</th>
            <th class="text-white">Exam Roll Number</th>
            <th class="text-white">Father</th>
            <th class="text-white">Class</th>
            <th class="text-white">Status</th>
          </tr></thead><tbody>';

            while ($row = mysqli_fetch_assoc($res)) {
                $status_class = ($row['status'] == 'regular') ? 'bg-success text-dark' : 'bg-danger text-white';
                echo '<tr>
                <td class="checkbox-td">
                    <div class="checkbox-wrapper-1">
                        <input type="checkbox" 
                               class="substituted student-checkbox"
                               name="student_ids[]" 
                               value="' . htmlspecialchars($row['id']) . '" 
                               id="student_' . $row['id'] . '" aria-hidden="true" />
                        <label for="student_' . $row['id'] . '"></label>
                    </div>
                </td>
        
                <td>' . htmlspecialchars($row['student_name']) . '</td>
                <td>' . htmlspecialchars($row['exam_roll']) . '</td>
                <td>' . htmlspecialchars($row['father_name']) . '</td>
                <td>' . htmlspecialchars($row['current_class']) . '</td>
                <td><span class="badge ' . $status_class . '">' . htmlspecialchars($row['status']) . '</span></td>
            </tr>';
            }

            echo '</tbody></table>';
            echo '<button type="button" id="generateMarksheets" class="btn btn-warning mt-2">Generate Marksheets</button>';
            echo '</form>';
        } else {
            echo '<div class="alert alert-warning text-center mt-2">No students found.</div>';
        }
        exit;
    }


    // --------- Generate Marksheets (CRITICALLY MODIFIED) ---------
    if ($ajax_action == 'generate_marksheets') {
        if (isset($_POST['student_ids']) && count($_POST['student_ids']) > 0 && isset($_POST['exam_name']) && isset($_POST['exam_year'])) {

            // Use descriptive variable names for clarity in PHP
            $exam_type = mysqli_real_escape_string($conn, $_POST['exam_name']);
            $academic_year = mysqli_real_escape_string($conn, $_POST['exam_year']);

            if (empty($exam_type) || empty($academic_year)) {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Error: Exam Type aur Academic Year dono select karein.']);
                exit;
            }

            $ids = array_map('intval', $_POST['student_ids']);
            $id_list = implode(',', $ids);

            $sql_students = "SELECT * FROM students WHERE id IN ($id_list)";
            $res_students = mysqli_query($conn, $sql_students);

            $all_marksheets = '';
            while ($student = mysqli_fetch_assoc($res_students)) {
                $student_id = $student['id'];

                // --- FIX: Filter using the correct database columns: exam_type and academic_year
                $sql_marks = "SELECT s.name as subject, sm.marks_obtained, s.total_marks, sm.remarks 
                              FROM student_marks sm 
                              JOIN subjects s ON sm.subject_id=s.id 
                              WHERE sm.student_id=$student_id
                              AND sm.exam_type = '$exam_type' 
                              AND sm.academic_year = '$academic_year'";
                // ----------------------------------------------------------------------

                $res_marks = mysqli_query($conn, $sql_marks);

                $marks_rows = '';
                $total_obtained = 0;
                $total_max = 0;

                // Skip students who don't have marks for the selected exam/year
                if (mysqli_num_rows($res_marks) == 0) {
                    continue;
                }

                while ($mark = mysqli_fetch_assoc($res_marks)) {
                    $max_marks = $mark['total_marks'] > 0 ? $mark['total_marks'] : 100;
                    $marks_rows .= "<tr>
                                        <td>{$mark['subject']}</td>
                                        <td>{$max_marks}</td>
                                        <td>{$mark['marks_obtained']}</td>
                                        <td>{$mark['remarks']}</td>
                                    </tr>";
                    $total_obtained += $mark['marks_obtained'];
                    $total_max += $max_marks;
                }

                $percentage = ($total_max > 0) ? ($total_obtained / $total_max) * 100 : 0;
                $final_grade = ($percentage >= 80) ? 'A-1' : (($percentage >= 70) ? 'A' : (($percentage >= 60) ? 'B' : (($percentage >= 50) ? 'C' : 'F')));

                $template = '
<div class="report-card">
    <img src="assets/images/2logo (1).png" alt="Watermark" class="watermark-img">

   <div class="header">
    <img src="assets/images/2logo (1).png" alt="School Logo" class="logo-top">
    <h1>Government Boys Higher Secondary School Dhilyar</h1>
    <p>Taluka Khipro District Sanghar</p>
</div>

    <div class="student-info">
        <table>
            <tr><td><b>Name:</b> ' . $student['student_name'] . '</td><td><b>Roll No:</b> ' . $student['exam_roll'] . '</td></tr>
            <tr><td><b>Father Name:</b> ' . $student['father_name'] . '</td><td><b>Exam:</b> ' . $exam_type . ' ' . $academic_year . '</td></tr>
            <tr><td><b>Class:</b> ' . $student['current_class'] . '</td><td><b>Year:</b> ' . $academic_year . '</td></tr>
        </table>
    </div>

    <table class="marks">
        <tr><th>Subjects</th><th>Max Marks</th><th>Marks Obtained</th><th>Remarks</th></tr>
        ' . $marks_rows . '
        <tr><td><b>Total</b></td><td><b>' . $total_max . '</b></td><td><b>' . $total_obtained . '</b></td><td>-</td></tr>
    </table>

    <div class="summary">Percentage: ' . number_format($percentage, 2) . '% &nbsp; | &nbsp; Final Grade: ' . $final_grade . '</div>

    <div class="footer-content-container">
<div class="remarks">
    <div class="remarks-box">
            <h4>Teachers Remarks</h4>
<p>Excellent performance in academics and extra-curricular activities. Shows great interest in learning and asks insightful questions. Consistently completes assignments on time with accuracy.</p>
            </div>
    <div class="stamp-box">Official School Stamp</div>
</div>

        <div class="sign-row">
            <div class="sign"><div class="line"></div><label>Class Teacher</label></div>
            <div class="sign headmaster"><div class="line"></div><label>Headmaster</label></div>
            <div class="sign"><div class="line"></div><label>Date</label></div>
        </div>
    </div>
</div>';
                $all_marksheets .= $template;
            }

            echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Marksheets (' . $exam_type . ' ' . $academic_year . ')</title>
 <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <style>
/* CSS STYLES */
.checkbox-wrapper-1 *,
.checkbox-wrapper-1 ::after,
.checkbox-wrapper-1 ::before {
  box-sizing: border-box;
}
.checkbox-wrapper-1 [type=checkbox].substituted {
  margin: 0;
  width: 0;
  height: 0;
  display: inline;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
}
.checkbox-wrapper-1 [type=checkbox].substituted + label:before {
  content: "";
  display: inline-block;
  vertical-align: top;
  height: 1.15em;
  width: 1.15em;
  margin-right: 0.6em;
  color: rgba(0, 0, 0, 0.275);
  border: solid 0.06em;
  box-shadow: 0 0 0.04em, 0 0.06em 0.16em -0.03em inset, 0 0 0 0.07em transparent inset;
  border-radius: 0.2em;
  background: url(\'data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xml:space="preserve" fill="white" viewBox="0 0 9 9"><rect x="0" y="4.3" transform="matrix(-0.707 -0.7072 0.7072 -0.707 0.5891 10.4702)" width="4.3" height="1.6" /><rect x="2.2" y="2.9" transform="matrix(-0.7071 0.7071 -0.7071 -0.7071 12.1877 2.9833)" width="6.1" height="1.7" /></svg>\') no-repeat center, white;
  background-size: 0;
  will-change: color, border, background, background-size, box-shadow;
  transform: translate3d(0, 0, 0);
  transition: color 0.1s, border 0.1s, background 0.15s, box-shadow 0.1s;
}
.checkbox-wrapper-1 [type=checkbox].substituted:enabled:active + label:before,
.checkbox-wrapper-1 [type=checkbox].substituted:enabled + label:active:before {
  box-shadow: 0 0 0.04em, 0 0.06em 0.16em -0.03em transparent inset, 0 0 0 0.07em rgba(0, 0, 0, 0.1) inset;
  background-color: #f0f0f0;
}
.checkbox-wrapper-1 [type=checkbox].substituted:checked + label:before {
  background-color: #3B99FC;
  background-size: 0.75em;
  color: rgba(0, 0, 0, 0.075);
}
.checkbox-wrapper-1 [type=checkbox].substituted:checked:enabled:active + label:before,
.checkbox-wrapper-1 [type=checkbox].substituted:checked:enabled + label:active:before {
  background-color: #0a7ffb;
  color: rgba(0, 0, 0, 0.275);
}
.checkbox-wrapper-1 [type=checkbox].substituted:focus + label:before {
  box-shadow: 0 0 0.04em, 0 0.06em 0.16em -0.03em transparent inset, 0 0 0 0.07em rgba(0, 0, 0, 0.1) inset, 0 0 0 3.3px rgba(65, 159, 255, 0.55), 0 0 0 5px rgba(65, 159, 255, 0.3);
}
.checkbox-wrapper-1 [type=checkbox].substituted:focus:active + label:before,
.checkbox-wrapper-1 [type=checkbox].substituted:focus + label:active:before {
  box-shadow: 0 0 0.04em, 0 0.06em 0.16em -0.03em transparent inset, 0 0 0 0.07em rgba(0, 0, 0, 0.1) inset, 0 0 0 3.3px rgba(65, 159, 255, 0.55), 0 0 0 5px rgba(65, 159, 255, 0.3);
}
.checkbox-wrapper-1 [type=checkbox].substituted:disabled + label:before {
  opacity: 0.5;
}

.checkbox-wrapper-1 [type=checkbox].substituted.dark + label:before {
  color: rgba(255, 255, 255, 0.275);
  background-color: #222;
  background-image: url(\'data:image/svg+xml;charset=UTF-8,<svg xmlns="http://www.w3.org/2000/svg" version="1.1" xml:space="preserve" fill="rgba(34, 34, 34, 0.999)" viewBox="0 0 9 9"><rect x="0" y="4.3" transform="matrix(-0.707 -0.7072 0.7072 -0.707 0.5891 10.4702)" width="4.3" height="1.6" /><rect x="2.2" y="2.9" transform="matrix(-0.7071 0.7071 -0.7071 -0.7071 12.1877 2.9833)" width="6.1" height="1.7" /></svg>\');
}
.checkbox-wrapper-1 [type=checkbox].substituted.dark:enabled:active + label:before,
.checkbox-wrapper-1 [type=checkbox].substituted.dark:enabled + label:active:before {
  background-color: #444;
  box-shadow: 0 0 0.04em, 0 0.06em 0.16em -0.03em transparent inset, 0 0 0 0.07em rgba(255, 255, 255, 0.1) inset;
}
.checkbox-wrapper-1 [type=checkbox].substituted.dark:checked + label:before {
  background-color: #a97035;
  color: rgba(255, 255, 255, 0.075);
}
.checkbox-wrapper-1 [type=checkbox].substituted.dark:checked:enabled:active + label:before,
.checkbox-wrapper-1 [type=checkbox].substituted.dark:checked:enabled + label:active:before {
  background-color: #c68035;
  color: rgba(0, 0, 0, 0.275);
}
.checkbox-wrapper-1 [type=checkbox].substituted + label {
  -webkit-user-select: none;
  user-select: none;
}

body { 
    font-family: "Calibri", "Trebuchet MS", Verdana, Arial, sans-serif; 
    margin:0; 
    padding:0; 
    background:#f7f7f7; 
    color:#222; 
}
    

.checkbox-wrapper-19 {
  box-sizing: border-box;
  --background-color: #1e1e1e;
  --checkbox-height: 22px;
}

.checkbox-wrapper-19 input[type=checkbox] {
  display: none;
}

.checkbox-wrapper-19 .check-box {
  height: var(--checkbox-height);
  width: var(--checkbox-height);
  background-color: transparent;
  border: calc(var(--checkbox-height) * .1) solid #888;
  border-radius: 5px;
  position: relative;
  display: inline-block;
  cursor: pointer;
  transition: border-color ease 0.2s;
}

/* Tick animation */
.checkbox-wrapper-19 .check-box::before,
.checkbox-wrapper-19 .check-box::after {
  position: absolute;
  height: 0;
  width: calc(var(--checkbox-height) * .2);
  background-color: #34b93d;
  display: inline-block;
  content: " ";
  border-radius: 3px;
  transform-origin: left top;
}

.checkbox-wrapper-19 .check-box::before {
  top: calc(var(--checkbox-height) * .72);
  left: calc(var(--checkbox-height) * .41);
  transform: rotate(-135deg);
}

.checkbox-wrapper-19 .check-box::after {
  top: calc(var(--checkbox-height) * .37);
  left: calc(var(--checkbox-height) * .05);
  transform: rotate(-45deg);
}

.checkbox-wrapper-19 input[type=checkbox]:checked + .check-box {
  border-color: #34b93d;
}
.checkbox-wrapper-19 input[type=checkbox]:checked + .check-box::after {
  height: calc(var(--checkbox-height) / 2);
  animation: dothabottomcheck-19 0.2s ease forwards;
}
.checkbox-wrapper-19 input[type=checkbox]:checked + .check-box::before {
  height: calc(var(--checkbox-height) * 1.2);
  animation: dothatopcheck-19 0.4s ease forwards;
}

/* Animations */
@keyframes dothabottomcheck-19 {
  from { height: 0; }
  to { height: calc(var(--checkbox-height) / 2); }
}
@keyframes dothatopcheck-19 {
  0%, 50% { height: 0; }
  100% { height: calc(var(--checkbox-height) * 1.2); }
}



.report-card{ 
    width:210mm; 
    min-height:297mm; 
    margin:5px auto; 
    padding:10mm; 
    border:2px solid #555; 
    border-radius:12px; 
    position:relative; 
    display:flex; 
    flex-direction:column; 
    page-break-after:always; 
    background:#fff;
    box-shadow:0 6px 18px rgba(0,0,0,0.1);
}

.watermark-img{ 
    position:absolute; 
    top:50%; 
    left:50%; 
    transform:translate(-50%, -50%); 
    width:350px; 
    opacity:0.18; 
    z-index:0; 
    pointer-events:none; 
}

.header{
    text-align:center; 
    border-bottom:3px solid #2b7cff; 
    padding-bottom:10px; 
    margin-bottom:12px; 
    z-index:1; 
    position:relative; 
    top:-5px;
}
.header img.logo-top{ 
    width:130px; 
    display:block; 
    margin:0 auto 12px; 
    position:relative; 
    top:-3px; 
}
.header h1{ 
    color:#2b7cff; 
    font-size:28px; 
    font-weight:bold;
    margin-bottom:5px; 
}
.header p { 
    font-size:15px; 
    color:#2b7cff; 
    margin:2px; 
    font-weight:600; 
}
.header .exam-title-display {
    font-size: 18px;
    color: #444;
    margin-top: 10px;
    font-weight: 600;
}

.student-info{ 
    margin-top:0px; 
}
.student-info table{ 
    width:100%; 
    border-collapse:collapse; 
    margin-bottom:12px; 
    font-size:15px;
}
.student-info td{ 
    padding:8px 12px; 
    border-bottom:1px solid #eee; 
}

table.marks{ 
    width:100%; 
    border-collapse:collapse; 
    margin-bottom:18px; 
    font-size:15px;
}
table.marks th, table.marks td{ 
    border:1px solid #ccc; 
    padding:9px; 
    text-align:center; 
}
table.marks th{ 
    background:#2b7cff; 
    color:#fff; 
    font-weight:bold; 
}
table.marks tr:nth-child(even) td{ 
    background:#f1f7ff; 
}
table.marks tr.total-row td{ 
    background:#2b7cff; 
    color:#fff; 
    font-weight:bold; 
    font-size:16px; 
}

.summary{ 
    font-size:16px; 
    font-weight:bold; 
    text-align:center; 
    margin:12px 0; 
    color:#333; 
}

.footer-content-container{ 
    margin-top:auto; 
    flex-shrink:0; 
    display:flex; 
    flex-direction:column; 
}
.remarks{ 
    display:flex; 
    justify-content:space-between; 
    gap:20px; 
    margin-bottom:10px; 
}
.remarks-box{ 
    flex:1; 
    border:1px solid #ddd; 
    padding:14px; 
    min-height:90px; 
    font-size:14px; 
    border-radius:10px; 
    background:#fdfdfd; 
}
.remarks-box h4{ 
    margin:0 0 8px 0; 
    color:#2b7cff; 
    font-size:16px; 
    text-align:center; 
    font-weight:bold; 
}
.stamp-box{ 
    width:140px; 
    height:140px; 
    border:2px dashed #aaa; 
    border-radius:6px; 
    display:flex; 
    align-items:center; 
    justify-content:center; 
    font-size:12px; 
    color:#999; 
    background:rgba(250,250,250,0.7); 
}

.sign-row{ 
    display:flex; 
    justify-content:space-between; 
    gap:15px; 
    padding-top:50px; 
} 
.sign{text-align:center; flex:1; }
.sign .line{ border-top:1px solid #333; width:150px; margin:0 auto; height:5px; }
.sign label{ display:block; font-size:13px; color:#333; margin-top:4px; }

.headmaster label{ font-weight:bold; color:#111; }

@media print{ 
    .report-card{ page-break-after:always; } 
    .report-card:last-child { page-break-after:avoid; } 
}
</style>

</head><body>' . $all_marksheets . '</body></html>';
            exit;
        }
    }
}
?>

<?php include_once 'include/header.php'; ?>

<style>
    /* Style only the <td> containing the checkbox */
    .checkbox-td {
        text-align: center;
        vertical-align: middle;
    }

    .checkbox-wrapper-1 {
        display: inline-block;
        margin: 0;
    }

    .checkbox-wrapper-1 [type=checkbox].substituted+label:before {
        margin-right: 0;
    }
</style>

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0; border-radius:12px; overflow:hidden;">
        <div class="card-header"
            style="background: linear-gradient(90deg, #198754, #28a745); 
                    border-bottom:2px solid #155d3b; 
                    border-radius:12px 12px 0 0; 
                    box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                    transition: all 0.3s;">
            <h4 class="mb-0" style="font-weight:normal; color:#ffffff; letter-spacing:0.5px; text-transform:uppercase;">
                Generate Student Marksheets
            </h4>
        </div>

        <div class="card-body" style="padding:20px;">
            <div class="row mb-4 g-3">

                <div class="col-md-3">
                    <label class="form-label" style="color:#e0e0e0; font-weight:500;">Filter by Exam</label>
                    <select id="examFilter" class="form-control"
                        style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555; border-radius:8px; padding:8px; transition: all 0.3s;">
                        <option value="">-- Select Exam --</option>
                        <?php
                        foreach ($exam_data['exams'] as $exam) {
                            echo '<option value="' . $exam . '">' . $exam . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label" style="color:#e0e0e0; font-weight:500;">Filter by Year</label>
                    <select id="yearFilter" class="form-control"
                        style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555; border-radius:8px; padding:8px; transition: all 0.3s;">
                        <option value="">-- Select Year --</option>
                        <?php
                        foreach ($exam_data['years'] as $year) {
                            echo '<option value="' . $year . '">' . $year . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label" style="color:#e0e0e0; font-weight:500;">Filter by Class</label>
                    <select id="classFilter" class="form-control"
                        style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555; border-radius:8px; padding:8px; transition: all 0.3s;">
                        <option value="">-- Select Class --</option>
                        <?php
                        $class_query = "SELECT DISTINCT current_class FROM students ORDER BY current_class ASC";
                        $class_result = mysqli_query($conn, $class_query);
                        while ($class_row = mysqli_fetch_assoc($class_result)) {
                            echo '<option value="' . htmlspecialchars($class_row['current_class']) . '">' . htmlspecialchars($class_row['current_class']) . '</option>';
                        }
                        ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label" style="color:#e0e0e0; font-weight:500;">Search Student</label>
                    <input type="text" id="searchBox" class="form-control" placeholder="Search by Name or Roll No"
                        style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555; border-radius:8px; padding:8px; transition: all 0.3s;">
                </div>
            </div>

            <div id="studentResults" class="table-responsive"
                style="background:#2a2a2a; color:#e0e0e0; border:1px solid #333; border-radius:10px; padding:15px; min-height:300px;">
                <div class="alert alert-info text-center"
                    style="background:#2a2a2a; color:#e0e0e0; border:none;">
                    Please select a Class or enter a Search query to view students.
                </div>
            </div>
        </div>
    </div>
</div>


<script>
    $(document).ready(function() {
        function fetchStudents() {
            // Function logic to filter students by class/search
            $.post('', {
                ajax_action: 'filter_students',
                class_name: $('#classFilter').val(),
                search_query: $('#searchBox').val()
            }, function(res) {
                if (res.trim() === '') {
                    $('#studentResults').html('<div class="alert alert-info text-center" style="background:#2a2a2a; color:#e0e0e0; border:none;">No students found.</div>');
                } else {
                    $('#studentResults').html(res);
                }
            });
        }

        // Fetch students on filter/search change
        $(document).on('change keyup', '#classFilter,#searchBox', fetchStudents);

        // Generate Marksheets button - MODIFIED to pass Exam/Year
        $(document).on('click', '#generateMarksheets', function() {
            var student_ids = [];
            var exam_name = $('#examFilter').val(); // Gets value for 'exam_type'
            var exam_year = $('#yearFilter').val(); // Gets value for 'academic_year'

            // Validation check added
            if (exam_name === '' || exam_year === '') {
                alert('Please Select Exam & Year');
                return;
            }

            $('#marksheetForm input[name="student_ids[]"]:checked').each(function() {
                student_ids.push($(this).val());
            });

            if (student_ids.length == 0) {
                alert('Select at least one student');
                return;
            }

            // AJAX: Send student IDs, exam_name, and exam_year (using HTML IDs) to the PHP handler
            $.post('', {
                ajax_action: 'generate_marksheets',
                student_ids: student_ids,
                exam_name: exam_name, // PHP will read this as $exam_type
                exam_year: exam_year // PHP will read this as $academic_year
            }, function(html) {
                // Check for potential JSON error response from PHP
                if (html.startsWith('{')) {
                    try {
                        var response = JSON.parse(html);
                        if (response.success === false) {
                            alert(response.message);
                            return;
                        }
                    } catch (e) {
                        // If parsing fails, treat it as a full HTML page
                    }
                }

                var w = window.open('', '_blank');
                w.document.write(html);
                w.document.close();
                w.focus();
            });
        });

        // Select All toggle
        $(document).on('change', '#selectAll', function() {
            var checked = $(this).is(':checked');
            $('.student-checkbox').prop('checked', checked);
        });

        // Uncheck Select All if any checkbox unchecked
        $(document).on('change', '.student-checkbox', function() {
            if (!$(this).is(':checked')) {
                $('#selectAll').prop('checked', false);
            } else {
                var allChecked = $('.student-checkbox').length === $('.student-checkbox:checked').length;
                $('#selectAll').prop('checked', allChecked);
            }
        });
    });
</script>

<?php include_once 'include/footer.php'; ?>