<?php
// /health_appointment_system/patient/dashboard.php
session_start();
if (!isset($_SESSION['patient_id'])) {
    header("Location: ../login/login.php");
    exit();
}

// Determine the current page to highlight the active link
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Dashboard</title>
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
      <h3 class="fw-bold text-success">Welcome, <?= $_SESSION['patient_name'] ?? 'Patient' ?></h3>
      <p class="text-muted">Manage your appointments and interact with healthcare providers</p>
    </div>

    <!-- Appointment Status -->
    <div class="row g-4">
      <div class="col-md-6">
        <div class="card dashboard-card">
          <div class="card-header bg-success text-white">
            <h5>Appointment Status</h5>
          </div>
          <div class="card-body appointment-status">
            <ul>
              <li>🔴 Pending: Appointment has been requested but not yet confirmed.</li>
              <li>🟢 Confirmed: Appointment has been accepted and scheduled by the doctor.</li>
              <li>🔄 Rescheduled: Original appointment time has been changed.</li>
              <li>❌ Cancelled: Appointment has been cancelled by either the patient or doctor.</li>
              <li>✅ Completed: The appointment has taken place successfully.</li>
              <li>🚶‍♂️ No Show: The patient did not attend the scheduled appointment without cancellation.</li>
            </ul>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Footer -->
<footer class="footer bg-light text-center p-3 mt-5">
  <p>&copy; <?= date("Y"); ?> Health Appointment System. All rights reserved.</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
