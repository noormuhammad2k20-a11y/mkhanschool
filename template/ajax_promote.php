<?php
include 'include/db.php';

if(isset($_POST['current_class']) && isset($_POST['next_class'])) {
    $current_class = $_POST['current_class'];
    $next_class = $_POST['next_class'];
    $promotion_date = date('Y-m-d');

    $students = mysqli_query($conn, "SELECT id, gr_no, student_name, gender FROM students WHERE current_class='$current_class'");
    $count = 0;
    $updated_rows = '';

    if(mysqli_num_rows($students) == 0) {
        echo json_encode(['success' => false, 'message' => 'No students found in selected class.']);
        exit;
    }

    while($student = mysqli_fetch_assoc($students)) {
        $student_id = $student['id'];
        mysqli_query($conn, "UPDATE students SET current_class='$next_class' WHERE id='$student_id'");
        mysqli_query($conn, "INSERT INTO promotion_history (student_id, previous_class, new_class, promotion_date) VALUES ('$student_id', '$current_class', '$next_class', '$promotion_date')");
        $count++;

        $updated_rows .= '<tr>
            <td>'.htmlspecialchars($student['gr_no']).'</td>
            <td>'.htmlspecialchars($student['student_name']).'</td>
            <td>'.htmlspecialchars($student['gender']).'</td>
            <td>'.htmlspecialchars($next_class).'</td>
        </tr>';
    }

    echo json_encode([
        'success' => true,
        'count' => $count,
        'current_class' => $current_class,
        'next_class' => $next_class,
        'table' => $updated_rows
    ]);
}
?>
