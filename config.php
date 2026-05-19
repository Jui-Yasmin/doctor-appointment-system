<?php
session_start();
$host = 'localhost';
$user = 'root';
$password = '';
$database = 'das';

// Create connection without database
$conn = new mysqli($host, $user, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Create database if not exists
$sql = "CREATE DATABASE IF NOT EXISTS $database";
if (!$conn->query($sql)) {
    die("Error creating database: " . $conn->error);
}

// Select database
$conn->select_db($database);

// Create doctors table if not exists
$doctors_table = "CREATE TABLE IF NOT EXISTS doctors (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    specialization VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if (!$conn->query($doctors_table)) {
    die("Error creating doctors table: " . $conn->error);
}

// Create appointments table if not exists
$appointments_table = "CREATE TABLE IF NOT EXISTS appointments (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    phone_number VARCHAR(20) NOT NULL,
    doctor_id INT(11) NOT NULL,
    appointment_datetime DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE
)";
if (!$conn->query($appointments_table)) {
    die("Error creating appointments table: " . $conn->error);
}

// Insert sample doctors if table is empty
$check_doctors = $conn->query("SELECT COUNT(*) as count FROM doctors");
$row = $check_doctors->fetch_assoc();
if ($row['count'] == 0) {
    $sample_doctors = "INSERT INTO doctors (name, specialization, phone) VALUES
        ('Jui Yasmin', 'Cardiologist', '01511367222'),
        ('Asad Sheikh', 'Dermatologist', '01511467222'),
        ('Jesmin Akter', 'Pediatrician', '01741199316'),
        ('Labib Hasan', 'Orthopedic', '01645467222')";
    $conn->query($sample_doctors);
}
?>