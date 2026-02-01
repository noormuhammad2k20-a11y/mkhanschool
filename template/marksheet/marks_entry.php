<?php
include "../include/db.php";  // DB connection

// ================= SAVE MARKS =================
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_marks'])) {
  $class = $_POST['class'];
  $exam = $_POST['exam'];
  $academic_year = $_POST['academic_year'];
  $marks = $_POST['marks'];

  foreach ($marks as $student_id => $subject_marks) {
    foreach ($subject_marks as $subject_id => $mark) {
      if ($mark !== "") {
        $grade = ($mark >= 80) ? "A" : (($mark >= 60) ? "B" : (($mark >= 40) ? "C" : "F"));
        $remarks = ($mark >= 40) ? "Pass" : "Fail";

        $sql = "INSERT INTO student_marks 
                        (student_id, subject_id, academic_year, marks_obtained, grade, remarks) 
                        VALUES ('$student_id', '$subject_id', '$academic_year', '$mark', '$grade', '$remarks')";
        $conn->query($sql);
      }
    }
  }

  echo "<script>alert('Marks saved successfully!');</script>";
}

// ================= AJAX STUDENTS =================
if (isset($_GET['ajax']) && $_GET['ajax'] == "students" && isset($_GET['class_id'])) {
  $class = $_GET['class_id'];

  $students = $conn->query("SELECT id, student_name, gr_no FROM students WHERE current_class='$class'");
  $subjects = $conn->query("SELECT id, name FROM subjects");

  echo '<div class="card mt-4">';
  echo '<div class="card-header bg-light d-flex justify-content-between align-items-center">';
  echo '<strong>Students of Class: ' . htmlspecialchars($class) . '</strong>';
  echo '<input type="text" id="studentSearch" class="form-control w-25" placeholder="Search student...">';
  echo '</div>';
  echo '<div class="card-body">';

  echo '<div class="table-responsive">';
  echo '<table class="table table-bordered table-striped" id="studentsTable">';
  echo '<thead class="table-secondary"><tr><th>GR No</th><th>Student Name</th>';
  while ($sub = $subjects->fetch_assoc()) {
    echo "<th>{$sub['name']}</th>";
  }
  echo '</tr></thead><tbody>';

  while ($stu = $students->fetch_assoc()) {
    echo "<tr>";
    echo "<td>{$stu['gr_no']}</td>";
    echo "<td>{$stu['student_name']}</td>";

    $subjects2 = $conn->query("SELECT id FROM subjects");
    while ($sub2 = $subjects2->fetch_assoc()) {
      echo "<td><input type='number' name='marks[{$stu['id']}][{$sub2['id']}]' min='0' max='100' class='form-control form-control-sm'></td>";
    }
    echo "</tr>";
  }
  echo '</tbody></table></div></div></div>';
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Marks Entry</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
</head>

<body class="bg-light p-4">

  <div class="container">
    <div class="card">
      <div class="card-header bg-light">
        <h4 class="mb-0">Exam Marks Entry</h4>
      </div>
      <div class="card-body">
        <form method="post" id="marksForm">
          <div class="row mb-3">
            <div class="col-md-3">
              <label class="form-label">Class</label>
              <select name="class" id="classSelect" class="form-select" required>
                <option value="">-- Select Class --</option>
                <?php
                $classes = $conn->query("SELECT DISTINCT current_class FROM students ORDER BY current_class ASC");
                while ($cls = $classes->fetch_assoc()) {
                  echo "<option value='{$cls['current_class']}'>{$cls['current_class']}</option>";
                }
                ?>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Exam</label>
              <select name="exam" class="form-select" required>
                <option value="">-- Select Exam --</option>
                <option value="Mid Term">Mid Term</option>
                <option value="Final Term">Final Term</option>
              </select>
            </div>

            <div class="col-md-3">
              <label class="form-label">Academic Year</label>
              <input type="text" name="academic_year" class="form-control" placeholder="2025" required>
            </div>
          </div>

          <div id="studentsContainer" class="mt-3"></div>

          <button type="submit" name="save_marks" class="btn btn-primary mt-3">Save Marks</button>
        </form>
      </div>
    </div>
  </div>

  <script>
    $(document).ready(function() {
      // Load students on class change
      $("#classSelect").change(function() {
        var class_id = $(this).val();
        if (class_id !== "") {
          $.get("marks_entry.php", {
            ajax: "students",
            class_id: class_id
          }, function(data) {
            $("#studentsContainer").html(data);
          });
        } else {
          $("#studentsContainer").html("");
        }
      });

      // Live search inside table
      $(document).on("keyup", "#studentSearch", function() {
        var value = $(this).val().toLowerCase();
        $("#studentsTable tbody tr").filter(function() {
          $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
        });
      });
    });
  </script>

</body>

</html>