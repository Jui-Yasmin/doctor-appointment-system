# Doctor Appointment System (PHP Project)

## Project Description
This is a simple Doctor Appointment System developed using PHP and MySQL.  
The system allows storing doctor information and managing patient appointments.

---

## Requirements
- PHP (version 7 or higher)
- MySQL or MariaDB
- XAMPP / WAMP / LAMP server
- Web browser

---

## How to Run the Project

### Step 1: Start Server
- Open XAMPP Control Panel
- Start Apache
- Start MySQL

### Step 2: Copy Project
- Copy the project folder
- Paste it inside:



### Step 3: Run Project
- Open browser
- Go to:


---

## Database Setup
- Database name: `das`
- Tables:
- doctors
- appointments

The system will automatically:
- Create the database if it does not exist
- Create required tables
- Insert sample doctor data if empty

---

## Table Structure

### Doctors Table
- id (Primary Key)
- name
- specialization
- phone
- created_at

### Appointments Table
- id (Primary Key)
- patient_name
- phone_number
- doctor_id (Foreign Key)
- appointment_datetime
- created_at
- updated_at

---

## Features
- Automatic database creation
- Doctor management
- Appointment booking system
- Simple and user-friendly

---

## Configuration
Default database settings:



If your MySQL has a password, update it in the PHP file:
```php
$password = 'your_password';



If you want a **:contentReference[oaicite:0]{index=0}** or a **:contentReference[oaicite:1]{index=1}**, I can make that too 👍