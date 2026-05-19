<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'];
$apt = $conn->query("SELECT * FROM appointments WHERE id = $id")->fetch_assoc();
if(!$apt) { $_SESSION['message'] = "Appointment not found!"; $_SESSION['msg_type'] = "danger"; header("Location: appointments.php"); exit(); }

$doctors = $conn->query("SELECT id, name, specialization FROM doctors ORDER BY name");

if(isset($_POST['update_appointment'])) {
    $patient_name = $_POST['patient_name']; $phone_number = $_POST['phone_number']; $doctor_id = $_POST['doctor_id']; $appointment_datetime = $_POST['appointment_datetime'];
    $stmt = $conn->prepare("UPDATE appointments SET patient_name=?, phone_number=?, doctor_id=?, appointment_datetime=? WHERE id=?");
    $stmt->bind_param("ssisi", $patient_name, $phone_number, $doctor_id, $appointment_datetime, $id);
    if($stmt->execute()) { $_SESSION['message'] = "Appointment updated!"; $_SESSION['msg_type'] = "success"; header("Location: appointments.php"); exit(); }
    else $error = "Error updating appointment.";
}
?>

<div class="card card-shadow"><div class="card-header bg-warning"><h4><i class="fas fa-edit"></i> Edit Appointment</h4></div>
<div class="card-body">
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="row"><div class="col-md-6 mb-3"><label>Patient Name</label><input type="text" name="patient_name" class="form-control" value="<?php echo htmlspecialchars($apt['patient_name']); ?>" required></div>
        <div class="col-md-6 mb-3"><label>Phone Number</label><input type="text" name="phone_number" class="form-control" value="<?php echo htmlspecialchars($apt['phone_number']); ?>" required></div>
        <div class="col-md-6 mb-3"><label>Select Doctor</label><select name="doctor_id" class="form-select" required><?php while($doc=$doctors->fetch_assoc()): ?><option value="<?php echo $doc['id']; ?>" <?php echo $doc['id']==$apt['doctor_id']?'selected':''; ?>><?php echo htmlspecialchars($doc['name']." - ".$doc['specialization']); ?></option><?php endwhile; ?></select></div>
        <div class="col-md-6 mb-3"><label>Appointment Date & Time</label><input type="datetime-local" name="appointment_datetime" class="form-control" value="<?php echo date('Y-m-d\TH:i',strtotime($apt['appointment_datetime'])); ?>" required></div></div>
        <button type="submit" name="update_appointment" class="btn btn-primary">Update Appointment</button>
        <a href="appointments.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>

<?php include 'footer.php'; ?>