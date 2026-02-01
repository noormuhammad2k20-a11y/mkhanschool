<?php
include "include/db.php";

/* ========================== 1. SAVE MARKS ========================== */
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['save_marks'])) {
    $class = $conn->real_escape_string($_POST['class']);
    $exam = $_POST['exam'] ?? '';
    $academic_year = $conn->real_escape_string($_POST['academic_year']);
    $marks = $_POST['marks'] ?? [];

    if (empty($exam)) {
        echo "<script>alert('Please select Exam type!'); window.history.back();</script>";
        exit;
    }

    if (empty($marks)) {
        echo "<script>alert('No marks entered! Please enter marks before submitting.'); window.history.back();</script>";
        exit;
    }

    $saved_count = 0;

    foreach ($marks as $student_id => $subject_marks) {
        $safe_student_id = $conn->real_escape_string($student_id);
        foreach ($subject_marks as $subject_id => $mark) {
            if ($mark !== "") {
                $mark = (int)$mark;
                if ($mark > 100) $mark = 100; // backend safety check

                if ($mark >= 80) {
                    $grade = "A-1";
                } elseif ($mark >= 70) {
                    $grade = "A";
                } elseif ($mark >= 60) {
                    $grade = "B";
                } elseif ($mark >= 50) {
                    $grade = "C";
                } elseif ($mark >= 40) {
                    $grade = "D";
                } else {
                    $grade = "F";
                }

                $remarks = ($mark >= 33) ? "Pass" : "Fail";
                $safe_subject_id = $conn->real_escape_string($subject_id);

                // Check if record exists
                $check = $conn->query("SELECT id FROM student_marks 
                                         WHERE student_id='$safe_student_id' 
                                           AND subject_id='$safe_subject_id' 
                                           AND exam_type='$exam' 
                                           AND academic_year='$academic_year' 
                                         LIMIT 1");
                if ($check && $check->num_rows > 0) {
                    $row = $check->fetch_assoc();
                    $update = "UPDATE student_marks 
                               SET marks_obtained='$mark', grade='$grade', remarks='$remarks', updated_at=NOW() 
                               WHERE id='{$row['id']}'";
                    if ($conn->query($update)) $saved_count++;
                } else {
                    $insert = "INSERT INTO student_marks 
                               (student_id, subject_id, exam_type, academic_year, marks_obtained, grade, remarks, created_at) 
                               VALUES ('$safe_student_id', '$safe_subject_id', '$exam', '$academic_year', '$mark', '$grade', '$remarks', NOW())";
                    if ($conn->query($insert)) $saved_count++;
                }
            }
        }
    }

    echo "<script>alert('Marks saved successfully! Total records: {$saved_count}'); window.location.href='exam_marks.php';</script>";
}

/* ========================== 2. AJAX: FETCH STUDENTS (PAGINATED) ========================== */
if (isset($_GET['ajax']) && $_GET['ajax'] == "students" && isset($_GET['class_id'])) {
    $class = $conn->real_escape_string($_GET['class_id']);

    // --- PAGINATION SETUP (PHP) ---
    $limit = 10; // Students per page
    $page = isset($_GET['p']) ? (int)$_GET['p'] : 1;
    $start = ($page - 1) * $limit;
    
    // 1. Get total students count
    $count_query = "SELECT COUNT(id) AS total FROM students WHERE current_class='$class'";
    $count_result = $conn->query($count_query);
    $total_rows = $count_result->fetch_assoc()['total'];
    $total_pages = ceil($total_rows / $limit);
    // --- END PAGINATION SETUP ---


    $subjects_result = $conn->query("SELECT id, name FROM subjects ORDER BY name ASC");
    
    // --- QUERY MODIFICATION: Apply LIMIT and OFFSET ---
    $students_query = "SELECT id, student_name, exam_roll FROM students WHERE current_class='$class' ORDER BY exam_roll ASC LIMIT $start, $limit";
    $all_students_result = $conn->query($students_query);

    echo '<div class="card mt-4 shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0;">';
    echo '<div class="card-header bg-dark text-light d-flex justify-content-between align-items-center">';
    echo '<strong>Students of Class: ' . htmlspecialchars($class) . ' (Page ' . $page . ' of ' . $total_pages . ')</strong>'; // Added page info
    echo '<input type="text" id="studentSearch" class="form-control w-25" placeholder="Search student..." style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555;">';
    echo '</div><div class="card-body p-0"><div class="table-responsive">';
    echo '<table class="table table-bordered table-hover mb-0" id="studentsTable" style="background:#1e1e1e; color:#e0e0e0;">';
    echo '<thead style="background:#2c2c2c; color:#ffffff;"><tr><th>GR No</th><th>Student Name</th>';

    $subjects_list = [];
    while ($sub = $subjects_result->fetch_assoc()) {
        $subjects_list[] = $sub;
        echo "<th>{$sub['name']}</th>";
    }
    echo '</tr></thead><tbody>';

    if ($all_students_result->num_rows > 0) {
        $i = 0;
        while ($stu = $all_students_result->fetch_assoc()) {
            $row_bg = ($i % 2 == 0) ? '#1e1e1e' : '#262626';
            echo "<tr style='background-color:{$row_bg}'>";
            echo "<td>{$stu['exam_roll']}</td>";
            echo "<td>{$stu['student_name']}</td>";

            foreach ($subjects_list as $subj2) {
                $check_sql = "SELECT marks_obtained FROM student_marks 
                              WHERE student_id='{$stu['id']}' 
                                AND subject_id='{$subj2['id']}' 
                              LIMIT 1";
                $check_res = $conn->query($check_sql);
                
                $mark_val = '';
                $tick_style = 'display:none;'; // Default: hide the tick
                
                if ($check_res && $check_res->num_rows > 0) {
                    $row_mark = $check_res->fetch_assoc();
                    $mark_val = $row_mark['marks_obtained'];
                    // Only show the tick if a value is actually retrieved
                    if ($mark_val !== null && $mark_val !== '') {
                        $tick_style = ''; 
                    }
                }
                
                // --- MODIFIED HTML OUTPUT ---
                echo "<td>
                        <div class='input-wrapper'>
                            <input type='number' name='marks[{$stu['id']}][{$subj2['id']}]' 
                                   value='{$mark_val}' min='0' max='100'
                                   class='form-control form-control-sm text-center mark-input'
                                   style='width:70px;'>
                            <span class='tick' style='{$tick_style}'>&#10004;</span> 
                        </div>
                      </td>";
                // --- END MODIFIED HTML OUTPUT ---
            }
            echo "</tr>";
            $i++;
        }
    } else {
        echo '<tr><td colspan="' . (count($subjects_list) + 2) . '" class="text-center text-warning">No students found for this class.</td></tr>';
    }

    echo '</tbody></table></div></div>'; // Close table and card-body

    // --- PAGINATION LINKS (HTML) ---
    if ($total_pages > 1) {
        echo '<div class="card-footer bg-dark">';
        echo '<nav aria-label="Page navigation">';
        echo '<ul class="pagination justify-content-center mb-0">';
        
        // Previous Button
        if ($page > 1) {
            echo '<li class="page-item"><a class="page-link" href="#" data-page="' . ($page - 1) . '">Previous</a></li>';
        }

        // Page Links
        for ($i = 1; $i <= $total_pages; $i++) {
            $active = ($i == $page) ? 'active' : '';
            echo '<li class="page-item ' . $active . '"><a class="page-link" href="#" data-page="' . $i . '">' . $i . '</a></li>';
        }

        // Next Button
        if ($page < $total_pages) {
            echo '<li class="page-item"><a class="page-link" href="#" data-page="' . ($page + 1) . '">Next</a></li>';
        }
        
        echo '</ul></nav></div>';
    }
    // --- END PAGINATION LINKS ---

    echo '</div>'; // Close main card
    exit;
}

/* ========================== 3. MAIN PAGE LAYOUT ========================== */
include "include/header.php";
?>



<div class="col-lg-12 grid-margin stretch-card">
    <div class="card shadow-lg" style="background-color:#1e1e1e; color:#e0e0e0;">
        <div class="card-header" style="background:#0d6efd; border-bottom:2px solid #555;">
            <h4 class="mb-0" style="color:#ffffff;">Exam Marks Entry</h4>
        </div>

        <div class="card-body">
            <form method="post" id="marksForm">
                <div class="row mb-4 g-3">
                    <div class="col-md-3">
                        <label class="form-label" style="color:#e0e0e0;">Class</label>
                        <select name="class" id="classSelect" class="form-control" style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555;" required>
                            <option value="">-- Select Class --</option>
                            <?php
                            $classes_result = $conn->query("SELECT DISTINCT current_class FROM students WHERE current_class IS NOT NULL AND current_class!='' ORDER BY current_class ASC");
                            while ($cls = $classes_result->fetch_assoc()) {
                                echo "<option value='{$cls['current_class']}'>{$cls['current_class']}</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" style="color:#e0e0e0;">Exam</label>
                        <select name="exam" id="examSelect" class="form-control" style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555;" required>
                            <option value="">-- Select Exam --</option>
                            <option value="Mid Term">Mid Term</option>
                            <option value="Final Term">Final Term</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Academic Year</label>
                        <input type="text" name="academic_year" id="yearSelect" class="form-control" placeholder="<?php echo date('Y'); ?>" style="background:#2a2a2a; color:#e0e0e0; border:1px solid #555;" required>
                    </div>
                </div>

                <div id="studentsContainer" class="mt-3">
                    <div class="alert" style="background:#2a2a2a; color:#e0e0e0;">Please select the Class to load the students.</div>
                </div>

                <button type="submit" name="save_marks" class="btn btn-primary mt-4">
                    <i class="fas fa-save"></i> Save Marks
                </button>
            </form>
        </div>
    </div>
</div>

<style>
    body {
        background-color: #121212 !important;
        color: #e0e0e0 !important;
    }

    .table-bordered th,
    .table-bordered td {
        border-color: #444 !important;
    }

    /* Table header - primary color */
    .table thead th {
        background-color: #0d6efd !important;
        /* primary blue */
        color: #ffffff !important;
    }

    /* Table rows: professional dark shades */
    .table-hover tbody tr:nth-child(odd) {
        background-color: #1e1e1e !important;
        /* base dark gray */
        color: #ffffff !important;
    }

    .table-hover tbody tr:nth-child(even) {
        background-color: #262626 !important;
        /* slightly lighter gray */
        color: #ffffff !important;
    }

    /* Hover row */
    .table-hover tbody tr:hover {
        background-color: #3a3a3a !important;
        /* subtle darker gray on hover */
        color: #ffffff !important;
    }

    /* Table cells: subtle variations for professional look */
    .table-hover tbody td:nth-child(odd) {
        background-color: #1e1e1e !important;
        color: #ffffff !important;
    }

    .table-hover tbody td:nth-child(even) {
        background-color: #262626 !important;
        color: #ffffff !important;
    }

    .input-wrapper {
        position: relative;
        display: inline-block;
        width: 70px;
    }

    .input-wrapper .mark-input {
        background: #2a2a2a;
        color: #e0e0e0;
        border: 1px solid #555;
        font-weight: bold;
        text-align: center;
        padding-right: 20px;
    }

    .input-wrapper .tick {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        color: #0d6efd;
        /* subtle accent */
        font-size: 12px;
        pointer-events: none;
    }
    
    /* PAGINATION STYLES for dark theme */
    .pagination .page-item .page-link {
        background-color: #2a2a2a;
        border-color: #444;
        color: #0d6efd;
        transition: all 0.2s;
    }

    .pagination .page-item .page-link:hover {
        background-color: #3a3a3a;
        border-color: #0d6efd;
        color: #ffffff;
    }

    .pagination .page-item.active .page-link {
        background-color: #0d6efd;
        border-color: #0d6efd;
        color: #ffffff;
    }
    /* END PAGINATION STYLES */
</style>

<?php include "include/footer.php"; ?>

<script>
    $(document).ready(function() {
        // --- UPDATED JAVASCRIPT: loadStudents function to accept a page number ---
        function loadStudents(page = 1) {
            var class_id = $("#classSelect").val();
            var current_file = '<?php echo basename(__FILE__); ?>';
            
            // Clear search when changing pages or class
            $("#studentSearch").val(''); 

            if (class_id !== "") {
                $("#studentsContainer").html('<div class="p-3 text-center text-primary">Loading students...</div>');
                
                // Pass the 'p' parameter for the page number
                $.get(current_file, {
                    ajax: "students",
                    class_id: class_id,
                    p: page 
                }, function(data) {
                    $("#studentsContainer").html(data);
                });
            } else {
                $("#studentsContainer").html('<div class="alert" style="background:#2a2a2a; color:#e0e0e0;">Please select Class to load the students.</div>');
            }
        }
        // --- END UPDATED loadStudents function ---

        // Load page 1 when class selection changes
        $("#classSelect").change(function() {
            loadStudents(1); 
        });

        // --- ADDED JAVASCRIPT: Pagination link handler ---
        $(document).on('click', '.pagination a.page-link', function(e) {
            e.preventDefault();
            const page = $(this).data('page');
            const class_id = $("#classSelect").val();
            
            if (page && class_id) {
                loadStudents(page);
            }
        });

        // Student search
        $(document).on("keyup", "#studentSearch", function() {
            var value = $(this).val().toLowerCase();
            $("#studentsTable tbody tr").filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
            });
            // Hide pagination when search is active
            const container = $(this).closest('.card');
            const footer = container.find('.card-footer');
            if (value.length > 0) {
                footer.hide();
            } else {
                footer.show();
            }
        });
        // --- END ADDED JAVASCRIPT ---

        // Prevent marks > 100
        $(document).on("input", ".mark-input", function() {
            var val = parseInt($(this).val());
            if (val > 100) $(this).val(100);
            if (val < 0) $(this).val(0);
            
            // --- ADDED JAVASCRIPT: Tick visibility logic ---
            var tick = $(this).siblings('.tick');
            if ($(this).val() !== "") {
                tick.show();
            } else {
                tick.hide();
            }
            // --- END ADDED JAVASCRIPT ---
        });

        // Frontend validation: check at least one mark entered
        $("#marksForm").submit(function(e) {
            var hasMarks = false;
            $("input[name^='marks']").each(function() {
                if ($(this).val() !== "") {
                    hasMarks = true;
                    return false;
                }
            });
            if (!hasMarks) {
                alert("No marks entered! Please enter marks before submitting.");
                e.preventDefault();
            }
        });
    });
</script>