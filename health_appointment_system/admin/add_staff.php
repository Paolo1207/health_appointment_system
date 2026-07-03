<?php
// add_staff.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include '../config/db.php';

$specialties = [
    'General Medicine', 'Pediatrics', 'Cardiology', 'Dermatology', 'Obstetrics and Gynecology',
    'Orthopedics', 'Psychiatry', 'Surgery', 'Neurology', 'Ophthalmology', 'Otolaryngology (ENT)',
    'Endocrinology', 'Urology', 'Oncology', 'Pulmonology', 'Rheumatology', 'Gastroenterology',
    'Nephrology', 'Hematology', 'Radiology'
];

$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_doctor'])) {
    // Get the form data
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $specialty = $_POST['specialty'];
    $role = 'Doctor'; // Role is fixed as Doctor for this form
    $address = trim($_POST['address']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Form validation
    if (empty($first_name) || empty($last_name) || empty($email) || empty($contact) || empty($specialty) || empty($address) || empty($password)) {
        $error = "Please fill out all required fields.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        // Check if the email already exists
        $checkEmail = $conn->prepare("SELECT id FROM doctors WHERE email = ?");
        $checkEmail->bind_param("s", $email);
        $checkEmail->execute();
        $checkEmail->store_result();

        if ($checkEmail->num_rows > 0) {
            $error = "A doctor with this email already exists.";
        } else {
            // Hash the password before storing it
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            // Insert the doctor into the database with confirm_password
            $stmt = $conn->prepare("INSERT INTO doctors (first_name, middle_name, last_name, email, contact, specialty, role, address, password, confirm_password) 
                                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $first_name, $middle_name, $last_name, $email, $contact, $specialty, $role, $address, $hashed_password, $hashed_password);

            if ($stmt->execute()) {
                // Get the doctor's ID after insertion
                $doctorId = $stmt->insert_id;

                // Log the action in the audit logs
                $action = "Add Doctor";
                $description = "Admin added a new doctor: $first_name $last_name";
                $action_type = 'update'; // 'create' can also be used here for initial creation

                $auditQuery = "INSERT INTO audit_logs (action, action_description, action_type, performed_by, affected_user) 
                               VALUES (?, ?, ?, ?, ?)";
                $auditStmt = $conn->prepare($auditQuery);
                $auditStmt->bind_param("sssii", $action, $description, $action_type, $_SESSION['admin_id'], $doctorId);
                $auditStmt->execute();

                $success = "Doctor added successfully!";
            } else {
                $error = "Failed to add doctor. Please try again.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Doctor</title>

    <!-- Bootstrap and SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sb-admin-2/4.0.1/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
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

        .table th,
        .table td {
            text-align: center;
        }

        .table thead {
            background-color: #f4f7fa;
        }

        .content-table {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow-x: auto;
        }

        .password-eye {
            cursor: pointer;
        }

        .alert {
            font-weight: bold;
            margin-top: 20px;
        }
    </style>
</head>

<body id="page-top">

   <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="profile">
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo"> <!-- Update the logo path -->
            <div class="username">Welcome, <?= $_SESSION['admin_username'] ?? 'Admin' ?>!</div>
        </div>
        <ul class="list-unstyled">
            <li><a href="dashboard.php"><i class="fa fa-tachometer"></i> Dashboard</a></li>

            <!-- Manage Users Dropdown -->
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

            <!-- Audit Logs -->
            <li class="nav-item">
                <a class="nav-link" href="audit_logs.php">
                    <i class="fa fa-history"></i> <!-- Audit logs icon -->
                    <span>Audit Logs</span>
                </a>
            </li>

            <!-- My Profile and Logout -->
            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fa fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link logout-btn" href="logout.php">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </a>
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
                <!-- Add Doctor Form -->
                <div class="col-md-12">
                    <div class="card shadow mb-4 content-table">
                        <div class="card-header bg-success text-white">
                            <h5>Add Doctor</h5>
                        </div>
                        <div class="card-body">
                            <?php if ($success): ?>
                                <div class="alert alert-success"><?= $success ?></div>
                            <?php elseif ($error): ?>
                                <div class="alert alert-danger"><?= $error ?></div>
                            <?php endif; ?>
                            

                            <form method="POST">
                                <div class="row">
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">First Name</label>
                                        <input type="text" name="first_name" class="form-control" required>
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Middle Name</label>
                                        <input type="text" name="middle_name" class="form-control">
                                    </div>
                                    <div class="col-md-4 mb-3">
                                        <label class="form-label">Last Name</label>
                                        <input type="text" name="last_name" class="form-control" required>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Email Address</label>
                                    <input type="email" name="email" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" name="contact" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Specialty</label>
                                    <select name="specialty" class="form-select" required>
                                        <?php foreach ($specialties as $specialty): ?>
                                            <option value="<?= $specialty ?>"><?= $specialty ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Address</label>
                                    <input type="text" name="address" class="form-control" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Password</label>
                                    <div class="input-group">
                                        <input type="password" name="password" id="password" class="form-control" required>
                                        <span class="input-group-text" onclick="togglePassword()"><i class="fa fa-eye" id="eye-icon"></i></span>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Confirm Password</label>
                                    <div class="input-group">
                                        <input type="password" name="confirm_password" class="form-control" required>
                                        <span class="input-group-text" onclick="toggleConfirmPassword()"><i class="fa fa-eye" id="confirm-eye-icon"></i></span>
                                    </div>
                                </div>
                                <button type="submit" name="add_doctor" class="btn btn-success">Add Doctor</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            var passwordField = document.getElementById("password");
            var eyeIcon = document.getElementById("eye-icon");
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        }

        function toggleConfirmPassword() {
            var confirmPasswordField = document.querySelector("input[name='confirm_password']");
            var confirmEyeIcon = document.getElementById("confirm-eye-icon");
            if (confirmPasswordField.type === "password") {
                confirmPasswordField.type = "text";
                confirmEyeIcon.classList.remove("fa-eye");
                confirmEyeIcon.classList.add("fa-eye-slash");
            } else {
                confirmPasswordField.type = "password";
                confirmEyeIcon.classList.remove("fa-eye-slash");
                confirmEyeIcon.classList.add("fa-eye");
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>  
