<?php
include 'config.php';
include 'header.php';

$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT a.*, d.name as doctor_name, d.specialization FROM appointments a JOIN doctors d ON a.doctor_id = d.id";

if(!empty($search)) {
    $search_term = "%$search%";
    $stmt = $conn->prepare($query . " WHERE a.patient_name LIKE ? OR a.phone_number LIKE ? OR d.name LIKE ? ORDER BY a.appointment_datetime DESC");
    $stmt->bind_param("sss", $search_term, $search_term, $search_term);
    $stmt->execute();
    $appointments = $stmt->get_result();
} else {
    $appointments = $conn->query($query . " ORDER BY a.appointment_datetime DESC");
}
?>

<div class="card card-shadow"><div class="card-header bg-primary text-white"><h4><i class="fas fa-chart-bar"></i> Appointments Report & Search</h4></div>
<div class="card-body">
    <div class="card mb-4"><div class="card-header bg-light"><h5><i class="fas fa-search"></i> Search Appointments</h5></div>
    <div class="card-body">
        <form method="GET"><div class="row"><div class="col-md-10"><input type="text" name="search" class="form-control form-control-lg" placeholder="Search by Patient Name, Phone, or Doctor..." value="<?php echo htmlspecialchars($search); ?>"></div><div class="col-md-2"><button type="submit" class="btn btn-primary btn-lg w-100">Search</button></div></div></form>
        <?php if(!empty($search)): ?><div class="mt-2"><a href="report.php" class="btn btn-sm btn-secondary">Clear</a> <span class="ms-2">Results for: <strong><?php echo htmlspecialchars($search); ?></strong></span></div><?php endif; ?>
    </div></div>

    <h5><i class="fas fa-file-alt"></i> Appointment Report (<?php echo $appointments->num_rows; ?> records)</h5>
    <div class="table-responsive">
        <table class="table table-striped table-bordered">
            <thead class="table-dark"><tr><th>#</th><th>Patient Name</th><th>Phone</th><th>Doctor</th><th>Specialization</th><th>Appointment Date</th><th>Time</th><th>Booked Date</th></tr></thead>
            <tbody><?php if($appointments->num_rows>0): $cnt=1; while($apt=$appointments->fetch_assoc()): ?>
            <tr><td><?php echo $cnt++; ?></td><td><?php echo htmlspecialchars($apt['patient_name']); ?></td><td><?php echo htmlspecialchars($apt['phone_number']); ?></td><td><?php echo htmlspecialchars($apt['doctor_name']); ?></td><td><?php echo htmlspecialchars($apt['specialization']); ?></td><td><?php echo date('d M Y',strtotime($apt['appointment_datetime'])); ?></td><td><?php echo date('h:i A',strtotime($apt['appointment_datetime'])); ?></td><td><?php echo date('d M Y',strtotime($apt['created_at'])); ?></td></tr>
            <?php endwhile; else: ?><tr><td colspan="8" class="text-center">No records found.</td></tr><?php endif; ?></tbody>
        </table>
    </div>
    <div class="mt-3"><button onclick="window.print()" class="btn btn-secondary"><i class="fas fa-print"></i> Print</button> 
    <!-- <a href="report.php?export=csv&search=<?php echo urlencode($search); ?>" class="btn btn-info"><i class="fas fa-file-csv"></i> Export CSV</a> -->
</div>
</div></div>

<?php
// CSV Export
if(isset($_GET['export']) && $_GET['export']=='csv'){
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="appointment_report.csv"');
    $output = fopen('php://output','w');
    fputcsv($output,['Patient Name','Phone','Doctor','Specialization','Appointment Date','Time','Booked Date']);
    $csv_query = $query;
    if(!empty($search)){
        $st = "%$search%"; $stmt_csv = $conn->prepare($csv_query." WHERE a.patient_name LIKE ? OR a.phone_number LIKE ? OR d.name LIKE ? ORDER BY a.appointment_datetime DESC");
        $stmt_csv->bind_param("sss",$st,$st,$st); $stmt_csv->execute(); $results = $stmt_csv->get_result();
    } else { $results = $conn->query($csv_query." ORDER BY a.appointment_datetime DESC"); }
    while($row=$results->fetch_assoc()){
        fputcsv($output,[$row['patient_name'],$row['phone_number'],$row['doctor_name'],$row['specialization'],date('d M Y',strtotime($row['appointment_datetime'])),date('h:i A',strtotime($row['appointment_datetime'])),date('d M Y',strtotime($row['created_at']))]);
    }
    fclose($output); exit();
}
include 'footer.php';
?>