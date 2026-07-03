<?php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login/login.php");
    exit();
}

include '../config/db.php';

$success = $error = '';

// Fetch all available specialties (e.g., Cardiology, Neurology, etc.)
$specialtyQuery = $conn->prepare("SELECT DISTINCT specialty FROM doctors");
$specialtyQuery->execute();
$specialties = $specialtyQuery->get_result();

// Fetch doctors based on selected specialty
if (isset($_GET['specialty'])) {
    $specialty = $_GET['specialty'];

    // Fetch doctors with the selected specialty
    $doctorQuery = $conn->prepare("SELECT id, first_name, last_name, specialty FROM doctors WHERE specialty = ?");
    $doctorQuery->bind_param("s", $specialty);
    $doctorQuery->execute();
    $doctors = $doctorQuery->get_result();
}

// Fetch availability of the selected doctors if doctor_id is set
$availability = null;
if (isset($_GET['doctor_id'])) {
    $doctor_id = $_GET['doctor_id'];

    // Fetch the availability for the selected doctor
    $availabilityQuery = $conn->prepare("SELECT * FROM doctor_availability WHERE doctor_id = ?");
    $availabilityQuery->bind_param("i", $doctor_id);
    $availabilityQuery->execute();
    $availability = $availabilityQuery->get_result();
}

