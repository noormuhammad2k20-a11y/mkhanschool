<?php
include '../includes/db.php';
include '../includes/header.php';

$date = date("Y-m-d");

// Fetch today's attendance
$query = "
    SELECT a.time, a.status, 
           s.student_name, s.father_name, s.current_class, s.exam_roll
    FROM attendance a
    INNER JOIN students s ON a.student_id = s.id
    WHERE a.date = '$date'
    ORDER BY s.current_class, s.student_name
";
$result = $conn->query($query);
?>

<div class="content-wrapper py-4" style="background-color:#f4f4f4; min-height:100vh;">
    <div class="container">
        <h2 class="text-center text-dark mb-4 fw-bold">
            Today's Attendance (<?php echo $date; ?>)
        </h2>

        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="table-responsive">
                    <table id="attendanceTable" class="table table-bordered table-striped">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Exam Roll</th>
                                <th>Student Name</th>
                                <th>Father Name</th>
                                <th>Class</th>
                                <th>Status</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $i = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>
                                    <td>{$i}</td>
                                    <td>{$row['exam_roll']}</td>
                                    <td>{$row['student_name']}</td>
                                    <td>{$row['father_name']}</td>
                                    <td>{$row['current_class']}</td>
                                    <td><span class='badge bg-success'>{$row['status']}</span></td>
                                    <td>{$row['time']}</td>
                                </tr>";
                                $i++;
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- DataTables -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function() {
    $('#attendanceTable').DataTable();
});
</script>

<?php include '../include/footer.php'; ?>
