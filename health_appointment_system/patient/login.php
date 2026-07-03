<?php
// login.php for patients
include '../config/db.php';
session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier']); // can be email or contact
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, first_name, password FROM patients WHERE (email = ? OR contact = ?) AND role = 'patient'");
    $stmt->bind_param("ss", $identifier, $identifier);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $first_name, $hashed_password);
        $stmt->fetch();
        if (password_verify($password, $hashed_password)) {
            $_SESSION['patient_id'] = $id;
            $_SESSION['patient_name'] = $first_name;
            

            echo "<script>
  alert('Login successful! Redirecting to dashboard...');
  setTimeout(function() {
    window.location.href = '/health_appointment_system/patient/dashboard.php';
  }, 2000);
</script>";
exit();


        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "No account found with that email or phone.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient Login</title>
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
    .login-card {
      border: 2px solid #90caf9;
      border-radius: 10px;
      padding: 30px;
      background: white;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .section-title {
      color: #2e7d32;
    }
    .error {
      color: red;
      text-align: center;
      margin-bottom: 10px;
    }
    .input-group-text {
      cursor: pointer;
    }
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Health Appointment System</a>
    <div class="d-flex">
      <a href="../patient/register.php" class="btn btn-green me-2">Register</a>
      <a href="login.php" class="btn btn-outline-success">Login</a>
    </div>
  </div>
</nav>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="login-card">
        <h2 class="text-center section-title">Patient Login</h2>
        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label for="identifier" class="form-label">Email or Contact Number</label>
            <input type="text" name="identifier" id="identifier" class="form-control" placeholder="Enter your email or phone" required>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" placeholder="Enter your password" required>
              <span class="input-group-text" onclick="togglePassword('password', this)"><i class="bi bi-eye-slash"></i></span>
            </div>
          </div>

          <div class="d-grid">
            <button type="submit" class="btn btn-green">Login</button>
          </div>
        </form>
        <div class="text-center mt-3">
          <a href="forgot_password.php" class="text-decoration-none text-danger">Forgot Password?</a>
        </div>
        <div class="text-center mt-2">
          Don’t have an account yet? <a href="../patient/register.php">Register here</a>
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
