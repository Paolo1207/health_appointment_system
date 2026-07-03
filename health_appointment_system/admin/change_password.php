<?php
// change_password.php
include '../config/db.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    $stmt = $conn->prepare("SELECT password FROM admins WHERE id = ?");
    $stmt->bind_param("i", $admin_id);
    $stmt->execute();
    $stmt->bind_result($hashed);
    $stmt->fetch();
    $stmt->close();

    if (!password_verify($current, $hashed)) {
        $error = "Current password is incorrect.";
    } elseif (strlen($new) < 6) {
        $error = "New password must be at least 6 characters.";
    } elseif ($new !== $confirm) {
        $error = "New passwords do not match.";
    } else {
        $new_hashed = password_hash($new, PASSWORD_BCRYPT);
        $update = $conn->prepare("UPDATE admins SET password = ? WHERE id = ?");
        $update->bind_param("si", $new_hashed, $admin_id);
        if ($update->execute()) {
            $success = "Password changed successfully.";
        } else {
            $error = "Failed to change password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Change Password</title>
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
    <div class="col-md-6">
      <div class="mb-3">
        <a href="profile.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a>
      </div>
      <div class="card shadow">
        <div class="card-header bg-success text-white">Change Password</div>
        <div class="card-body">
          <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
          <?php if ($error): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>
          <form method="POST">
            <div class="mb-3">
              <label class="form-label">Current Password</label>
              <div class="input-group">
                <input type="password" name="current_password" id="current_password" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('current_password', this)"><i class="bi bi-eye-slash"></i></span>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">New Password</label>
              <div class="input-group">
                <input type="password" name="new_password" id="new_password" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('new_password', this)"><i class="bi bi-eye-slash"></i></span>
              </div>
              <div class="form-text text-muted">Password must be at least 6 characters.</div>
            </div>
            <div class="mb-3">
              <label class="form-label">Confirm New Password</label>
              <div class="input-group">
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
                <span class="input-group-text" onclick="togglePassword('confirm_password', this)"><i class="bi bi-eye-slash"></i></span>
              </div>
            </div>
            <button type="submit" class="btn btn-success">Update Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePassword(id, el) {
  const input = document.getElementById(id);
  const icon = el.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  }
}
</script>
</body>
</html>
