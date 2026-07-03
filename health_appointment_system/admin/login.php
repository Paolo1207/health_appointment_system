<?php
// Start the session
session_start();

// Include the database connection
include '../config/db.php';

// Initialize error message variable
$error = '';

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get the username or email and password from POST data
    $input = trim($_POST['username_or_email']);
    $password = $_POST['password'];

    // Prepare the SQL query to fetch admin data using either username or email
    $stmt = $conn->prepare("SELECT id, username, email, password FROM admins WHERE username = ? OR email = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if we found an admin with the given username or email
    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // Login successful, set session variables
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];

            // Redirect to the dashboard
            echo "<script>
                    alert('Login successful! Redirecting to dashboard...');
                    setTimeout(() => window.location.href = 'dashboard.php', 2000);
                  </script>";
            exit();
        } else {
            // Incorrect password
            $error = "Incorrect password.";
        }
    } else {
        // No account found with the provided username or email
        $error = "No account found with that username or email.";
    }
}

// Close the database connection
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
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
  </div>
</nav>

<div class="container mt-5 mb-5">
  <div class="row justify-content-center">
    <div class="col-md-6">
      <div class="login-card">
        <h2 class="text-center section-title">Admin Login</h2>
        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
          <div class="mb-3">
            <label for="username_or_email" class="form-label">Username or Email</label>
            <input type="text" name="username_or_email" id="username_or_email" class="form-control" placeholder="Enter your username or email" required>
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
