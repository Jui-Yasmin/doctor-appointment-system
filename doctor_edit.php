<?php
include 'config.php';
include 'header.php';

$id = $_GET['id'];
$doctor = $conn->query("SELECT * FROM doctors WHERE id = $id")->fetch_assoc();
if(!$doctor) { $_SESSION['message'] = "Doctor not found!"; $_SESSION['msg_type'] = "danger"; header("Location: doctors.php"); exit(); }

if(isset($_POST['update_doctor'])) {
    $name = $_POST['name']; $specialization = $_POST['specialization']; $phone = $_POST['phone'];
    $stmt = $conn->prepare("UPDATE doctors SET name=?, specialization=?, phone=? WHERE id=?");
    $stmt->bind_param("sssi", $name, $specialization, $phone, $id);
    if($stmt->execute()) { $_SESSION['message'] = "Doctor updated!"; $_SESSION['msg_type'] = "success"; header("Location: doctors.php"); exit(); }
    else $error = "Error updating doctor.";
}
?>

<div class="card card-shadow"><div class="card-header bg-warning"><h4><i class="fas fa-edit"></i> Edit Doctor</h4></div>
<div class="card-body">
    <?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
    <form method="POST">
        <div class="mb-3"><label class="form-label">Doctor Name</label><input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($doctor['name']); ?>" required></div>
        <div class="mb-3"><label class="form-label">Specialization</label><input type="text" name="specialization" class="form-control" value="<?php echo htmlspecialchars($doctor['specialization']); ?>" required></div>
        <div class="mb-3"><label class="form-label">Phone</label><input type="text" name="phone" class="form-control" value="<?php echo htmlspecialchars($doctor['phone']); ?>" required></div>
        <button type="submit" name="update_doctor" class="btn btn-primary">Update Doctor</button>
        <a href="doctors.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>

<?php include 'footer.php'; ?>