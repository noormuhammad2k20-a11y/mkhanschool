<?php
// Start output buffering at the very beginning
ob_start();

include 'include/header.php';
include 'include/db.php';
check_login(); // Protect this page


// Check if a student ID is provided in the URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<div class='alert alert-danger'>No student ID provided.</div>";
    include 'include/footer.php';
    ob_end_flush();
    exit();
}

$id = intval($_GET['id']);

// Fetch existing student data
$query = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $query);
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    echo "<div class='alert alert-danger'>Student not found.</div>";
    include 'include/footer.php';
    ob_end_flush();
    exit();
}

// Handle form submission for updating data
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data and sanitize it
    $student_name = mysqli_real_escape_string($conn, $_POST['student_name']);
    $father_name = mysqli_real_escape_string($conn, $_POST['father_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $gender = mysqli_real_escape_string($conn, $_POST['gender']);
    $class_admitted = mysqli_real_escape_string($conn, $_POST['class_admitted']);
    $current_class = mysqli_real_escape_string($conn, $_POST['current_class']); // 👈 NEW FIELD
    $current_school = mysqli_real_escape_string($conn, $_POST['current_school']); // 👈 NEW FIELD
    $admission_date = mysqli_real_escape_string($conn, $_POST['admission_date']);
    $previous_school = mysqli_real_escape_string($conn, $_POST['previous_school']);
    $placeofbirth = mysqli_real_escape_string($conn, $_POST['placeofbirth']);

    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $religion = mysqli_real_escape_string($conn, $_POST['religion']);
    $caste = mysqli_real_escape_string($conn, $_POST['caste']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);


    // Path for the photo
    $photo_path = $student['photo'];

    // Handle photo upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = 'uploads/';
        if (!empty($student['photo']) && file_exists($student['photo'])) {
            unlink($student['photo']);
        }
        $photo_name = uniqid('photo_') . '_' . basename($_FILES['photo']['name']);
        $photo_path = $upload_dir . $photo_name;

        if (!move_uploaded_file($_FILES['photo']['tmp_name'], $photo_path)) {
            $photo_path = '';
            echo "<script>
                    var notyf = new Notyf({
                        position: { x: 'right', y: 'top' }
                    });
                    notyf.error('Photo upload failed.');
                  </script>";
        }
    }

    // Update query with current_class
    $update_query = "UPDATE students SET
        student_name = ?,
        father_name = ?,
        dob = ?,
        gender = ?,
        class_admitted = ?,
        current_class = ?, 
        current_school =?,
        admission_date = ?,
        previous_school = ?,
        placeofbirth = ?,
        address = ?,
        phone = ?,
        religion = ?,
        caste = ?,
        photo = ?,
        status =?
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $update_query);
    mysqli_stmt_bind_param(
        $stmt,
        'ssssssssssssssssi',
        $student_name,
        $father_name,
        $dob,
        $gender,
        $class_admitted,
        $current_class,
        $current_school,
        $admission_date,
        $previous_school,
        $placeofbirth,
        $address,
        $phone,
        $religion,
        $caste,
        $photo_path,
        $status,
        $id
    );


    if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                var notyf = new Notyf({
                    position: { x: 'right', y: 'top' }
                });
                notyf.success('Student data updated successfully!');
                setTimeout(function() {
                    window.location.href = 'view_student.php';
                }, 2000);
              </script>";
    } else {
        echo "<script>
                var notyf = new Notyf({
                    position: { x: 'right', y: 'top' }
                });
                notyf.error('Error updating record: " . mysqli_error($conn) . "');
              </script>";
    }
}
?>

<style>
    input[readonly] {
        background-color: #f1f1f1 !important;
        color: #333333 !important;
        cursor: not-allowed;
        opacity: 1;
    }

    .dark-theme input[readonly] {
        background-color: #444444 !important;
        color: #dddddd !important;
    }

    /* Make all form labels white */
    label {
        color: #ffffff !important;
        font-weight: 450;
    }

    /* Input text white */
    .form-control {
        color: #ffffff !important;
        background-color: #1e1e2a !important;
        /* dark background */
        border: 1px solid #444 !important;
        /* subtle border */
    }

    /* Placeholder text white/light */
    .form-control::placeholder {
        color: #d1d5db !important;
        /* light gray for placeholder */
        opacity: 1;
        /* ensure visibility */
    }

    /* Readonly fields bhi white */
    .form-control[readonly] {
        background-color: #2a2a3f !important;
        color: #ffffff !important;
    }
</style>

