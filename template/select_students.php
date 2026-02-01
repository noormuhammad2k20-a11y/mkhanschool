<?php
include 'include/header.php';
include 'include/db.php';
check_login();


$query = "SELECT DISTINCT class_admitted FROM students ORDER BY class_admitted ASC";
$result = mysqli_query($conn, $query);
$classes = mysqli_fetch_all($result, MYSQLI_ASSOC);

$students = [];
$selected_class = '';
if (isset($_GET['class'])) {
    $selected_class = mysqli_real_escape_string($conn, $_GET['class']);
    $student_query = "SELECT * FROM students WHERE class_admitted = '{$selected_class}' ORDER BY student_name ASC";
    $student_result = mysqli_query($conn, $student_query);
    if ($student_result) {
        $students = mysqli_fetch_all($student_result, MYSQLI_ASSOC);
    }
}
?>

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card bg-dark text-white">
        <div class="card-body">
            <h4 class="card-title text-white mb-4">Generate ID Cards - Select Students</h4>
            
            <form action="select_students.php" method="GET" class="mb-4">
                <div class="row align-items-end">
                    <div class="col-md-4 mb-3">
                        <label for="class_select" class="form-label text-info">Select Class</label>
                        <select id="class_select" name="class" class="form-control bg-dark text-white border-secondary">
                            <option value="">-- All Classes --</option>
                            <?php foreach ($classes as $class): ?>
                                <option value="<?php echo htmlspecialchars($class['class_admitted']); ?>" <?php echo ($selected_class == $class['class_admitted']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($class['class_admitted']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <i class="fas fa-filter me-1"></i> Filter Students
                        </button>
                    </div>
                </div>
            </form>

            <?php if (!empty($students)): ?>
                <form action="generate_id_cards.php" method="POST">
                    <input type="hidden" name="class" value="<?php echo htmlspecialchars($selected_class); ?>">
                    <div class="table-responsive">
                        <table class="table table-dark table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th><input type="checkbox" id="selectAll"></th>
                                    <th>S.No</th>
                                    <th>GR No</th>
                                    <th>Student Name</th>
                                    <th>Father's Name</th>
                                    <th>Class</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $serial_number = 1; ?>
                                <?php foreach ($students as $student): ?>
                                    <tr>
                                        <td>
                                            <input type="checkbox" name="selected_students[]" value="<?php echo $student['gr_no']; ?>">
                                        </td>
                                        <td><?php echo $serial_number++; ?></td>
                                        <td><?php echo htmlspecialchars($student['gr_no']); ?></td>
                                        <td><?php echo htmlspecialchars($student['student_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['father_name']); ?></td>
                                        <td><?php echo htmlspecialchars($student['class_admitted']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 text-end">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-id-card me-1"></i> Generate ID Cards for Selected Students
                        </button>
                    </div>
                </form>
            <?php elseif (isset($_GET['class'])): ?>
                <div class="alert alert-warning mt-3">No students found for this class.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
    document.getElementById('selectAll').addEventListener('change', function(e) {
        const checkboxes = document.querySelectorAll('input[name="selected_students[]"]');
        for (const checkbox of checkboxes) {
            checkbox.checked = e.target.checked;
        }
    });
</script>

<?php include 'include/footer.php'; ?>