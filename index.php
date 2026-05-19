<?php
include 'config.php';
include 'header.php';

// Get statistics
$doctor_count = $conn->query("SELECT COUNT(*) as count FROM doctors")->fetch_assoc()['count'];
$appointment_count = $conn->query("SELECT COUNT(*) as count FROM appointments")->fetch_assoc()['count'];

// Get recent appointments
$recent_appointments = $conn->query("
    SELECT a.*, d.name as doctor_name 
    FROM appointments a 
    JOIN doctors d ON a.doctor_id = d.id 
    ORDER BY a.appointment_datetime DESC 
    LIMIT 5
");
?>

<div class="row">
    <div class="col-md-12">
        <div class="card card-shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0"><i class="fas fa-clinic-medical"></i> Welcome to Doctor Appointment System</h4>
            </div>
            <div class="card-body">
                <p class="lead">Manage your clinic appointments efficiently with our comprehensive system.</p>
                <hr>
                <div class="row text-center mt-4">
                    <div class="col-md-4 mb-3">
                        <div class="card bg-info text-white">
                            <div class="card-body">
                                <h1><?php echo $doctor_count; ?></h1>
                                <h5>Total Doctors</h5>
                                <a href="doctors.php" class="btn btn-light btn-sm mt-2">Manage Doctors</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-success text-white">
                            <div class="card-body">
                                <h1><?php echo $appointment_count; ?></h1>
                                <h5>Total Appointments</h5>
                                <a href="appointments.php" class="btn btn-light btn-sm mt-2">View Appointments</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card bg-warning text-white">
                            <div class="card-body">
                                <h1><i class="fas fa-chart-simple"></i></h1>
                                <h5>Reports & Analytics</h5>
                                <a href="report.php" class="btn btn-light btn-sm mt-2">Generate Report</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card card-shadow">
            <div class="card-header bg-secondary text-white">
                <h5><i class="fas fa-clock"></i> Recent Appointments</h5>
            </div>
            <div class="card-body">
                <?php if($recent_appointments->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr><th>Patient Name</th><th>Doctor</th><th>Phone</th><th>Date & Time</th></tr>
                            </thead>
                            <tbody>
                                <?php while($apt = $recent_appointments->fetch_assoc()): ?>
                                <tr><td><?php echo htmlspecialchars($apt['patient_name']); ?></td><td><?php echo htmlspecialchars($apt['doctor_name']); ?></td><td><?php echo htmlspecialchars($apt['phone_number']); ?></td><td><?php echo date('d M Y, h:i A', strtotime($apt['appointment_datetime'])); ?></td></tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No appointments found. <a href="appointments.php">Create your first appointment</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>