// Handle form submission for setting an appointment
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['book_appointment'])) {
    $appointment_date = $_POST['appointment_date'];
    $doctor_id = $_POST['doctor_id'];
    $patient_id = $_SESSION['patient_id'];
    $symptoms = $_POST['symptoms'];

    // Insert new appointment with Pending status
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, appointment_date, symptoms, status) VALUES (?, ?, ?, ?, 'Pending')");
    $stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $symptoms);
    
    if ($stmt->execute()) {
        $success = "Appointment booked successfully!";
    } else {
        $error = "Failed to book appointment.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment</title>

    <!-- Include Bootstrap CSS and Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(to bottom right, #e3f2fd, #ffffff);
        }
        .navbar {
            background-color: #ffffff;
            border-bottom: 2px solid #90caf9;
        }
        .navbar-brand {
            font-weight: bold;
            color: #2e7d32 !important;
        }
        .btn-green {
            background-color: #43a047;
            color: white;
        }
        .btn-green:hover {
            background-color: #388e3c;
        }
        .dashboard-card {
            border: 2px solid #90caf9;
            border-radius: 10px;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .section-title {
            color: #2e7d32;
        }
        .appointment-status ul {
            list-style-type: none;
            padding-left: 0;
        }
        .appointment-status ul li {
            background-color: #e8f5e9;
            margin: 5px 0;
            padding: 8px;
            border-radius: 5px;
            font-weight: bold;
        }
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 250px;
            background-color: #4CAF50;
            color: white;
            padding-top: 20px;
        }
        .sidebar a {
            color: white;
            padding: 10px;
            display: block;
            text-decoration: none;
            margin-left: 15px;
        }
        .sidebar a:hover {
            background-color: #388e3c;
        }
        .sidebar .active {
            background-color: #2e7d32; /* Highlight the active page */
            font-weight: bold;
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
            padding: 20px;
        }
        .profile-logo img {
            width: 80px;
            height: 80px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="profile text-center mb-4">
        <div class="profile-logo">
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo">
        </div>
        <h4>Welcome, <?= $_SESSION['patient_name'] ?? 'Patient' ?></h4>
    </div>
    <ul>
        <li><a href="dashboard.php" class="<?= ($current_page == 'dashboard.php') ? 'active' : '' ?>"><i class="bi bi-house-door"></i> Dashboard</a></li>
        <li><a href="add_appointment.php" class="<?= ($current_page == 'add_appointment.php') ? 'active' : '' ?>"><i class="bi bi-calendar-plus"></i> Add Appointment</a></li>
        <li><a href="post_review.php" class="<?= ($current_page == 'post_review.php') ? 'active' : '' ?>"><i class="bi bi-pencil"></i> Post Review</a></li>
        <li><a href="view_calendar.php" class="<?= ($current_page == 'view_calendar.php') ? 'active' : '' ?>"><i class="bi bi-calendar"></i> View Calendar</a></li>
        <li><a href="profile.php" class="<?= ($current_page == 'profile.php') ? 'active' : '' ?>"><i class="bi bi-person-circle"></i> View Profile</a></li>
        <li><a href="logout.php" class="<?= ($current_page == 'logout.php') ? 'active' : '' ?>"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
    </ul>
</div>

<!-- Content -->
<div class="content-container">
    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Health Appointment System</a>
        </div>
    </nav>

    <div class="container mt-4 mb-5">
        <div class="text-center mb-4">
            <h3 class="fw-bold text-success">Book Appointment</h3>
            <p class="text-muted">Select a specialty, choose a doctor, and book your appointment.</p>
        </div>

        <?php if ($success): ?>
            <div class="alert alert-success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="alert alert-danger"><?= $error ?></div>
        <?php endif; ?>

        <!-- Specialty Selection -->
        <div class="card">
            <div class="card-header">
                <h5>Select Specialty</h5>
            </div>
            <div class="card-body">
                <form action="add_appointment.php" method="GET">
                    <div class="mb-3">
                        <label for="specialty" class="form-label">Specialty</label>
                        <select name="specialty" id="specialty" class="form-control" required>
                            <option value="">Select Specialty</option>
                            <?php while ($row = $specialties->fetch_assoc()): ?>
                                <option value="<?= $row['specialty'] ?>" <?= isset($_GET['specialty']) && $_GET['specialty'] == $row['specialty'] ? 'selected' : '' ?>>
                                    <?= $row['specialty'] ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Search Doctors</button>
                </form>
            </div>
        </div>

        <!-- Display Doctors based on selected specialty -->
        <?php if (isset($_GET['specialty']) && $doctors->num_rows > 0): ?>
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Available Doctors</h5>
                </div>
                <div class="card-body">
                    <form action="add_appointment.php" method="GET">
                        <div class="mb-3">
                            <label for="doctor" class="form-label">Doctor</label>
                            <select name="doctor_id" id="doctor" class="form-control" required>
                                <option value="">Select Doctor</option>
                                <?php while ($doctor = $doctors->fetch_assoc()): ?>
                                    <option value="<?= $doctor['id'] ?>" <?= isset($_GET['doctor_id']) && $_GET['doctor_id'] == $doctor['id'] ? 'selected' : '' ?>>
                                        Dr. <?= $doctor['first_name'] . ' ' . $doctor['last_name'] ?> (<?= $doctor['specialty'] ?>)
                                    </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">View Availability</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Display Doctor Availability -->
        <?php if (isset($_GET['doctor_id']) && $availability && $availability->num_rows > 0): ?>
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Available Dates and Times</h5>
                </div>
                <div class="card-body">
                    <form action="add_appointment.php" method="POST">
                        <div class="mb-3">
                            <label for="appointment_date" class="form-label">Select Date and Time</label>
                            <select name="appointment_date" id="appointment_date" class="form-control" required>
                                <?php while ($row = $availability->fetch_assoc()): ?>
                                    <option value="<?= $row['availability_date'] ?> <?= $row['start_time'] ?>"><?= 
                                        date('d M Y', strtotime($row['availability_date'])) . ' - ' . 
                                        date('h:i A', strtotime($row['start_time'])) . ' to ' . 
                                        date('h:i A', strtotime($row['end_time']))
                                    ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>

                        <!-- Add Symptoms Field -->
                        <div class="mb-3">
                            <label for="symptoms" class="form-label">Add Symptoms</label>
                            <textarea name="symptoms" id="symptoms" class="form-control" rows="4" required></textarea>
                        </div>

                        <input type="hidden" name="doctor_id" value="<?= $_GET['doctor_id'] ?>">
                        <button type="submit" name="book_appointment" class="btn btn-primary">Book Appointment</button>
                    </form>
                </div>
            </div>
        <?php elseif (isset($_GET['doctor_id']) && $availability && $availability->num_rows == 0): ?>
            <div class="alert alert-warning">No availability found for this doctor at the moment.</div>
        <?php endif; ?>
    </div>
</div>

<!-- Footer -->
<footer class="footer bg-light text-center p-3 mt-5">
    <p>&copy; <?= date("Y"); ?> Health Appointment System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
