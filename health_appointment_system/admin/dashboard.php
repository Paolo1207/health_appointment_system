<?php
// dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include '../config/db.php';

// Fetch system statistics from the database
$usersQuery = "SELECT COUNT(*) AS total_users FROM patients";
$appointmentsQuery = "SELECT COUNT(*) AS total_appointments, 
                              SUM(CASE WHEN status = 'Pending' THEN 1 ELSE 0 END) AS pending,
                              SUM(CASE WHEN status = 'Confirmed' THEN 1 ELSE 0 END) AS confirmed,
                              SUM(CASE WHEN status = 'Rescheduled' THEN 1 ELSE 0 END) AS rescheduled,
                              SUM(CASE WHEN status = 'Cancelled' THEN 1 ELSE 0 END) AS cancelled,
                              SUM(CASE WHEN status = 'Completed' THEN 1 ELSE 0 END) AS completed
                    FROM appointments";
$doctorsQuery = "SELECT COUNT(*) AS total_doctors FROM doctors";

$usersResult = $conn->query($usersQuery);
$appointmentsResult = $conn->query($appointmentsQuery);
$doctorsResult = $conn->query($doctorsQuery);

$users = $usersResult->fetch_assoc()['total_users'];
$appointments = $appointmentsResult->fetch_assoc();
$doctors = $doctorsResult->fetch_assoc();

// Prepare appointment data
$totalAppointments = $appointments['total_appointments'];
$pendingAppointments = $appointments['pending'];
$confirmedAppointments = $appointments['confirmed'];
$rescheduledAppointments = $appointments['rescheduled'];
$cancelledAppointments = $appointments['cancelled'];
$completedAppointments = $appointments['completed'];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- SB Admin 2 Bootstrap Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sb-admin-2/4.0.1/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        /* Custom CSS for Sidebar */
        body {
            font-family: 'Arial', sans-serif;
        }

        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #343a40;
            padding-top: 20px;
            color: white;
            transition: 0.3s;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 15px;
            display: block;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #575d63;
        }

        .sidebar .profile {
            padding: 15px;
            background-color: #4CAF50;
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar .profile img {
            border-radius: 50%;
            width: 60px;
            height: 60px;
        }

        .sidebar .profile .username {
            margin-top: 10px;
            font-weight: bold;
        }

        .content-container {
            margin-left: 270px;
            padding: 20px;
            width: calc(100% - 270px);
            overflow-x: auto;
        }

        .logout-btn {
            background-color: #dc3545;
            color: white;
            border: none;
            width: 100%;
            padding: 10px;
            text-align: center;
        }

        .logout-btn:hover {
            background-color: #c82333;
        }

        .brand-logo img {
            width: 40px;
            height: 40px;
        }

        .brand-logo {
            font-weight: bold;
            font-size: 1.5rem;
        }

        /* Adjustments for responsive layout */
        .sidebar {
            transition: width 0.3s ease;
        }

        .sidebar a {
            padding: 12px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .content-container {
                margin-left: 210px;
            }
        }

        @media (max-width: 576px) {
            .sidebar {
                width: 100%;
                position: relative;
            }

            .content-container {
                margin-left: 0;
            }
        }

        .card-container {
            margin-top: 20px;
        }

        .card {
            border-radius: 15px;
        }

        .card-title {
            font-size: 1.5rem;
        }

        .card-body {
            font-size: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="profile">
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo"> <!-- Update the logo path -->
            <div class="username">Welcome, <?= $_SESSION['admin_username'] ?? 'Admin' ?>!</div>
        </div>

        <ul class="list-unstyled">
            <li><a href="dashboard.php"><i class="fa fa-tachometer"></i> Dashboard</a></li>
            <li class="dropdown">
                <a href="#" data-bs-toggle="collapse" data-bs-target="#collapseManageUsers" aria-expanded="true" aria-controls="collapseManageUsers">
                    <i class="fa fa-users"></i> Manage Users <i class="fa fa-chevron-down"></i>
                </a>
                <div id="collapseManageUsers" class="collapse" aria-labelledby="headingOne" data-bs-parent="#accordionSidebar">
                    <div class="bg-dark py-2 collapse-inner rounded">
                        <a class="collapse-item" href="add_staff.php">Add Doctor</a>
                        <a class="collapse-item" href="view_users.php">View Users Information</a>
                    </div>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="audit_logs.php">
                    <i class="fa fa-history"></i> <!-- Audit logs icon -->
                    <span>Audit Logs</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fa fa-user-circle"></i> My Profile</a>
            </li>
            <li class="nav-item">
                <a class="nav-link logout-btn" href="logout.php">
                    <i class="fa fa-sign-out"></i> Logout</a>
            </li>
        </ul>
    </div>

    <!-- Content Area -->
    <div class="content-container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white topbar static-top shadow">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Health Appointment System</a>
            </div>
        </nav>

        <div class="container mt-4">
            <div class="row">
                <!-- Stats Section -->
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title"><?= $users ?></h5>
                            <p class="card-text">Users</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title"><?= $doctors['total_doctors'] ?></h5>
                            <p class="card-text">Doctors</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body">
                            <h5 class="card-title"><?= $totalAppointments ?></h5>
                            <p class="card-text">Appointments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title"><?= $pendingAppointments ?></h5>
                            <p class="card-text">Pending Appointments</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <!-- Appointment Statuses Section -->
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <h5>Appointments Status</h5>
                        </div>
                        <div class="card-body">
                            <ul>
                                <li>Pending: <?= $pendingAppointments ?> - Appointment has been requested but not yet confirmed.</li>
                                <li>Confirmed: <?= $confirmedAppointments ?> - Appointment has been accepted and scheduled by the doctor/nurse.</li>
                                <li>Rescheduled: <?= $rescheduledAppointments ?> - Original appointment time has been changed.</li>
                                <li>Cancelled: <?= $cancelledAppointments ?> - Appointment has been cancelled by either the patient or the doctor.</li>
                                <li>Completed: <?= $completedAppointments ?> - The appointment has taken place successfully.</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
