<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Include necessary files and database connection
include '../config/db.php';

$success = $error = '';

// Fetch current availability of the doctor
$doctor_id = $_SESSION['doctor_id'];
$availabilityQuery = $conn->prepare("SELECT * FROM doctor_availability WHERE doctor_id = ?");
$availabilityQuery->bind_param("i", $doctor_id);
$availabilityQuery->execute();
$availability = $availabilityQuery->get_result();

// Handle form submission for setting availability
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['set_availability'])) {
    $availability_date = $_POST['availability_date'];
    $start_time = $_POST['start_time'];
    $end_time = $_POST['end_time'];

    // Insert the availability into doctor_availability table
    $stmt = $conn->prepare("INSERT INTO doctor_availability (doctor_id, availability_date, start_time, end_time) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $doctor_id, $availability_date, $start_time, $end_time);

    if ($stmt->execute()) {
        $success = "Availability set successfully!";
    } else {
        $error = "Failed to set availability. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Set Availability</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
          .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background-color: #4CAF50;
            color: white;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar a {
            color: white;
            padding: 12px;
            display: block;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #388e3c;
        }

        .sidebar .active {
            background-color: #2e7d32;
        }

        .sidebar ul {
            list-style-type: none;
            padding-left: 0;
        }

        .sidebar ul li {
            padding: 8px 0;
        }

        .content-container {
            margin-left: 260px;
            padding: 30px;
        }

        /* Card styling */
        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: white;
            margin-top: 30px;
        }

        .card-header {
            background-color: #4CAF50;
            color: white;
            font-size: 1.5rem;
        }

        .form-control {
            border-radius: 5px;
            box-shadow: inset 0 0 5px rgba(0, 0, 0, 0.1);
            margin-bottom: 15px;
        }

        .btn-primary {
            background-color: #43a047;
            color: white;
            border: none;
        }

        .btn-primary:hover {
            background-color: #388e3c;
        }

        .alert {
            margin-top: 20px;
        }

        .profile-logo img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }

        .profile h4 {
            font-size: 1.5rem;
            color: white;
        }

        .appointment-table th, .appointment-table td {
            padding: 12px;
        }

        .appointment-table th {
            background-color: #f1f1f1;
        }

        .appointment-status {
            background-color: #e8f5e9;
            font-weight: bold;
            border-radius: 5px;
            padding: 5px;
        }

        .content-container {
            margin-left: 260px;
            padding: 30px;
        }

        .card {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            background-color: white;
            margin-top: 30px;
        }

        .form-control {
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="text-center mb-4">
        <div class="profile-logo">
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo">
        </div>
        <h4>Welcome, <?= $_SESSION['first_name'] ?? 'Doctor' ?></h4>
    </div>
    <ul>
        <li><a href="dashboard.php" class="active"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li><a href="set_availability.php"><i class="bi bi-calendar-check"></i> Set Availability</a></li>
        <li><a href="view_patients.php"><i class="bi bi-person"></i> View Patients</a></li>
        <li><a href="view_patients.php"><i class="bi bi-person"></i> View Calendar</a></li>
        <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Content -->
<div class="content-container">
    <h3>Set Your Availability</h3>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <!-- Form to set availability -->
    <div class="card">
        <div class="card-header">
            <h5>Set Availability</h5>
        </div>
        <div class="card-body">
            <form action="set_availability.php" method="POST">
                <div class="mb-3">
                    <label for="availability_date" class="form-label">Date</label>
                    <input type="date" name="availability_date" id="availability_date" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="start_time" class="form-label">Start Time</label>
                    <input type="time" name="start_time" id="start_time" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label for="end_time" class="form-label">End Time</label>
                    <input type="time" name="end_time" id="end_time" class="form-control" required>
                </div>
                <button type="submit" name="set_availability" class="btn btn-primary">Set Availability</button>
            </form>
        </div>
    </div>

    <h4>Current Availability</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                <th>Start Time</th>
                <th>End Time</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $availability->fetch_assoc()): ?>
                <tr>
                    <td><?= date('d M Y', strtotime($row['availability_date'])) ?></td>
                    <td><?= date('h:i A', strtotime($row['start_time'])) ?></td>
                    <td><?= date('h:i A', strtotime($row['end_time'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
