<?php
include "include/db.php";
check_login();
if (session_status() == PHP_SESSION_NONE) session_start();

// ---------------- AJAX HANDLER -----------------
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['ajax_action'])) {
    $action = $_POST['ajax_action'];

    // ----- Fetch Students -----
    if ($action == 'filter_students') {
        $class_name = $_POST['class_name'] ?? '';
        if (!$class_name) { exit; }

        $res = mysqli_query($conn, "SELECT id, student_name, exam_roll, father_name FROM students WHERE current_class='".mysqli_real_escape_string($conn,$class_name)."' ORDER BY student_name ASC");
        if (mysqli_num_rows($res) > 0) {
            echo '<form id="idCardForm">
            <table class="table table-dark table-hover table-striped text-white">
                <thead>
                    <tr style="background: linear-gradient(90deg, #198754, #28a745); color: #fff; text-transform: uppercase;">
                        <th><input type="checkbox" id="selectAll"></th>
                        <th class="text-white" >Name</th>
                        <th class="text-white">Exam Roll No</th>
                        <th class="text-white">Father</th>
                    </tr>
                </thead>
                <tbody>';
            
            while($row = mysqli_fetch_assoc($res)){
                echo '<tr>
                <td><div class="form-check">
                    <input class="form-check-input student-checkbox" type="checkbox" name="student_ids[]" value="'.$row['id'].'" id="student_'.$row['id'].'">
                    <label class="form-check-label" for="student_'.$row['id'].'"></label>
                </div></td>
                <td>'.$row['student_name'].'</td>
                <td>'.$row['exam_roll'].'</td>
                <td>'.$row['father_name'].'</td>
                </tr>';
            }

            echo '</tbody></table>
<div class="d-flex justify-content-end mt-3">
    <button type="button" id="generateIDCards" class="btn btn-warning">Generate ID Cards</button>
</div></form>';
        } else {
            echo '<div class="alert alert-warning text-center mt-2">No students found in this class.</div>';
        }
        exit;
    }

    // ----- Generate ID Cards with Template -----
    if ($action == 'generate_idcards') {
        if (!isset($_POST['student_ids']) || !count($_POST['student_ids'])) { echo 'Select at least one student'; exit; }

        $ids = array_map('intval', $_POST['student_ids']);
        $id_list = implode(',', $ids);

        $students = mysqli_query($conn, "SELECT * FROM students WHERE id IN ($id_list)");
        $all_cards = '';

        while($s = mysqli_fetch_assoc($students)) {

            $student_id_no = $s['exam_roll'] ?? 'N/A';
            $school_name = "Government Boys Higher Sec. <br>School Dhilyar";

            // Unique QR container ID for each student
            $qr_id = 'qrCode_'.$s['id']; // ✅ fixed undefined variable

            $qr_data = json_encode([
                "id" => $s['id'],
                "studentId" => $s['exam_roll']
            ]);
            
            $photo = $s['photo'] ?? 'uploads/default.png';

            // Full template HTML with front/back stack & 3-column print layout
            $all_cards .= <<<HTML
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student ID Card</title>
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script> -->
<style>
*{margin:0;padding:0;box-sizing:border-box;}
body{
    font-family:Arial,sans-serif;
    background-color:#f0f0f0;
    display:grid;
    grid-template-columns:repeat(3, 1fr);
    gap:30px;
    justify-items:center;
    padding:20px;
}
.card-pair{
    display:flex;
    flex-direction:column; 
    gap:10px;
}
.id-card{
    width:340px;
    height:200px;
    border-radius:10px;
    box-shadow:0 8px 20px rgba(0,0,0,0.15);
    overflow:hidden;
    position:relative;
    background:linear-gradient(135deg,#e8e8e8 0%,#d0d0d0 100%);
}
.bottom-strip{position:absolute;bottom:0;width:100%;height:8px;background-color:navy;border-radius:0 0 10px 10px;}
@media print{
    body{-webkit-print-color-adjust:exact;print-color-adjust:exact;}
    .id-card{box-shadow:none;}
    @page{size:landscape;margin:0;}
}
.header{position:relative;padding:10px;font-weight:bold;color:white;}
.card-content{
    display:flex;
    gap:12px;
    padding:10px;
    height: calc(100% - 28px);
}
.left-section {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px; /* items ke beech gap */
    margin-top: 10px; /* poore left-section ko upar se neeche shift */
}

.left-section .photo {
    width: 90px;
    height: 80px;
    background-color: #ccc;
    border-radius: 15px;
    overflow: hidden;
    display: flex;
    align-items: center;  /* vertical center */
    justify-content: center; /* horizontal center */
    padding: 4px 0; /* upar-neechay thoda padding */
    box-sizing: border-box; 
}

.left-section .photo img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain; /* ensures no cropping */
    border-radius: 15px;
    margin: 5px 0; /* upar-neechay thoda gap, zyada nahi */
}

.right-section {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    padding-top: 10px;
    padding-bottom: 5px;
}

.info-block { display:flex; flex-direction:column; gap:3px; }
.info-row{display:flex;justify-content:space-between;align-items:center;}
.info-label{font-size:10px;font-weight:bold;color:navy;text-transform:uppercase;}
.info-value{font-size:11px;color:#333;border-bottom:1px solid #ccc;flex:1;margin-left:5px;}
.university-badge{position:absolute;top:0;right:0;width:70px;height:90px;background-color:navy;clip-path: polygon(0 0, 100% 0, 100% 85%, 50% 100%, 0 85%);display:flex;align-items:center;justify-content:center;}
.university-badge img{width:75px;height:75px;object-fit:contain;}
.qr-placeholder{width:65px;height:65px;display:flex;justify-content:center;align-items:center;background-color:#fff;border:1px solid #ccc;margin-right:15px;}
</style>
</head>
<body>

<div class="card-pair">
    <!-- Front Card -->
    <div class="id-card">
        <div class="header" style="background-color:navy;color:white;font-size:15px;line-height:1.3;">
            $school_name
            <div class="university-badge">
                <img src="assets/images/done1.png" alt="School Logo">
            </div>
        </div>
        <div class="card-content">
            <div class="left-section">
                <div class="photo"><img src="$photo" alt="Student Photo"></div>
            </div>
            <div class="right-section">
                <div class="info-block">
                    <div class="info-row"><div class="info-label">ID No:</div><div class="info-value"><b>$student_id_no</b></div></div>
                    <div class="info-row"><div class="info-label">Student Name:</div><div class="info-value"><b>{$s['student_name']}</b></div></div>
                    <div class="info-row"><div class="info-label">Father name:</div><div class="info-value"><b>{$s['father_name']}</b></div></div>
                    <div class="info-row"><div class="info-label">Class:</div><div class="info-value"><b>{$s['current_class']}</b></div></div>
                    <div class="info-row"><div class="info-label">Caste:</div><div class="info-value"><b>{$s['caste']}</b></div></div>
                    <!-- <div class="info-row"><div class="info-label">Gender:</div><div class="info-value">{$s['gender']}</div></div> -->
                </div>
            </div>
        </div>
        <div class="bottom-strip"></div>
    </div>

    <!-- Back Card -->
    <div class="id-card">
        <div class="header" style="background-color:navy;color:white;font-size:14px;text-align:center;border-radius:5px;">Student Smart Card</div>
        <div class="card-content" style="flex-direction:column;padding:10px;gap:8px;">
            <div style="display:flex;flex-direction:row;align-items:flex-start;gap:10px;">
                <div style="flex:1;display:flex;flex-direction:column;gap:10px;">
                    <div><div class="info-label">Date of Birth:</div><div class="info-value"><b>{$s['dob']}</b></div></div>
                    <div><div class="info-label">Emergency Contact:</div><div class="info-value"><b>{$s['phone']}</b></div></div>
                    <div><div class="info-label">Address:</div><div class="info-value"><b>{$s['address']}</b></div></div>


                   <!-- <div style="margin-top: 10px;"> 
                        <div class="info-label" style="font-size:10px; color:#dc3545; border-bottom: none;">Note:</div>
                        <div class="info-value" style="font-size:9px; color:#dc3545; border-bottom: none; font-weight:bold;">
                            Please Bring Your ID Card QR Mandatory for Attendance
                        </div>
                    </div> -->
                </div>
                <div class="qr-placeholder"><div id="$qr_id"></div></div>
            </div>
        </div>
        <div class="bottom-strip"></div>
    </div>
</div>

<script src="assets/js/qrcode.min.js"></script>

<script>
new QRCode(document.getElementById("$qr_id"), {
    text: '$qr_data',
    width: 63,
    height: 63,
    colorDark: "#000000",
    colorLight: "#ffffff",
    correctLevel: QRCode.CorrectLevel.H
});
</script>

</body>
</html>
HTML;
        }

        echo $all_cards;
        exit;
    }
}

include_once 'include/header.php'; 
?>

<!-- Main Content -->
<div class="col-lg-12 grid-margin stretch-card">
    <div class="card shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0;">
        <div class="card shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0; border-radius:12px; overflow:hidden;">
            <div class="card-header" 
                 style="background: linear-gradient(90deg, #198754, #28a745); 
                        border-bottom:2px solid #155d3b; 
                        border-radius:12px 12px 0 0; 
                        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                        transition: all 0.3s;">
                <h4 class="mb-0" style="font-weight:normal; color:#ffffff; letter-spacing:0.5px; text-transform:uppercase;">
                    Generate Student ID Card
                </h4>
            </div>

            <div class="card-body" style="padding:20px;">
                <div class="row mb-4 g-3">
                    <!-- Filter by Class -->
                    <div class="col-md-4">
                        <label class="form-label" style="color:#e0e0e0; font-weight:500;">Filter by Class</label>
                        <select id="classFilter" class="form-control" 
                            style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555; border-radius:8px; padding:8px; transition: all 0.3s;">
                            <option value="">-- Select Class --</option>
                            <?php
                            $class_result = mysqli_query($conn, "SELECT DISTINCT current_class FROM students ORDER BY current_class ASC");
                            while ($class_row = mysqli_fetch_assoc($class_result)) {
                                echo '<option value="' . htmlspecialchars($class_row['current_class']) . '">' . htmlspecialchars($class_row['current_class']) . '</option>';
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <!-- AJAX Student Results Container -->
                <div id="studentResults" class="table-responsive"
                    style="background:#2a2a2a; color:#e0e0e0; border:1px solid #333; border-radius:10px; padding:15px; min-height:300px;">
                    <div class="alert alert-info text-center" 
                         style="background:#2a2a2a; color:#e0e0e0; border:none;">
                        Select a class to load students.
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- jQuery + AJAX Script -->
<!-- <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script> -->
<script>
$(document).ready(function(){

    $('#classFilter').change(function(){
        var class_name = $(this).val();
        if(!class_name){
            $('#studentResults').html('<div class="alert alert-info text-center">Select a class to load students.</div>');
            return;
        }

        $.post('', { ajax_action:'filter_students', class_name: class_name }, function(res){
            $('#studentResults').html(res || '<div class="alert alert-info text-center">No students found.</div>');
        });
    });

    $(document).on('click','#generateIDCards', function(){
        var student_ids = [];
        $('#idCardForm input[name="student_ids[]"]:checked').each(function(){ student_ids.push($(this).val()); });
        if(student_ids.length==0){ alert('Select at least one student'); return; }

        $.post('', { ajax_action:'generate_idcards', student_ids: student_ids }, function(html){
            var w = window.open('', '_blank'); w.document.write(html); w.document.close(); w.focus();
        });
    });

    $(document).on('change','#selectAll',function(){
        var checked=$(this).is(':checked'); $('.student-checkbox').prop('checked',checked);
    });

    $(document).on('change','.student-checkbox',function(){
        if(!$(this).is(':checked')) $('#selectAll').prop('checked',false);
        else $('#selectAll').prop('checked',$('.student-checkbox').length===$('.student-checkbox:checked').length);
    });

});
</script>

<?php include_once 'include/footer.php'; ?>
