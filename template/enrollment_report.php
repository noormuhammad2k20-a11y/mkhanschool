<?php
include 'include/header.php';
include 'include/db.php';
check_login();

// Fetch enrollment report (Boys/Girls per Class + Status)
$query = "SELECT current_class, gender, status, COUNT(*) as total
          FROM students
          GROUP BY current_class, gender, status
          ORDER BY current_class ASC";
$result = mysqli_query($conn, $query);

$report = [];
while ($row = mysqli_fetch_assoc($result)) {
    $class = $row['current_class'];
    $gender = $row['gender']; // Male/Female
    $status = ucfirst(strtolower($row['status'])); // Regular/Irregular
    $report[$class][$gender][$status] = $row['total'];
}
?>
<style>
    /* Custom CSS to force Dark Table Body */
    .table-dark-custom tbody tr {
        background-color: #343a40 !important;
        /* Dark Grey background for rows */
        color: #f8f9fa !important;
        /* Light text color */
    }

    .table-dark-custom tbody td {
        background-color: #343a40 !important;
        /* Force dark background on cells */
        color: #f8f9fa !important;
        /* Light text color */
        border-color: #495057 !important;
        /* Darker border for definition */
    }

    /* For striped rows, make even rows slightly darker */
    .table-dark-custom.table-striped tbody tr:nth-of-type(even) td {
        background-color: #212529 !important;
        /* Even darker shade for stripes */
    }
</style>

<div class="container mt-3">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header" style="background-color:#198754 !important; color:white !important;">
                    <h4 class="mb-0 text-center">Enrollment Report (Boys/Girls & Status per Class)</h4>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped text-center table-dark-custom">
                            <thead style="background-color:#198754 !important; color:white !important;">
                                <tr>
                                    <th style="background-color:#198754 !important; color:white !important;">Class</th>
                                    <th style="background-color:#198754 !important; color:white !important;">Boys (Regular)</th>
                                    <th style="background-color:#198754 !important; color:white !important;">Boys (Irregular)</th>
                                    <th style="background-color:#198754 !important; color:white !important;">Girls (Regular)</th>
                                    <th style="background-color:#198754 !important; color:white !important;">Girls (Irregular)</th>
                                    <th style="background-color:#198754 !important; color:white !important;">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $totalBoysReg = $totalBoysIrr = $totalGirlsReg = $totalGirlsIrr = $grandTotal = 0;

                                foreach ($report as $class => $data) {
                                    $boysReg = $data['Male']['Regular'] ?? 0;
                                    $boysIrr = $data['Male']['Irregular'] ?? 0;
                                    $girlsReg = $data['Female']['Regular'] ?? 0;
                                    $girlsIrr = $data['Female']['Irregular'] ?? 0;

                                    $totalClass = $boysReg + $boysIrr + $girlsReg + $girlsIrr;

                                    $totalBoysReg += $boysReg;
                                    $totalBoysIrr += $boysIrr;
                                    $totalGirlsReg += $girlsReg;
                                    $totalGirlsIrr += $girlsIrr;
                                    $grandTotal += $totalClass;

                                    echo "<tr>
                                            <td>$class</td>
                                            <td>$boysReg</td>
                                            <td>$boysIrr</td>
                                            <td>$girlsReg</td>
                                            <td>$girlsIrr</td>
                                            <td>$totalClass</td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                            <tfoot style="background-color:#198754 !important; color:white !important;">
                                <tr>
                                    <td style="background-color:#198754 !important; color:white !important;"><b>Total</b></td>
                                    <td style="background-color:#198754 !important; color:white !important;"><b><?php echo $totalBoysReg; ?></b></td>
                                    <td style="background-color:#198754 !important; color:white !important;"><b><?php echo $totalBoysIrr; ?></b></td>
                                    <td style="background-color:#198754 !important; color:white !important;"><b><?php echo $totalGirlsReg; ?></b></td>
                                    <td style="background-color:#198754 !important; color:white !important;"><b><?php echo $totalGirlsIrr; ?></b></td>
                                    <td style="background-color:#198754 !important; color:white !important;"><b><?php echo $grandTotal; ?></b></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php include 'include/footer.php'; ?>