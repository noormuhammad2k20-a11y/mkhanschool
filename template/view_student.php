<?php
include 'include/db.php';
check_login();
include 'include/header.php';
require('fpdf/fpdf.php');

// Pagination, search, and sort setup (PHP logic remains the same)
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";

// Sorting setup
$sort = isset($_GET['sort']) ? $_GET['sort'] : 'gr_no';
$order = isset($_GET['order']) ? $_GET['order'] : 'asc';

// Validate sort column
$allowed_sort = array('gr_no', 'student_name', 'father_name', 'dob', 'gender', 'class_admitted', 'current_class', 'admission_date', 'status');
if (!in_array($sort, $allowed_sort)) $sort = 'gr_no';

// Validate order
if ($order != 'asc' && $order != 'desc') $order = 'asc';

// Build WHERE clause for search
$where_clause = "";
if (!empty($search)) {
    // Assuming full-text index is set up for performance
    $where_clause = " WHERE MATCH(student_name, father_name) AGAINST('$search' IN BOOLEAN MODE)";
}

// Count total records
$count_query = "SELECT COUNT(*) AS total FROM students" . $where_clause;
$count_result = mysqli_query($conn, $count_query);
$total_rows = mysqli_fetch_assoc($count_result)['total']; // Cleaned line 27
$total_pages = ceil($total_rows / $limit);

// Fetch records
$query = "SELECT *, MATCH(student_name, father_name) AGAINST('$search' IN BOOLEAN MODE) AS score FROM students"
    . $where_clause
    . " ORDER BY score DESC, $sort $order"
    . " LIMIT $start, $limit";
$result = mysqli_query($conn, $query);

// Functions (PHP functions remain the same)
function getSortLink($column, $currentSort, $currentOrder)
{
    $newOrder = ($column == $currentSort) ? ($currentOrder == 'asc' ? 'desc' : 'asc') : 'asc';
    $queryString = $_GET;
    $queryString['sort'] = $column;
    $queryString['order'] = $newOrder;
    return '?' . http_build_query($queryString);
}

function getSortIndicator($column, $currentSort, $currentOrder)
{
    $up_icon = '<i class="fa-solid fa-sort-up sort-icon up-arrow ' . ($column == $currentSort && $currentOrder == 'asc' ? 'active' : '') . '"></i>';
    $down_icon = '<i class="fa-solid fa-sort-down sort-icon down-arrow ' . ($column == $currentSort && $currentOrder == 'desc' ? 'active' : '') . '"></i>';
    return $up_icon . $down_icon;
}
?>