<div class="col-lg-12 grid-margin stretch-card">
    <div class="card">
        <div class="card-body">
            <h4 class="card-title text-warning">Update Student Information
                <br><span style="color:#94a3b8; font-size:13px; font-style:normal;">
                    All fields are mandatory
                </span>
            </h4>


            <form class="forms-sample" action="edit_student.php?id=<?php echo htmlspecialchars($id); ?>" method="post" enctype="multipart/form-data">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="gr_no">GR No.</label>
                        <input type="text" class="form-control" id="gr_no" name="gr_no" value="<?php echo htmlspecialchars($student['gr_no']); ?>" readonly>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="student_name">Student Name</label>
                        <input type="text" class="form-control" id="student_name" name="student_name" value="<?php echo htmlspecialchars($student['student_name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="father_name">Father's Name</label>
                        <input type="text" class="form-control" id="father_name" name="father_name" value="<?php echo htmlspecialchars($student['father_name']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="dob">Date of Birth</label>
                        <input type="date" class="form-control" id="dob" name="dob" value="<?php echo htmlspecialchars($student['dob']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="gender">Gender</label>
                        <select class="form-control" id="gender" name="gender" required>
                            <option value="Male" <?php echo ($student['gender'] == 'Male') ? 'selected' : ''; ?>>Male</option>
                            <option value="Female" <?php echo ($student['gender'] == 'Female') ? 'selected' : ''; ?>>Female</option>
                            <option value="Other" <?php echo ($student['gender'] == 'Other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="class_admitted">Class Admitted</label>
                        <input type="text" class="form-control" id="class_admitted" name="class_admitted" value="<?php echo htmlspecialchars($student['class_admitted']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="current_class">Current Class</label>
                        <input type="text" class="form-control" id="current_class" name="current_class" value="<?php echo htmlspecialchars($student['current_class']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="admission_date">Admission Date</label>
                        <input type="date" class="form-control" id="admission_date" name="admission_date" value="<?php echo htmlspecialchars($student['admission_date']); ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="previous_school">Previous</label>
                        <input type="text" class="form-control" id="previous_school" name="previous_school" value="<?php echo htmlspecialchars($student['previous_school']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="current_school">Current School</label>
                        <input type="text" class="form-control" id="current_school" name="current_school" value="<?php echo htmlspecialchars($student['current_school']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="address">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="3"><?php echo htmlspecialchars($student['address']); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="address">place Of Birth</label>
                        <textarea class="form-control" id="placeofbirth" name="placeofbirth" rows="3"><?php echo htmlspecialchars($student['placeofbirth']); ?></textarea>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="phone">Phone No</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="religion">Religion</label>
                        <input type="text" class="form-control" id="religion" name="religion" value="<?php echo htmlspecialchars($student['religion']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="caste">Caste</label>
                        <input type="text" class="form-control" id="caste" name="caste" value="<?php echo htmlspecialchars($student['caste']); ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="Regular" <?php if (strtolower($student['status']) == 'regular') echo 'selected'; ?>>Regular</option>
                            <option value="Irregular" <?php if (strtolower($student['status']) == 'irregular') echo 'selected'; ?>>Irregular</option>
                            <option value="Pending" <?php if (strtolower($student['status']) == 'pending') echo 'selected'; ?>>Pending</option>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="photo" class="form-label">Update Photo (Optional) <small class="text-muted">(JPG, &lt; 1MB)</small></label>
                        <div class="d-flex align-items-center justify-content-between flex-wrap">

                            <!-- File Input -->
                            <input type="file" class="form-control me-3" id="photo" name="photo" onchange="previewImage(event)" accept=".jpg,.jpeg" style="flex:1; min-width: 150px;">

                            <!-- Photo Preview -->
                            <div class="photo-preview-wrapper">
                                <?php if (!empty($student['photo'])): ?>
                                    <img id="photoPreview" src="<?php echo htmlspecialchars($student['photo']); ?>" alt="Current Photo">
                                <?php else: ?>
                                    <img id="photoPreview" src="assets/images/default-avatar.png" alt="Preview">
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Error Message -->
                        <div id="photoError" class="form-text text-danger mt-1"></div>
                    </div>

                    <script>
                        function previewImage(event) {
                            const file = event.target.files[0];
                            const preview = document.getElementById('photoPreview');
                            const errorDiv = document.getElementById('photoError');
                            errorDiv.textContent = ''; // reset error message

                            if (file) {
                                // Check file type
                                const allowedTypes = ['image/jpeg', 'image/jpg'];
                                if (!allowedTypes.includes(file.type)) {
                                    errorDiv.textContent = 'Only JPG/JPEG files are allowed.';
                                    event.target.value = ''; // clear input
                                    preview.src = 'assets/images/default-avatar.png';
                                    return;
                                }

                                // Check file size (< 1MB)
                                if (file.size > 1048576) { // 1MB = 1048576 bytes
                                    errorDiv.textContent = 'File size must be less than 1MB.';
                                    event.target.value = ''; // clear input
                                    preview.src = 'assets/images/default-avatar.png';
                                    return;
                                }

                                // Show preview
                                preview.src = URL.createObjectURL(file);
                            }
                        }
                    </script>

                    <style>
                        .photo-preview-wrapper img {
                            width: 100px;
                            height: 100px;
                            border-radius: 50%;
                            object-fit: cover;
                            border: 2px solid #ddd;
                            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
                            transition: transform 0.2s, box-shadow 0.2s;
                        }

                        .photo-preview-wrapper img:hover {
                            transform: scale(1.05);
                            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
                        }

                        .form-text.text-danger {
                            font-weight: 500;
                            color: #d9534f;
                            /* Bootstrap red */
                        }
                    </style>

                </div>

                <button type="submit" class="btn btn-primary me-2">Update Student</button>
                <a href="view_student.php" class="btn btn-light">Cancel</a>
            </form>
        </div>
    </div>
</div>

<?php
include 'include/footer.php';
ob_end_flush();
?>