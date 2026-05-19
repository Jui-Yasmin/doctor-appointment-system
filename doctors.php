<?php
include 'config.php';
include 'header.php';

// Handle Add Doctor
if(isset($_POST['add_doctor'])) {
    $name = $_POST['name'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $stmt = $conn->prepare("INSERT INTO doctors (name, specialization, phone) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $specialization, $phone);
    if($stmt->execute()) {
        $_SESSION['message'] = "Doctor added successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error adding doctor: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: doctors.php");
    exit();
}

// Handle Delete Doctor
if(isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM doctors WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        $_SESSION['message'] = "Doctor deleted successfully!";
        $_SESSION['msg_type'] = "success";
    } else {
        $_SESSION['message'] = "Error deleting doctor: " . $conn->error;
        $_SESSION['msg_type'] = "danger";
    }
    header("Location: doctors.php");
    exit();
}

$doctors = $conn->query("SELECT * FROM doctors ORDER BY name");
?>

<div class="card card-shadow">
    <div class="card-header bg-primary text-white"><h4><i class="fas fa-user-md"></i> Manage Doctors</h4></div>
    <div class="card-body">
        <div class="card mb-4"><div class="card-header bg-light"><h5><i class="fas fa-plus-circle"></i> Add New Doctor</h5></div>
        <div class="card-body">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3"><label class="form-label">Doctor Name *</label><input type="text" name="name" class="form-control" required></div>
                    <div class="col-md-4 mb-3"><label class="form-label">Specialization *</label><input type="text" name="specialization" class="form-control" required></div>
                    <div class="col-md-3 mb-3"><label class="form-label">Phone *</label><input type="text" name="phone" class="form-control" required></div>
                    <div class="col-md-1 mb-3 d-flex align-items-end"><button type="submit" name="add_doctor" class="btn btn-primary w-100"><i class="fas fa-save"></i> Add</button></div>
                </div>
            </form>
        </div></div>

        <h5><i class="fas fa-list"></i> All Doctors</h5>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="table-dark"><tr><th>ID</th><th>Name</th><th>Specialization</th><th>Phone</th><th>Actions</th></tr></thead>
                <tbody>
                    <?php if($doctors->num_rows > 0): while($doc = $doctors->fetch_assoc()): ?>
                    <tr><td><?php echo $doc['id']; ?></td><td><?php echo htmlspecialchars($doc['name']); ?></td><td><?php echo htmlspecialchars($doc['specialization']); ?></td><td><?php echo htmlspecialchars($doc['phone']); ?></td>
                    <td class="action-buttons"><a href="doctor_edit.php?id=<?php echo $doc['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> Edit</a> <a href="?delete=<?php echo $doc['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this doctor?')"><i class="fas fa-trash"></i> Delete</a></td></tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="5" class="text-center">No doctors found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>