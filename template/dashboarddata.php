<?php
include 'include/db.php';
check_login(); // protect page
include 'include/header.php'; // header include

// Total Students
$total_students = $conn->query("
    SELECT COUNT(*) as total 
    FROM students
")->fetch_assoc()['total'] ?? 0;

// Total Boys
$total_boys = $conn->query("
    SELECT COUNT(*) as total 
    FROM students 
    WHERE gender='Male'
")->fetch_assoc()['total'] ?? 0;

// Total Girls
$total_girls = $conn->query("
    SELECT COUNT(*) as total 
    FROM students 
    WHERE gender='Female'
")->fetch_assoc()['total'] ?? 0;

// Total Classes
$total_classes = $conn->query("
    SELECT COUNT(DISTINCT current_class) as total 
    FROM students
")->fetch_assoc()['total'] ?? 0;

// Promoted Students (last month)
$promoted_students = $conn->query("
    SELECT COUNT(*) as total 
    FROM promotion_history 
    WHERE promotion_date >= DATE_SUB(NOW(), INTERVAL 1 MONTH)
")->fetch_assoc()['total'] ?? 0;

// ----------------------
// Students per Class (for Bar Chart)
$class_data = $conn->query("
    SELECT current_class, COUNT(*) as total 
    FROM students 
    GROUP BY current_class
")->fetch_all(MYSQLI_ASSOC);

// Gender Ratio (for Pie Chart)
$gender_data = $conn->query("
    SELECT gender, COUNT(*) as total 
    FROM students 
    GROUP BY gender
")->fetch_all(MYSQLI_ASSOC);

// Recent Students (last 5)
$recent_students = $conn->query("
    SELECT student_name, father_name, current_class, admission_date, photo 
    FROM students 
    ORDER BY admission_date DESC 
    LIMIT 5
")->fetch_all(MYSQLI_ASSOC);


// --------------------------
// Recent Admissions (last 5 students)
// $recent_admissions = $conn->query("
//     SELECT student_name, father_name, current_class, admission_date, photo 
//     FROM students 
//     ORDER BY admission_date DESC 
//     LIMIT 5
// ")->fetch_all(MYSQLI_ASSOC);
// ?>
<!-- <script src="https://cdn.jsdelivr.net/npm/notyf@3/notyf.min.js"></script> -->
<script>
    const notyf = new Notyf({
        duration: 3000,
        position: {
            x: 'right',
            y: 'top'
        }
    });

    <?php
    if (isset($_SESSION['login_success'])) {
        echo "notyf.success('Login Successful!');";
        unset($_SESSION['login_success']);
    }
    ?>
</script>

<?php



$revenue_change = "+3.5%";
$sales_change = "+8.3%";
$purchase_change = "-2.1%";

?>
<style>
h6.text-muted {
    color: #ffffff !important;
    font-weight: lighter 600 bold !important; /* normal weight */
}
</style>


<div class="row">
    <!-- Total Students -->
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0"><?php echo $total_students; ?></h3>
                            <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success">
                            <span class="mdi mdi-account-multiple icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal text-white">Total Students</h6>
            </div>
        </div>
    </div>

    <!-- Total Boys -->
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0"><?php echo $total_boys; ?></h3>
                            <p class="text-success ml-2 mb-0 font-weight-medium">+2.1%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-info">
                            <span class="mdi mdi-gender-male icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Total Boys</h6>
            </div>
        </div>
    </div>

    <!-- Total Girls -->
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0"><?php echo $total_girls; ?></h3>
                            <p class="text-danger ml-2 mb-0 font-weight-medium">-1.2%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-danger">
                            <span class="mdi mdi-gender-female icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Total Girls</h6>
            </div>
        </div>
    </div>

    <!-- Total Classes -->
    <div class="col-xl-3 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0"><?php echo $total_classes; ?></h3>
                            <p class="text-success ml-2 mb-0 font-weight-medium">+11%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success">
                            <span class="mdi mdi-school icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Total Classes</h6>
            </div>
        </div>
    </div>
</div>

<!-- Promoted Students & Expense -->
<div class="row">
    <div class="col-xl-6 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <h3 class="mb-0"><?php echo $promoted_students; ?></h3>
                            <p class="text-danger ml-2 mb-0 font-weight-medium">-2.4%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-danger">
                            <span class="mdi mdi-arrow-bottom-left icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Promoted Students (Last Month)</h6>
            </div>
        </div>
    </div>

    <div class="col-xl-6 col-sm-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-9">
                        <div class="d-flex align-items-center align-self-start">
                            <!-- <h3 class="mb-0">$<?php echo $expense_current; ?></h3> -->
                            <p class="text-success ml-2 mb-0 font-weight-medium">+3.5%</p>
                        </div>
                    </div>
                    <div class="col-3">
                        <div class="icon icon-box-success">
                            <span class="mdi mdi-cash-multiple icon-item"></span>
                        </div>
                    </div>
                </div>
                <h6 class="text-muted font-weight-normal">Expense Current</h6>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Students per Class (Bar Chart) -->
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Students per Class</h4>
                <canvas id="studentsPerClassChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Gender Ratio (Pie Chart) -->
    <div class="col-md-6 grid-margin stretch-card">
        <div class="card">
            <div class="card-body">
                <h4 class="card-title">Gender Ratio</h4>
                <canvas id="genderRatioChart"></canvas>
            </div>
        </div>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Students per Class - Bar Chart
    const ctxClass = document.getElementById('studentsPerClassChart').getContext('2d');
    const studentsPerClassChart = new Chart(ctxClass, {
        type: 'bar',
        data: {
            labels: <?php echo json_encode($class_labels); ?>,
            datasets: [{
                label: 'Number of Students',
                data: <?php echo json_encode($class_counts); ?>,
                backgroundColor: 'rgba(54, 162, 235, 0.6)',
                borderColor: 'rgba(54, 162, 235, 1)',
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    stepSize: 1
                }
            }
        }
    });

    // Gender Ratio - Pie Chart
    const ctxGender = document.getElementById('genderRatioChart').getContext('2d');
    const genderRatioChart = new Chart(ctxGender, {
        type: 'pie',
        data: {
            labels: <?php echo json_encode($gender_labels); ?>,
            datasets: [{
                label: 'Gender Distribution',
                data: <?php echo json_encode($gender_counts); ?>,
                backgroundColor: [
                    'rgba(255, 99, 132, 0.6)', // Female
                    'rgba(54, 162, 235, 0.6)'  // Male
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true
        }
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctxTransaction = document.getElementById('transaction-history').getContext('2d');

const transactionChart = new Chart(ctxTransaction, {
    type: 'bar', // or 'line' if you prefer
    data: {
        labels: <?php echo json_encode($transaction_labels); ?>,
        datasets: [{
            label: 'Students Overview',
            data: <?php echo json_encode($transaction_counts); ?>,
            backgroundColor: [
                'rgba(54, 162, 235, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(255, 99, 132, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(153, 102, 255, 0.6)'
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(255, 99, 132, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(153, 102, 255, 1)'
            ],
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, stepSize: 1 } }
    }
});
</script>

<?php include 'include/footer.php';
ob_end_flush();
?>