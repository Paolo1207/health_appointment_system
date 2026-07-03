<?php
// register.php
include '../config/db.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $birthday = $_POST['birthday'];
    $email = trim($_POST['email']);
    $contact = trim($_POST['contact']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // Check for existing username or email
        $check = $conn->prepare("SELECT id FROM admins WHERE username = ? OR email = ?");
        $check->bind_param("ss", $username, $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Username or Email already exists.";
        } else {
            $stmt = $conn->prepare("INSERT INTO admins (username, first_name, middle_name, last_name, birthday, email, contact_number, password) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $username, $first_name, $middle_name, $last_name, $birthday, $email, $contact, $hashed_password);
            $stmt->execute();
        

            echo "<script>
                alert('Registration successful! Redirecting to login...');
                setTimeout(() => window.location.href = 'dashboard.php', 2000);
            </script>";
            exit();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Registration</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg shadow-sm sticky-top bg-white border-bottom">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold text-success" href="#">Health Appointment System</a>
  </div>
</nav>
<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow">
        <div class="card-header bg-success text-white"><h5>Administrator Registration</h5></div>
        <div class="card-body">
          <?php if ($error): ?><div class="alert alert-danger text-center"><?= $error ?></div><?php endif; ?>
          <form method="POST" novalidate>
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" placeholder="Enter username" required>
            </div>
            <div class="row">
              <div class="col-md-4 mb-3">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" placeholder="First name" required>
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name" class="form-control" placeholder="Middle name">
              </div>
              <div class="col-md-4 mb-3">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" placeholder="Last name" required>
              </div>
            </div>
            <div class="row">
              
              <div class="col-md-6 mb-3">
                <label class="form-label">Birthday</label>
                <input type="date" name="birthday" class="form-control" required>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label">Email Address</label>
              <input type="email" name="email" class="form-control" placeholder="e.g., admin@example.com" required>
            </div>
            <div class="mb-3">
              <label class="form-label">Contact Number</label>
              <input type="text" name="contact" class="form-control" placeholder="e.g., 09123456789" required>
            </div>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label">Password</label>
                <div class="input-group">
                  <input type="password" name="password" id="password" class="form-control" placeholder="Create password" required>
                  <span class="input-group-text" onclick="togglePassword('password', this)"><i class="bi bi-eye-slash"></i></span>
                </div>
                <div class="form-text text-muted">Password must be at least 6 characters long.</div>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label">Confirm Password</label>
                <div class="input-group">
                  <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Repeat password" required>
                  <span class="input-group-text" onclick="togglePassword('confirm_password', this)"><i class="bi bi-eye-slash"></i></span>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-success w-100">Register</button>
        
<div class="text-center mt-3">
  Already have an account? <a href="login.php">Login here</a>
</div>
      </div>
    </div>
  </div>
</div>
<script>
function togglePassword(id, icon) {
  const input = document.getElementById(id);
  const isPassword = input.type === 'password';
  input.type = isPassword ? 'text' : 'password';
  icon.innerHTML = isPassword ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
}
</script>
</body>
</html>
