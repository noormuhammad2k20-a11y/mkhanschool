<?php
include 'include/header.php';
include 'include/db.php';
check_login(); // Protect this page


// Fetch distinct current classes
$classes = mysqli_query($conn, "SELECT DISTINCT current_class FROM students ORDER BY current_class ASC");

// Fetch all students initially
$students_all = mysqli_query($conn, "SELECT id, gr_no, student_name, gender, current_class FROM students ORDER BY current_class, student_name ASC");
?>



<div class="container mt-4">
    <h4>Class Promotion</h4>
    <form id="promoteForm" class="mb-4">
        <div class="row">
            <div class="col-md-5">
                <label for="current_class" class="form-label">Select Current Class</label>
                <select class="form-control" name="current_class" id="current_class" required>
                    <option value="" disabled selected>Select Class</option>
                    <?php while($row = mysqli_fetch_assoc($classes)): ?>
                        <option class="text-white" value="<?= htmlspecialchars($row['current_class']) ?>"><?= htmlspecialchars($row['current_class']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="col-md-5">
                <label for="next_class">Next Class</label>
                <input type="text" class="form-control" name="next_class" id="next_class" placeholder="Enter next class" required>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-success w-100">Promote Class</button>
            </div>
        </div>
    </form>

    <div id="promotionAlert"></div>
    <style>
    /* 1. Global Table Body (tbody) - Black/Dark Background (No change) */
    .table-dark-body {
        background-color: #212529 !important; /* Dark Gray / Near Black */
        color: #f8f9fa !important; /* Light text */
        border-color: #495057 !important; 
    }

    /* 2. Custom GREEN Header को लागू करें */
    .table-custom-header {
        background-color: #28A745 !important; /* PROFESSIONAL GREEN */
        border-color: #28A745 !important;
    }

    /* 3. Header Text aur Cells को White और GREEN border दें - !important के साथ */
    .table-custom-header th {
        color: white !important;
        background-color: #28A745 !important; /* Th cells par bhi force karein */
        border-color: #28A745 !important;
    }
    
    /* 4. Table Cells (td) aur Striping Styles for Dark Body (No change) */
    .table-dark-body td {
        background-color: #343a40 !important;
        color: #f8f9fa !important;
        border-color: #495057 !important;
    }

    .table-dark-body tr:nth-of-type(even) td {
        background-color: #212529 !important;
    }

    .table-dark-body tr:hover td {
        background-color: #495057 !important;
    }
</style>

<h5>Students Overview</h5>
<table class="table table-bordered table-striped text-center">
    <thead class="table-custom-header"> 
        <tr>
            <th class="text-white">GR No</th>
            <th class="text-white">Student Name</th>
            <th class="text-white">Gender</th>
            <th class="text-white">Current Class</th>
        </tr>
    </thead>
    <tbody id="studentsTableBody" class="table-dark-body">
    <?php 
$count = 0; // Counter
while($count < 7 && $row = mysqli_fetch_assoc($students_all)): 
    $count++;
?>
<tr>
    <td><?= htmlspecialchars($row['gr_no']) ?></td>
    <td><?= htmlspecialchars($row['student_name']) ?></td>
    <td><?= htmlspecialchars($row['gender']) ?></td>
    <td><?= htmlspecialchars($row['current_class']) ?></td>
</tr>
<?php endwhile; ?>

</tbody>

</table></div>
<script>
const notyf = new Notyf({ duration: 4000, position: { x: 'right', y: 'top' } });

document.getElementById('promoteForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const current_class = document.getElementById('current_class').value;
    const next_class = document.getElementById('next_class').value;
    if(!current_class || !next_class) return;

    // Confirm promotion using Notyf-style
    if(!confirm(`Are you sure you want to promote all students from '${current_class}' to '${next_class}'?`)) {
        notyf.error('Promotion cancelled!');
        return;
    }

    fetch('ajax_promote.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `current_class=${encodeURIComponent(current_class)}&next_class=${encodeURIComponent(next_class)}`
    })
    .then(res => res.json())
    .then(data => {
        if(data.success) {
            // Success toast
            notyf.success(`All ${data.count} students from '${data.current_class}' promoted to '${data.next_class}' successfully!`);

            // Update table instantly
            document.getElementById('studentsTableBody').innerHTML = data.table;
        } else {
            // Error toast
            notyf.error(data.message || 'Promotion failed!');
        }
    })
    .catch(err => {
        console.error(err);
        notyf.error('Something went wrong!');
    });
});
</script>

<?php include 'include/footer.php'; ?>
