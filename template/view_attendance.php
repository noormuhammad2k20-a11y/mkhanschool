<?php
include 'include/db.php';

// =====================
// Date handling
// =====================
$date = isset($_GET['date']) ? $_GET['date'] : date("Y-m-d");

// =====================
// AJAX handler for marking present (today only)
// =====================
if(isset($_POST['student_id'])){
    $student_id = (int)$_POST['student_id'];
    $time = date("H:i:s");
    $today = date("Y-m-d");
    $conn->query("INSERT INTO attendance(student_id,date,status,time)
                  VALUES($student_id,'$today','Present','$time')
                  ON DUPLICATE KEY UPDATE status='Present', time='$time'");
    echo json_encode(['success'=>true,'time'=>$time]);
    exit;
}

// =====================
// Fetch distinct classes
// =====================
$classes = $conn->query("SELECT DISTINCT current_class FROM students ORDER BY current_class ASC");
$classOptions = [];
while($c = $classes->fetch_assoc()){
    $classOptions[] = $c['current_class'];
}

// =====================
// Filters
// =====================
$classFilter = isset($_GET['class']) ? $_GET['class'] : '';
$showAbsent = isset($_GET['absent']) ? true : false;

// =====================
// =====================
// Fetch students based on filters (LIMIT 10)
// =====================
if($showAbsent){
    // Only absent students for selected date
    $query = "
    SELECT s.id, s.exam_roll, s.student_name, s.father_name, s.current_class,
           IFNULL(a.status,'Absent') AS status, IFNULL(a.time,'--') AS time
    FROM students s
    LEFT JOIN attendance a ON s.id = a.student_id AND a.date='$date'
    ".($classFilter ? "WHERE s.current_class='$classFilter' AND (a.status IS NULL OR a.status='Absent')" : "WHERE a.status IS NULL OR a.status='Absent'")."
    ORDER BY s.current_class, s.student_name
    LIMIT 10
    ";
} else {
    // Only present students for selected date
    $query = "
    SELECT s.id, s.exam_roll, s.student_name, s.father_name, s.current_class,
           a.status, a.time
    FROM students s
    INNER JOIN attendance a ON s.id = a.student_id AND a.date='$date' AND a.status='Present'
    ".($classFilter ? "WHERE s.current_class='$classFilter'" : "")."
    ORDER BY s.current_class, s.student_name
    LIMIT 10
    ";
}

$result = $conn->query($query);

include 'include/header.php';
?>

<div class="container my-4">
    <div class="card shadow-lg bg-dark text-light">
    <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
    <h4 class="mb-0">Attendance for <?php echo $date; ?></h4>
    <div>
        <!-- Download Present button -->
        <a href="download_attendance.php?download=Present<?php echo $classFilter ? '&class='.$classFilter : ''; ?>&date=<?php echo $date; ?>" class="btn btn-primary btn-medium">Download Present</a>

        <!-- Download Absent button -->
        <a href="download_attendance.php?download=Absent<?php echo $classFilter ? '&class='.$classFilter : ''; ?>&date=<?php echo $date; ?>" class="btn btn-danger btn-medium">Download Absent</a>

        <!-- Existing Download PDF (All) -->
        <a href="download_attendance.php?download=All<?php echo $classFilter ? '&class='.$classFilter : ''; ?>&date=<?php echo $date; ?>" class="btn btn-info btn-medium">Download PDF</a>
    </div>
</div>

        <div class="card-body">

            <div class="row mb-3 align-items-center">
            <div class="col-md-3">
                    <form method="GET">
                        <label>Filter by Class:</label>
                        <select name="class" class="form-select" onchange="this.form.submit()">
                            <option value="">-- All Classes --</option>
                            <?php foreach($classOptions as $cls){
                                $selected = ($classFilter == $cls) ? 'selected' : '';
                                echo "<option value='$cls' $selected>$cls</option>";
                            } ?>
                        </select>
                    </form>
                </div>

                <div class="col-md-3">
                    <label>Select Date:</label>
                    <input type="date" class="form-control" value="<?php echo $date; ?>" onchange="location.href='view_attendance.php?date='+this.value<?php echo $classFilter ? '+\'&class='.$classFilter.'\'' : ''; ?>;">
                </div>
                
            </div>

            <div class="table-responsive">
                <?php if($result->num_rows > 0): ?>
                    <table id="attendanceTable" class="table table-bordered table-striped text-light" >
                    <thead class="table-dark table-striped">
                        <tr>
                            <th class="text-white">Serial</th>
                            <th class="text-white">Exam Roll</th>
                            <th class="text-white">Student Name</th>
                            <th class="text-white">Father Name</th>
                            <th class="text-white">Class</th>
                            <th class="text-white">Status</th>
                            <th class="text-white">Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i=1;
                        while($row = $result->fetch_assoc()){
                            $color = ($row['status']=='Present') ? '#6471' : '#7657';
                            echo "<tr style='background-color:$color'>
                                <td>$i</td>
                                <td>{$row['exam_roll']}</td>
                                <td>{$row['student_name']}</td>
                                <td>{$row['father_name']}</td>
                                <td>{$row['current_class']}</td>
                                <td>{$row['status']}</td>
                                <td>{$row['time']}</td>
                            </tr>";
                            $i++;
                        }
                        ?>
                    </tbody>
                </table>
                <?php else: ?>
                    <div class="alert alert-warning text-center">No students <?php echo $showAbsent ? 'absent' : 'present'; ?> on this date.</div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>


<script>
$(document).ready(function(){
    $('#attendanceTable').DataTable({
    pageLength: 10,
    lengthChange: false,
    ordering: true,
    order: [[4,'asc'],[2,'asc']],
    destroy: true
});

    // Auto-refresh only if today is selected and showing present
    if("<?php echo $date; ?>" === "<?php echo date('Y-m-d'); ?>" && !<?php echo $showAbsent ? 'true' : 'false'; ?>){
        setInterval(function(){
            location.reload();
        },5000);
    }
});
</script>

<?php include 'include/footer.php'; ?>
