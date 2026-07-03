<?php
include '../config/db.php';
session_start();

// Check if user is logged in as patient
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

// Fetch doctors/nurses from the database
$sql = "SELECT id, first_name, last_name, specialty, role FROM medical_staff WHERE role IN ('Doctor', 'Nurse')";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Doctors/Nurses</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Health Appointment System</a>
        <div class="d-flex">
            <a href="dashboard.php" class="btn btn-outline-success me-2">Dashboard</a>
            <a href="logout.php" class="btn btn-outline-danger">Logout</a>
        </div>
    </div>
</nav>

<div class="container mt-5">
    <h2 class="text-center">Available Doctors/Nurses</h2>
    <div class="row">
        <?php while ($doctor = $result->fetch_assoc()): ?>
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <?= $doctor['first_name'] . ' ' . $doctor['last_name'] ?>
                    </div>
                    <div class="card-body">
                        <p><strong>Specialty:</strong> <?= $doctor['specialty'] ?></p>
                        <p><strong>Role:</strong> <?= $doctor['role'] ?></p>
                        <a href="make_appointment.php?doctor_id=<?= $doctor['id'] ?>" class="btn btn-success">Make Appointment</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
