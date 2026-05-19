<?php
include 'config.php';
include 'header.php';
?>

<div class="card card-shadow"><div class="card-header bg-info text-white"><h4><i class="fas fa-info-circle"></i> About This System</h4></div>
<div class="card-body">
    <div class="row"><div class="col-md-6">
        <h5>Project Information</h5>
        <ul class="list-group"><li class="list-group-item"><strong>Project Name:</strong> Doctor Appointment Management System</li><li class="list-group-item"><strong>Semester:</strong> Final Project</li><li class="list-group-item"><strong>Technologies:</strong> HTML, Bootstrap, PHP, MySQLi</li><li class="list-group-item"><strong>Features:</strong> Doctor CRUD, Appointment (Add/Edit/Delete), Search & Report, Responsive Design</li></ul>
    </div><div class="col-md-6">
        <h5>Developer Info</h5>
        <ul class="list-group"><li class="list-group-item"><strong>Developed by:</strong> Jui Yasmin</li><li class="list-group-item"><strong>University:</strong> International University Of Business And Technology</li><li class="list-group-item"><strong>Course:</strong> Database Management System</li><li class="list-group-item"><strong>Contact:</strong> jui.yasmin83@gamil.com</li></ul>
        <div class="alert alert-success mt-3"><i class="fas fa-check-circle"></i> System completed successfully with all required features!</div>
    </div></div>
    <hr>
    <h5>System Guide</h5>
    <div class="row"><div class="col-md-3 text-center"><div class="card bg-light p-2"><i class="fas fa-user-md fa-2x text-primary"></i><p>Manage Doctors</p></div></div><div class="col-md-3 text-center"><div class="card bg-light p-2"><i class="fas fa-calendar-alt fa-2x text-success"></i><p>Book Appointments</p></div></div><div class="col-md-3 text-center"><div class="card bg-light p-2"><i class="fas fa-edit fa-2x text-warning"></i><p>Edit/Delete Records</p></div></div><div class="col-md-3 text-center"><div class="card bg-light p-2"><i class="fas fa-chart-line fa-2x text-info"></i><p>Generate Reports</p></div></div></div>
</div></div>

<?php include 'footer.php'; ?>