<style>
#studentTable{width:100%;background-color:#1e1e1e!important;color:#fff!important;border-collapse:separate!important;border-spacing:0!important;border-radius:12px;overflow:hidden}
#studentTable .col-serial-no{width:50px;text-align:center}
#studentTable .col-current-class{width:40px;text-align:center}
#studentTable .col-photo{width:100px;text-align:center}
#studentTable tbody tr td:first-child,#studentTable tbody tr td:nth-child(4){text-align:center;padding:8px 5px}
#studentTable tbody tr td:nth-child(5){text-align:center}
#studentTable thead tr{background:linear-gradient(90deg,#198754,#28a745)!important;border-bottom:2px solid #155d3b;color:#fff}
#studentTable thead th{color:#fff!important;padding:12px 15px;border-right:1px solid #155d3b;text-transform:capitalize}
#studentTable thead th:last-child{border-right:none}
#studentTable thead th a{color:#e2fbe5;text-decoration:none}
#studentTable thead th a:hover{color:#fff}
#studentTable tbody tr:nth-of-type(odd) td{background-color:#343a40!important;color:#f8f9fa!important;border-color:#495057!important}
#studentTable tbody tr:nth-of-type(even) td{background-color:#212529!important;color:#f8f9fa!important;border-color:#495057!important}
#studentTable tbody tr:hover td{background-color:#495057!important;color:#fff!important}
#studentTable td{padding:12px 15px;border-color:#333;white-space:nowrap}
.badge-outline-success{color:#198754;border:1px solid #198754;background:transparent}
.badge-outline-danger{color:#dc3545;border:1px solid #dc3545;background:transparent}
.badge-outline-secondary{color:#6c757d;border:1px solid #6c757d;background:transparent}
#studentTable,#studentTable tbody,#studentTable td{background-color:#191c24!important;color:#fff;border-color:#333}
#studentTable thead th{background-color:#198754!important;color:#fff!important;font-weight:bold;height:45px}
#studentTable tbody tr:nth-of-type(odd){background-color:#2c2f42!important}
#studentTable tbody tr:nth-of-type(even){background-color:#1f2130!important}
#studentTable tbody tr:hover{background-color:#3a3d5a!important}
.student-photo{width:130px;height:130px;object-fit:cover;border-radius:50%;border:3px solid #555;box-shadow:0 6px 16px rgba(0,0,0,.5)}
.modal-body .col-md-4{display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}
.info-block{background:#2a2a2a;padding:8px;border-radius:8px;margin-bottom:8px;width:100%;text-align:center}
.sort-icon{color:#888;font-size:1.2em;position:absolute}
.sort-icon.active{color:#fff}
th a{position:relative;display:inline-block;padding-right:20px;color:#fff}
.modal-content{background:rgba(28,28,40,.75);backdrop-filter:blur(15px);-webkit-backdrop-filter:blur(15px);border:1px solid rgba(255,255,255,.08);border-radius:1rem;box-shadow:0 10px 40px rgba(0,0,0,.6);color:#f1f5f9}
.modal-header{border-bottom:1px solid #333}
.modal-footer{border-top:1px solid #333}
.detail-label{font-weight:600;color:#aaa}
.detail-value{font-weight:500;color:#fff;word-wrap:break-word;white-space:normal}
body{background-color:#121212}
.modal-backdrop.show{backdrop-filter:blur(8px);-webkit-backdrop-filter:blur(8px);background-color:rgba(0,0,0,.45)}
.info-block.modern-block{background:#2c2c3a;padding:.7rem 1rem;border-radius:1rem;margin-bottom:.8rem;transition:transform .2s,box-shadow .2s}
.info-block.modern-block:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.4)}
.info-table.modern-info-table .info-row{display:flex;justify-content:space-between;padding:.7rem 1rem;border-bottom:1px solid #444;transition:background .2s}
.info-table.modern-info-table .info-row:hover{background:#33334d}
.info-table.modern-info-table .info-row:last-child{border-bottom:0}
.detail-label{color:#adb5bd;font-weight:500}
.detail-value{color:#f8f9fa;font-weight:500}
#modal-status-badge{padding:.4rem .9rem;border-radius:.6rem;font-weight:600;display:inline-block;text-shadow:0 1px 2px rgba(0,0,0,.3);transition:transform .2s,box-shadow .2s}
.status-regular{background:linear-gradient(135deg,#28a745,#198754);color:#fff!important;box-shadow:0 4px 10px rgba(0,0,0,.4)}
.status-regular:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.5)}
.status-irregular{background:linear-gradient(135deg,#dc3545,#b02a37);color:#fff!important;box-shadow:0 4px 10px rgba(0,0,0,.4)}
.status-irregular:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.5)}
.status-pending{background:linear-gradient(135deg,#ffc107,#e0a800);color:#212529!important;box-shadow:0 4px 10px rgba(0,0,0,.4)}
.status-pending:hover{transform:translateY(-2px);box-shadow:0 6px 14px rgba(0,0,0,.5)}
</style>


<div class="col-lg-12 grid-margin stretch-card" id="pagination">
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 class="card-title">Student Records</h3>
                <div class="d-flex align-items-center">
                    <a href="add_student.php" class="btn btn-primary btn-sm mr-3"><i class="fas fa-plus-circle me-1"></i>Add Student</a>
                    <form id="searchForm" class="d-flex align-items-center">
                        <input type="text" id="searchInput" name="search" class="form-control form-control-sm me-1" placeholder="Search..." value="<?php echo htmlspecialchars($search); ?>">
                        <input type="hidden" name="sort" value="<?php echo htmlspecialchars($sort); ?>">
                        <input type="hidden" name="order" value="<?php echo htmlspecialchars($order); ?>">
                        <?php if (!empty($search)): ?><a href="?" class="btn btn-sm btn-outline-danger ms-1">Clear</a><?php endif; ?>
                    </form>
                </div>
            </div>

            <div class="table-responsive">
                <table id="studentTable" class="table table-striped table-hover text-white"
                    style="background:#1e1e1e; border-radius:12px; overflow:hidden;">

                    <thead>
                        <tr style="
                background: linear-gradient(90deg, #198754, #28a745); /* green gradient */
                border-bottom: 2px solid #155d3b;
                box-shadow: 0 4px 8px rgba(0,0,0,0.2);
                color: #ffffff; /* text white */
                font-weight: bold; /* bold text */
                transition: all 0.3s;
            ">
                            <th class="col-serial-no" style="padding: 12px 15px;">Serial</th>
                            <th style="padding: 12px 15px;">
                                <a href="<?php echo getSortLink('student_name', $sort, $order); ?>" style="color: #fff; text-decoration: none;">
                                    Student Name <?php echo getSortIndicator('student_name', $sort, $order); ?>
                                </a>
                            </th>
                            <th style="padding: 12px 15px;">
                                <a href="<?php echo getSortLink('father_name', $sort, $order); ?>" style="color: #fff; text-decoration: none;">
                                    Father's Name <?php echo getSortIndicator('father_name', $sort, $order); ?>
                                </a>
                            </th>
                            <th class="col-current-class" style="padding: 12px 15px;">
                                <a href="<?php echo getSortLink('current_class', $sort, $order); ?>" style="color: #fff; text-decoration: none;">
                                    Current Class <?php echo getSortIndicator('current_class', $sort, $order); ?>
                                </a>
                            </th>
                            <th class="col-photo text-center" style="padding: 12px 15px;">Photo</th>
                            <th class="text-center" style="padding: 12px 15px;">Status</th>
                            <th class="text-center" style="padding: 12px 15px;">Action</th>
                        </tr>
                    </thead>


                    <tbody>
                        <?php if (mysqli_num_rows($result) > 0): ?>
                            <?php $serial_number = $start + 1; ?>
                            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                <tr
                                    data-gr-no="<?php echo htmlspecialchars($row['gr_no']); ?>"
                                    data-exam_roll="<?php echo htmlspecialchars($row['exam_roll']); ?>"
                                    data-name="<?php echo htmlspecialchars($row['student_name']); ?>"
                                    data-father-name="<?php echo htmlspecialchars($row['father_name']); ?>"
                                    data-dob="<?php echo htmlspecialchars($row['dob']); ?>"
                                    data-gender="<?php echo htmlspecialchars($row['gender']); ?>"
                                    data-class="<?php echo htmlspecialchars($row['class_admitted']); ?>"
                                    data-current="<?php echo htmlspecialchars($row['current_class']); ?>"
                                    data-admission-date="<?php echo htmlspecialchars($row['admission_date']); ?>"
                                    data-prev-school="<?php echo htmlspecialchars($row['previous_school']); ?>"
                                    data-current-school="<?php echo htmlspecialchars($row['current_school']); ?>"
                                    data-address="<?php echo htmlspecialchars($row['address']); ?>"
                                    data-phone="<?php echo htmlspecialchars($row['phone']); ?>"
                                    data-religion="<?php echo htmlspecialchars($row['religion']); ?>"
                                    data-prev-school="<?php echo htmlspecialchars($row['previous_school']); ?>"
                                    data-placeofbirth="<?php echo htmlspecialchars($row['placeofbirth']); ?>"
                                    data-caste="<?php echo htmlspecialchars($row['caste']); ?>"
                                    data-status="<?php echo htmlspecialchars($row['status']); ?>"
                                    data-photo="<?php echo htmlspecialchars($row['photo']); ?>">
                                    <td><?php echo $serial_number++; ?></td>
                                    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['father_name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['current_class']); ?></td>
                                    <td>
                                        <?php if (!empty($row['photo'])): ?>
                                            <img src="<?php echo htmlspecialchars($row['photo']); ?>"
                                                alt="photo"
                                                style="width: 40px; height: 40px; border-radius: 30%; object-fit:cover;">
                                        <?php else: ?>
                                            <div class="text-muted">No photo</div>
                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?php
                                        $status = strtolower($row['status']);
                                        $badge_class = 'badge-outline-secondary';
                                        if ($status === 'regular') $badge_class = 'badge-outline-success';
                                        elseif ($status === 'irregular') $badge_class = 'badge-outline-danger';
                                        $status_display = ucfirst($status);
                                        ?>
                                        <span class="badge <?php echo $badge_class; ?>"><?php echo $status_display; ?></span>
                                    </td>
                                    <td>
                                        <a href="edit_student.php?id=<?php echo htmlspecialchars($row['id']); ?>" class="btn btn-primary btn-sm" style="margin-right: 8px;">Update</a>
                                        <button

                                            class="btn btn-warning btn-sm view-details-btn"
                                            data-bs-toggle="modal"
                                            data-bs-target="#studentModal"
                                            data-id="<?php echo htmlspecialchars($row['id']); ?>"
                                            data-gr-no="<?php echo htmlspecialchars($row['gr_no']); ?>"
                                            data-gr-no="<?php echo htmlspecialchars($row['exam_roll']); ?>"
                                            data-name="<?php echo htmlspecialchars($row['student_name']); ?>"
                                            data-father-name="<?php echo htmlspecialchars($row['father_name']); ?>"
                                            data-dob="<?php echo htmlspecialchars($row['dob']); ?>"
                                            data-gender="<?php echo htmlspecialchars($row['gender']); ?>"
                                            data-class="<?php echo htmlspecialchars($row['class_admitted']); ?>"
                                            data-current="<?php echo htmlspecialchars($row['current_class']); ?>"
                                            data-admission-date="<?php echo htmlspecialchars($row['admission_date']); ?>"
                                            data-current-school="<?php echo htmlspecialchars($row['current_school']); ?>"
                                            data-address="<?php echo htmlspecialchars($row['address']); ?>"
                                            data-phone="<?php echo htmlspecialchars($row['phone']); ?>"
                                            data-prev-school="<?php echo htmlspecialchars($row['previous_school']); ?>"
                                            data-placeofbirth="<?php echo htmlspecialchars($row['placeofbirth']); ?>"
                                            data-religion="<?php echo htmlspecialchars($row['religion']); ?>"
                                            data-caste="<?php echo htmlspecialchars($row['caste']); ?>"
                                            data-status="<?php echo htmlspecialchars($row['status']); ?>"
                                            data-photo="<?php echo htmlspecialchars($row['photo']); ?>">View</button>
                                    </td>
                                </tr>      
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="8" class="text-center">No students found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                <nav>
                    <ul class="pagination">
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page - 1; ?>&search=<?php echo htmlspecialchars($search); ?>&sort=<?php echo htmlspecialchars($sort); ?>&order=<?php echo htmlspecialchars($order); ?>">&laquo; Previous</a>
                            </li>
                        <?php endif; ?>

                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                                <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo htmlspecialchars($search); ?>&sort=<?php echo htmlspecialchars($sort); ?>&order=<?php echo htmlspecialchars($order); ?>"><?php echo $i; ?></a>
                            </li>
                        <?php endfor; ?>

                        <?php if ($page < $total_pages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?php echo $page + 1; ?>&search=<?php echo htmlspecialchars($search); ?>&sort=<?php echo htmlspecialchars($sort); ?>&order=<?php echo htmlspecialchars($order); ?>">Next &raquo;</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
</div>

<div class="modal fade" id="studentModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered"
        style="max-width:83.33% !important; width:83.33% !important; margin:auto;">

        <div class="modal-content bg-gray-900 text-light rounded-5 border-0 shadow-lg">

            <!-- Header -->
            <div class="modal-header border-0"
                style="background: linear-gradient(90deg, #1e1e2f, #2a2a3f); border-radius:.8rem .8rem 0 0;">
                <h5 class="modal-title text-warning fw-bold">Student Profile</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <div class="modal-body p-4" style="overflow:hidden;">
                <div class="row g-3">

                    <!-- Left Side -->
                    <div class="col-md-4 text-center border-end border-secondary pe-3">
                        <img id="modal-photo" class="student-photo mb-3"
                            src="assets/images/default-avatar.png" alt="Student Photo">
                        <h4 id="modal-name" class="text-warning fw-semibold mb-3">Student Name:</h4>

                        
                        <div class="info-block modern-block">
                            <span class="detail-label">GR No: </span>
                            <span id="modal-gr-no" class="detail-value">-----</span>
                        </div>
                        <div class="info-block modern-block">
                            <span class="detail-label">Exam Roll Number: </span>
                            <span id="modal-exam_roll" class="detail-value">-----</span>
                        </div>
                        <div class="info-block modern-block">
                            <span class="detail-label">Current Class:</span>
                            <span id="modal-current" class="detail-value">---</span>
                        </div>
                        <div class="info-block modern-block">
                            <span class="detail-label">Gender:</span>
                            <span id="modal-gender" class="detail-value">---</span>
                        </div>
                        <div class="info-block modern-block">
                            <span class="detail-label">Status:</span>
                            <span id="modal-status-badge" class="badge status-regular">Active</span>
                        </div>
                    </div>

                    <!-- Right Side -->
                    <div class="col-md-8">
                        <div class="info-table modern-info-table p-3 rounded-4" style="overflow:hidden;">
                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    Father Name:
                                </span>
                                <span id="modal-father-name" class="info-value text-light">---</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Date of Birth:</b>
                                </span>
                                <span id="modal-dob" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Caste:</b>
                                </span>
                                <span id="modal-caste" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Class Admitted:</b>
                                </span>
                                <span id="modal-class" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Admission Date:</b>
                                </span>
                                <span id="modal-admission-date" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Previous School:</b>
                                </span>
                                <span id="modal-prev-school" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Place Of Birth:</b>
                                </span>
                                <span id="modal-placeofbirth" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Phone:</b>
                                </span>
                                <span id="modal-phone" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Religion:</b>
                                </span>
                                <span id="modal-religion" class="info-value">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Address:</b>
                                </span>
                                <span id="modal-address" class="info-value" style="margin-left:30px;">---</span>
                            </div>

                            <div class="info-row">
                                <span class="info-label" style="color:#94a3b8; font-weight:600;">
                                    <b>Current School:</b>
                                </span>
                                <span id="modal-current-school" class="info-value">---</span>
                            </div>



                        </div>
                    </div>

                </div>
            </div>

            <!-- Footer -->
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Close</button>
            </div>

        </div>
    </div>
</div>


<script>
    const studentModal = document.getElementById('studentModal');
    studentModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const row = button.closest('tr');
        
        document.getElementById('modal-gr-no').textContent = row.dataset.grNo;
        document.getElementById('modal-exam_roll').textContent = row.dataset.exam_roll;
        document.getElementById('modal-name').textContent = row.dataset.name;
        document.getElementById('modal-father-name').textContent = row.dataset.fatherName;
        document.getElementById('modal-dob').textContent = row.dataset.dob;
        document.getElementById('modal-current').textContent = row.dataset.current;
        document.getElementById('modal-gender').textContent = row.dataset.gender;
        document.getElementById('modal-class').textContent = row.dataset.class;
        document.getElementById('modal-admission-date').textContent = row.dataset.admissionDate;
        document.getElementById('modal-prev-school').textContent = row.dataset.prevSchool;
        document.getElementById('modal-placeofbirth').textContent = row.dataset.placeofbirth;
        document.getElementById('modal-current-school').textContent = row.dataset.currentSchool;
        document.getElementById('modal-address').textContent = row.dataset.address;
        document.getElementById('modal-phone').textContent = row.dataset.phone;
        document.getElementById('modal-religion').textContent = row.dataset.religion;
        document.getElementById('modal-caste').textContent = row.dataset.caste;

        const photo = row.dataset.photo;
        const photoElement = document.getElementById('modal-photo');
        if (photo) {
            photoElement.src = photo;
            photoElement.style.display = 'block';
        } else {
            // Use a default image if no photo is available (or keep hidden as per original logic)
            photoElement.src = 'assets/images/default-avatar.png';
            photoElement.style.display = 'block';
        }

        let status = row.dataset.status.toLowerCase();
        const statusBadge = document.getElementById('modal-status-badge');
        statusBadge.className = 'badge'; // reset
        // Apply your custom status classes which use the modern gradients
        if (status === 'regular') statusBadge.classList.add('status-regular');
        else if (status === 'irregular') statusBadge.classList.add('status-irregular');
        else statusBadge.classList.add('status-pending'); // Using 'pending' class for unknown/other status
        statusBadge.textContent = status.charAt(0).toUpperCase() + status.slice(1);

        // Corrected download button
        const downloadBtn = document.getElementById('downloadMarksheetBtn');
        const studentId = row.dataset.id; // capture studentId here
        downloadBtn.onclick = function() {
            window.location.href = 'download_marksheet.php?id=' + studentId;
        };

    });
</script>

<?php include 'include/footer.php'; ?>