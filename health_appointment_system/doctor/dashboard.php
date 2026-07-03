<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Include necessary files and database connection
include '../config/db.php';

$success = $error = '';

// Fetch upcoming appointments for the doctor
$doctor_id = $_SESSION['doctor_id'];  // Use the session variable that holds the doctor_id
$appointmentsQuery = $conn->prepare("SELECT a.id, a.patient_id, a.appointment_date, a.status, p.first_name, p.last_name
                                     FROM appointments a
                                     JOIN patients p ON a.patient_id = p.id
                                     WHERE a.doctor_id = ? AND a.appointment_date >= NOW() 
                                     ORDER BY a.appointment_date ASC");
$appointmentsQuery->bind_param("i", $doctor_id);  // Bind the doctor_id
$appointmentsQuery->execute();
$appointments = $appointmentsQuery->get_result();

// Update appointment status (if action is submitted)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_status'])) {
    $appointment_id = $_POST['appointment_id'];
    $status = $_POST['status'];

    // Update appointment status in the database
    $updateQuery = $conn->prepare("UPDATE appointments SET status = ? WHERE id = ?");
    $updateQuery->bind_param("si", $status, $appointment_id);
    
    if ($updateQuery->execute()) {
        $success = "Appointment status updated successfully!";
    } else {
        $error = "Failed to update appointment status. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Dashboard</title>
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
        <li><a href="view_calendar.php"><i class="bi bi-person"></i> View Calendar</a></li>
        <li><a href="logout.php"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Content -->
<div class="content-container">
    <h3>Doctor Dashboard</h3>

    <!-- Success or Error Message -->
    <?php if ($success): ?>
        <div class="alert alert-success"><?= $success ?></div>
    <?php elseif ($error): ?>
        <div class="alert alert-danger"><?= $error ?></div>
    <?php endif; ?>

    <div class="card">
        <div class="card-header">
            <h5>Upcoming Appointments</h5>
        </div>
        <div class="card-body">
            <?php if ($appointments->num_rows > 0): ?>
                <table class="table appointment-table">
                    <thead>
                        <tr>
                            <th>Patient Name</th>
                            <th>Appointment Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($appointment = $appointments->fetch_assoc()): ?>
                            <tr>
                                <td><?= $appointment['first_name'] . ' ' . $appointment['last_name'] ?></td>
                                <td><?= date('d M Y, h:i A', strtotime($appointment['appointment_date'])) ?></td>
                                <td class="appointment-status"><?= $appointment['status'] ?></td>
                                <td>
                                    <!-- Update status form -->
                                    <form action="dashboard.php" method="POST">
                                        <input type="hidden" name="appointment_id" value="<?= $appointment['id'] ?>">
                                        <select name="status" class="form-control">
                                            <option value="Confirmed" <?= ($appointment['status'] == 'Confirmed') ? 'selected' : '' ?>>Confirm</option>
                                            <option value="Rescheduled" <?= ($appointment['status'] == 'Rescheduled') ? 'selected' : '' ?>>Reschedule</option>
                                            <option value="Cancelled" <?= ($appointment['status'] == 'Cancelled') ? 'selected' : '' ?>>Cancel</option>
                                            <option value="Completed" <?= ($appointment['status'] == 'Completed') ? 'selected' : '' ?>>Complete</option>
                                            <option value="No Show" <?= ($appointment['status'] == 'No Show') ? 'selected' : '' ?>>No Show</option>
                                        </select>
                                        <button type="submit" name="update_status" class="btn btn-primary btn-sm mt-2">Update</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p>No upcoming appointments.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>