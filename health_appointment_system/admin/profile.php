<?php
// profile.php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$success = $error = '';

// Fetch admin details
$stmt = $conn->prepare("SELECT * FROM admins WHERE id = ?");
$stmt->bind_param("i", $admin_id);
$stmt->execute();
$result = $stmt->get_result();
$admin = $result->fetch_assoc();

// Handle update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $birthday = $_POST['birthday'];
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);

    $update = $conn->prepare("UPDATE admins SET username=?, first_name=?, middle_name=?, last_name=?, birthday=?, email=?, contact_number=? WHERE id=?");
    $update->bind_param("sssssssi", $username, $first_name, $middle_name, $last_name, $birthday, $email, $contact, $admin_id);
    
    if ($update->execute()) {
        $_SESSION['admin_username'] = $username;
        $success = "Profile updated successfully.";
    } else {
        $error = "Failed to update profile.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Profile</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg sticky-top bg-white border-bottom shadow-sm">
  <div class="container-fluid">
  <a class="navbar-brand fw-bold text-success" href="dashboard.php">Health Appointment System</a>
 <!-- Profile Dropdown -->
<!-- Profile Dropdown -->
<div class="dropdown">
  <button class="btn btn-outline-success dropdown-toggle" type="button" id="profileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
    <i class="bi bi-person-circle"></i> <?= $_SESSION['admin_username'] ?? 'Admin' ?>
  </button>
  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
    <li class="dropdown-header">Logged in as <strong><?= $_SESSION['admin_username'] ?? 'Admin' ?></strong></li>
    <li><a class="dropdown-item" href="dashboard.php">🏠 Go to Dashboard</a></li>
    <li><a class="dropdown-item" href="profile.php">📝 View/Edit Profile</a></li>
    <li><hr class="dropdown-divider"></li>
    <li><a class="dropdown-item text-danger" href="logout.php">🚪 Logout</a></li>
  </ul>
</div>

  </div>
</nav>


<div class="container mt-4 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow">
        <div class="card-header bg-success text-white">My Profile</div>
        <div class="card-body">
          <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
          <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" value="<?= $admin['username'] ?>" required>
            </div>
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="<?= $admin['first_name'] ?>" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control" value="<?= $admin['middle_name'] ?>">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="<?= $admin['last_name'] ?>" required>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Birthday</label>
                <input type="date" name="birthday" class="form-control" value="<?= $admin['birthday'] ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Contact Number</label>
                <input type="text" name="contact" class="form-control" value="<?= $admin['contact_number'] ?>" required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" value="<?= $admin['email'] ?>" required>
            </div>
            <button type="submit" class="btn btn-success">Update Profile</button>
            <a href="change_password.php" class="btn btn-outline-primary float-end">Change Password</a>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
