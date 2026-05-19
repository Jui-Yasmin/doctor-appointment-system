<?php
include 'config.php';
include 'header.php';

// Add appointment
if(isset($_POST['add_appointment'])) {
    $patient_name = $_POST['patient_name']; $phone_number = $_POST['phone_number']; $doctor_id = $_POST['doctor_id']; $appointment_datetime = $_POST['appointment_datetime'];
    $stmt = $conn->prepare("INSERT INTO appointments (patient_name, phone_number, doctor_id, appointment_datetime) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $patient_name, $phone_number, $doctor_id, $appointment_datetime);
    if($stmt->execute()) { $_SESSION['message'] = "Appointment booked!"; $_SESSION['msg_type'] = "success"; }
    else { $_SESSION['message'] = "Error: " . $conn->error; $_SESSION['msg_type'] = "danger"; }
    header("Location: appointments.php"); exit();
}

// Delete appointment
if(isset($_GET['delete'])) {
    $id = $_GET['delete']; $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?"); $stmt->bind_param("i", $id);
    if($stmt->execute()) { $_SESSION['message'] = "Appointment deleted!"; $_SESSION['msg_type'] = "success"; }
    else { $_SESSION['message'] = "Error deleting appointment"; $_SESSION['msg_type'] = "danger"; }
    header("Location: appointments.php"); exit();
}

$doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name");
$appointments = $conn->query("SELECT a.*, d.name as doctor_name, d.specialization FROM appointments a JOIN doctors d ON a.doctor_id = d.id ORDER BY a.appointment_datetime DESC");
?>

<div class="card card-shadow"><div class="card-header bg-primary text-white"><h4><i class="fas fa-calendar-plus"></i> Appointment Management</h4></div>
<div class="card-body">
    <div class="card mb-4"><div class="card-header bg-light"><h5><i class="fas fa-plus-circle"></i> Book New Appointment</h5></div>
    <div class="card-body">
        <form method="POST">
            <div class="row">
                <div class="col-md-3 mb-3"><label>Patient Name</label><input type="text" name="patient_name" class="form-control" required></div>
                <div class="col-md-3 mb-3"><label>Phone Number</label><input type="text" name="phone_number" class="form-control" required></div>
                <div class="col-md-3 mb-3"><label>Select Doctor</label><select name="doctor_id" class="form-select" required><option value="">Choose</option><?php while($doc=$doctors->fetch_assoc()){ echo "<option value='{$doc['id']}'>".htmlspecialchars($doc['name']." - ".$doc['specialization'])."</option>"; } ?></select></div>
                <div class="col-md-2 mb-3"><label>Date & Time</label><input type="datetime-local" name="appointment_datetime" class="form-control" required></div>
                <div class="col-md-1 mb-3 d-flex align-items-end"><button type="submit" name="add_appointment" class="btn btn-success w-100">Book</button></div>
            </div>
        </form>
    </div></div>

    <h5><i class="fas fa-list"></i> All Appointments</h5>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark"><tr><th>ID</th><th>Patient</th><th>Phone</th><th>Doctor</th><th>Date & Time</th><th>Booked On</th><th>Actions</th></tr></thead>
            <tbody><?php if($appointments->num_rows>0): while($apt=$appointments->fetch_assoc()): ?>
            <tr><td><?php echo $apt['id']; ?></td><td><?php echo htmlspecialchars($apt['patient_name']); ?></td><td><?php echo htmlspecialchars($apt['phone_number']); ?></td><td><?php echo htmlspecialchars($apt['doctor_name']); ?></td><td><?php echo date('d M Y, h:i A',strtotime($apt['appointment_datetime'])); ?></td><td><?php echo date('d M Y',strtotime($apt['created_at'])); ?></td>
            <td class="action-buttons"><a href="edit_appointment.php?id=<?php echo $apt['id']; ?>" class="btn btn-sm btn-warning">Edit</a> <a href="?delete=<?php echo $apt['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a></td></tr>
            <?php endwhile; else: ?><tr><td colspan="7" class="text-center">No appointments found.</td></tr><?php endif; ?></tbody>
        </table>
    </div>
</div></div>

<?php include 'footer.php'; ?>