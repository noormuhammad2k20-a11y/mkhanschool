<?php
include "include/db.php";
check_login();
if (session_status() == PHP_SESSION_NONE) session_start();

// ================= AJAX HANDLER =================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_action'])) {
    $ajax_action = $_POST['ajax_action'];

    // --------- Fetch Students by Class ---------
    if ($ajax_action == 'filter_students') {
        $class_name = $_POST['class_name'] ?? '';
        if (empty($class_name)) {
            echo '';
            exit;
        }

        $sql = "SELECT id, student_name, father_name, gr_no FROM students WHERE current_class='" . mysqli_real_escape_string($conn, $class_name) . "' ORDER BY student_name ASC";
        $res = mysqli_query($conn, $sql);

        if (mysqli_num_rows($res) > 0) {
            echo '<form id="certificateForm"><table class="table table-dark table-hover table-striped text-white">
            <thead><tr>
                <th><input type="checkbox" id="selectAll"></th>
                <th>Name</th><th>GR No</th><th>Father</th>
            </tr></thead><tbody>';

            while ($row = mysqli_fetch_assoc($res)) {
                echo '<tr>
                <td><div class="form-check">
                    <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="' . $row['id'] . '" id="student_' . $row['id'] . '">
                    <label class="form-check-label" for="student_' . $row['id'] . '"></label>
                </div></td>
                <td>' . $row['student_name'] . '</td>
                <td>' . $row['gr_no'] . '</td>
                <td>' . $row['father_name'] . '</td>
                </tr>';
            }

            echo '</tbody></table>
            <button type="button" id="generateCertificates" class="btn btn-warning mt-2">Generate Certificate</button></form>';
        } else {
            echo '<div class="alert alert-warning text-center mt-2">No students found in this class.</div>';
        }
        exit;
    }

    // --------- Generate Certificates ---------
    if ($ajax_action == 'generate_certificates') {
        if (!isset($_POST['student_ids']) || count($_POST['student_ids']) == 0) {
            echo '<div class="alert alert-danger">Select at least one student</div>';
            exit;
        }

        $ids = array_map('intval', $_POST['student_ids']);
        $id_list = implode(',', $ids);
        $res_students = mysqli_query($conn, "SELECT * FROM students WHERE id IN ($id_list)");

        // Fetch default settings
        $settingQuery = "SELECT default_leaving_date, default_progress FROM settings LIMIT 1";
        $settingResult = mysqli_query($conn, $settingQuery);
        $settings = mysqli_fetch_assoc($settingResult);
        $defaultDate = $settings['default_leaving_date'] ?? date("Y-m-d");
        $defaultProgress = $settings['default_progress'] ?? 'Good';

        $all_certificates = '';
        while ($student = mysqli_fetch_assoc($res_students)) {
            // Fetch leaving certificate data
            $lcResult = mysqli_query($conn, "SELECT * FROM students_leaving_certificates WHERE student_id={$student['id']} LIMIT 1");

            if ($lcResult && mysqli_num_rows($lcResult) > 0) {
                $lc = mysqli_fetch_assoc($lcResult);
                $leaving_date = $lc['leaving_date'] ?? $defaultDate;
                $progress = $lc['progress'] ?? $defaultProgress;
                $reason_leaving = $lc['reason_of_leaving'];
                $remarks = $lc['remarks'];
                // $issue_date = $lc['issue_date'] ?? date("Y-m-d");
                $certificate_no = $lc['certificate_no'] ?? ('GBHSD-' . str_pad($student['id'], 3, '0', STR_PAD_LEFT));
            } else {
                // Auto-generate if not exists
                $gender = strtolower($student['gender']);
                $reason_leaving = ($gender == 'female')
                    ? "She will Continue his Education Elsewhere."
                    : "He will Continue his Education Elsewhere.";

                $progress_options = ['Good', 'Satisfactory'];
                $progress = $progress_options[array_rand($progress_options)];

                $remarkResult = mysqli_query($conn, "SELECT remark_text FROM remarks_list ORDER BY RAND() LIMIT 1");
                $remarks = mysqli_fetch_assoc($remarkResult)['remark_text'] ?? 'Good performance';

                $leaving_date = $defaultDate;
                // $issue_date = date("Y-m-d");
                $certificate_no = 'GBHSD-' . str_pad($student['id'], 3, '0', STR_PAD_LEFT);

                // Insert auto-generated record
                $insertQuery = "INSERT INTO students_leaving_certificates
                    (student_id, leaving_date, progress, reason_of_leaving, remarks, certificate_no)
                    VALUES ({$student['id']}, '$leaving_date', '$progress', '$reason_leaving', '$remarks', '$certificate_no')";
                mysqli_query($conn, $insertQuery);
            }

            // ------------------- Certificate HTML -------------------
            $all_certificates .= '
            <div class="certificate">
                <img src="assets/images/1logo.png" class="watermark-img">
                <div class="header">
                    <img src="assets/images/2logo.png" style="width:150px; height:auto; margin-bottom:-10px;">
                    <div class="header-text">
                        <h2>Government Boys Higher Secondary School Dhilyar</h2>
                        <p class="center-text">Taluka Khipro District Sanghar</p>
                        <h3>School Leaving Certificate</h3>
                    </div>
                </div>
                <div class="details">
                    <div class="section-title">Student Details</div>
                    <table>
                        <tr>
                        <td><label>Certificate No:</label> <span>'.$certificate_no.'</span></td>
                        <td><label>GR No:</label> <span>' . $student['gr_no'] . '</span></td>
                        </tr>
                        <tr>
                        <td><label>Student Name:</label> <span>' . $student['student_name'] . '</span></td>
                        <td><label>Father Name:</label> <span>' . $student['father_name'] . '</span></td>
                        </tr>
                        <tr>
                        <td><label>Caste:</label> <span>' . $student['caste'] . '</span></td>
                        <td><label>Religion:</label> <span>' . $student['religion'] . '</span></td>
                        </tr>
                        <tr>
                        <td><label>Place of Birth:</label> <span>' . ($student['placeofbirth'] ?? 'N/A') . '</span></td>
                        <td><label>Date of Birth:</label> <span>' . $student['dob'] . '</span></td>
                        </tr>
                            <td><label>Name of Previous School:</label> <span>' . $student['previous_school'] . '</span></td></tr>
                    </table>
                    <div class="section-title">Admission Details</div>
                    <table>
                        <tr><td><label>Date of Admission:</label> <span>' . $student['admission_date'] . '</span></td>
                            <td><label>Class of Admission:</label> <span>' . $student['class_admitted'] . '</span></td></tr>
                        <tr><td><label>Studying in Class:</label> <span>' . $student['current_class'] . '</span></td>
                            <td><label>Since When:</label> <span>' . $student['admission_date'] . '</span></td></tr>
                    </table>
                    <div class="section-title">Leaving Details</div>
                    <table>
                        <tr>
                            <td><label>Date of School Leaving:</label> <span>' . date('d-m-Y', strtotime($leaving_date)) . '</span></td>
                         <td><label>Progress:</label> <span>' . $progress . '</span></td>
                            </tr>
                        <tr>
                           
                            
                        </tr>
                        <tr>
                        <td><label>Reason of Leaving:</label> <span>' . $reason_leaving . '</span></td>
                            <td><label>Remarks:</label> <span>' . $remarks . '</span></td>
                        </tr>
                    </table>
                </div>
                <div class="signatures">
                    <div class="sign-box"><div class="line"></div><label>Class Teacher</label></div>
                    <div class="sign-box"><div class="line"></div><label>Headmaster</label></div>
                    <div class="sign-box"><div class="stamp-square">Official Stamp</div></div>
                </div>
            </div>';
        }

        echo '<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Certificates</title>
        <style>
            body{font-family:Georgia, serif; background:#fff; margin:0; padding:0;}
            .certificate{width:880px; max-width:100%; margin:20px auto; background:#fff; padding:40px 30px 60px 30px; border:4px solid #1f3d7a; border-radius:15px; box-shadow:0 10px 25px rgba(0,0,0,0.15); position:relative; min-height:1050px;}
            .watermark-img{position:absolute; top:50%; left:50%; transform:translate(-50%,-50%); width:350px; opacity:0.18; z-index:0; pointer-events:none;}
            .header{display:flex; flex-direction:column; align-items:center; margin-bottom:20px; position:relative; z-index:1;}
            .header img{width:150px; height:auto; margin-bottom:2px;}
            .header-text h2{font-size:32px; color:#1f3d7a; margin:0; letter-spacing:1px; text-align:center;}
            .header-text h3{font-size:20px; color:#34495e; font-weight:bold; margin:5px 0 0 0; text-align:center;}
            .center-text {text-align:center; font-size:16px; color:#1f3d7a; font-weight:800;}
            .section-title{font-size:20px; color:#1f3d7a; border-bottom:2px solid #1f3d7a; background:rgba(31,61,122,0.05); padding:4px 8px; border-radius:4px; margin-top:20px;}
            .details table{width:100%; border-collapse: collapse; margin-bottom:15px;}
            .details td{padding:8px 10px; vertical-align:top; border-bottom:1px dotted #ccc; width:50%;}
            .details label{font-weight:bold; color:#1f3d7a; display:inline-block;}
            .details span{color:#2c3e50;}
            .signatures{display:flex; justify-content:space-between; margin-top:70px; position:relative; z-index:1;}
            .sign-box{text-align:center;}
            .sign-box .line{border-top:2px solid #1f3d7a; margin-bottom:6px; width:180px; margin-left:auto; margin-right:auto; height:4px;}
            .stamp-square {width:200px; height:80px; border:3px dashed #1f3d7a; display:flex; align-items:center; justify-content:center; font-size:12px; color:#1f3d7a; background:rgba(31,61,122,0.05); margin-bottom: 4px;}
            @page {size: A4 portrait; margin: 10mm;}
            @media print {body{background:#fff !important;margin:0;padding:0;} .certificate{width:190mm; min-height:277mm; padding:15px 20px; margin:0 auto; box-shadow:none; page-break-inside:avoid; overflow:hidden;}}
        </style></head><body>' . $all_certificates . '</body></html>';
        exit;
    }
}
?>

<?php include_once 'include/header.php'; ?>
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0;">
        <div class="card-header" style="background:#0d6efd; border-bottom:2px solid #555;">
            <h4 class="mb-0" style="color:#ffffff; font-weight:bold;">Generate Student Certificate</h4>
        </div>
        <div class="card-body">
            <div class="row mb-4 g-3">
                <div class="col-md-4">
                    <label class="form-label" style="color:#e0e0e0;">Filter by Class</label>
                    <select id="classFilter" class="form-control" style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555;">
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
            </div>
            <div id="studentResults" class="table-responsive" style="background:#2a2a2a; color:#e0e0e0; border:1px solid #333; padding:10px; border-radius:6px; min-height:300px;">
                <div class="alert alert-info text-center" style="background:#2a2a2a; color:#e0e0e0; border:none;">Select a class to load students.</div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        function fetchStudents() {
            $.post('', {
                ajax_action: 'filter_students',
                class_name: $('#classFilter').val()
            }, function(res) {
                $('#studentResults').html(res || '<div class="alert alert-info text-center" style="background:#2a2a2a; color:#e0e0e0; border:none;">No students found.</div>');
            });
        }
        $(document).on('change', '#classFilter', fetchStudents);

        $(document).on('click', '#generateCertificates', function() {
            var student_ids = [];
            $('#certificateForm input[name="student_ids[]"]:checked').each(function() {
                student_ids.push($(this).val());
            });
            if (student_ids.length == 0) {
                alert('Select at least one student');
                return;
            }
            $.post('', {
                ajax_action: 'generate_certificates',
                student_ids: student_ids
            }, function(html) {
                var w = window.open('', '_blank');
                w.document.write(html);
                w.document.close();
                w.focus();
            });
        });

        $(document).on('change', '#selectAll', function() {
            var checked = $(this).is(':checked');
            $('.student-checkbox').prop('checked', checked);
        });

        $(document).on('change', '.student-checkbox', function() {
            if (!$(this).is(':checked')) {
                $('#selectAll').prop('checked', false);
            } else {
                $('#selectAll').prop('checked', $('.student-checkbox').length === $('.student-checkbox:checked').length);
            }
        });
    });
</script>
<?php include_once 'include/footer.php'; ?>