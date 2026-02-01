<?php
include "../include/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $exam = $_POST['exam'];
    $academic_year = $_POST['academic_year'];
    $marks = $_POST['marks'];

    foreach ($marks as $student_id => $subject_marks) {
        foreach ($subject_marks as $subject_id => $mark) {
            if ($mark !== "") {
                $grade = ($mark >= 80) ? "A" : (($mark >= 60) ? "B" : "C");
                $remarks = ($mark >= 40) ? "Pass" : "Fail";

                $sql = "INSERT INTO student_marks 
                        (student_id, subject_id, academic_year, marks_obtained, grade, remarks) 
                        VALUES ('$student_id', '$subject_id', '$academic_year', '$mark', '$grade', '$remarks')";
                $conn->query($sql);
            }
        }
    }

    echo "<h3>Marks saved successfully!</h3>";
    echo "<a href='marks_entry.php'>Go Back</a>";
}
?>
