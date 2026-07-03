<?php
include '../config/db.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $first_name = trim($_POST['first_name']);
    $middle_name = trim($_POST['middle_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $contact = trim($_POST['contact']);
    $birthday = $_POST['birthday'];
    $gender = $_POST['gender'];
    $role = 'patient'; // fixed

    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Validation
    if (
        empty($first_name) || empty($last_name) || empty($email) || empty($contact) ||
        empty($birthday) || empty($gender) || empty($password) || empty($confirm) || empty($address)
    ) {
        $error = "Please fill out all required fields.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        // Check if email already exists
        $check = $conn->prepare("SELECT id FROM patients WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = "Email already registered.";
        } else {
            // Insert to DB
            $password_hash = password_hash($password, PASSWORD_BCRYPT);

            $stmt = $conn->prepare("INSERT INTO patients (first_name, middle_name, last_name, email, password, contact, birthday, gender, address, role) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssssss", $first_name, $middle_name, $last_name, $email, $password_hash, $contact, $birthday, $gender, $address, $role);            
            $stmt->execute();

            // Redirect to login page after successful registration
            echo "<script>
                alert('Registration successful! Redirecting to login...');
                window.location.href = '/health_appointment_system/patient/login.php';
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
    <title>Patient Registration</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/css/intlTelInput.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .register-card {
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
      
        .invalid-feedback {
            display: none;
            color: red;
            font-size: 0.875em;
            margin-top: 0.25rem;
        }

    </style>
  
<script src="https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/js/intlTelInput.min.js"></script>
<body>

<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Health Appointment System</a>
        <div class="d-flex">
            <a href="/health_appointment_system/patient/register.php" class="btn btn-green me-2">Register</a>
            <a href="/health_appointment_system/patient/login.php" class="btn btn-outline-success">Login</a>
        </div>
    </div>
</nav>

<!-- Registration Form -->
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="register-card">
                <h2 class="text-center section-title">Patient Registration</h2>
                <?php if ($error): ?>
                    <div class="error"><?= $error ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="first_name" class="form-label">First Name</label>
                            <input type="text" name="first_name" id="first_name" class="form-control" placeholder="First Name" required>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="middle_name" class="form-label">Middle Name</label>
                            <input type="text" name="middle_name" id="middle_name" class="form-control" placeholder="Middle Name" required>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="last_name" class="form-label">Last Name</label>
                            <input type="text" name="last_name" id="last_name" class="form-control" placeholder="Last Name" required>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" name="email" id="email" class="form-control" placeholder="Email Address" required>
                        <div class="invalid-feedback">This field is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Complete Address</label>
                        <textarea name="address" id="address" class="form-control" placeholder="Street No., Barangay, City/Municipality, Province" rows="3" required></textarea>
                        <div class="invalid-feedback">This field is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Contact Number</label>
                        <input type="tel" id="phone" name="contact" class="form-control" placeholder="Enter contact number" required>
                        <div class="invalid-feedback">This field is required.</div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="birthday" class="form-label">Birthday</label>
                            <input type="date" name="birthday" id="birthday" class="form-control" required>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="gender" class="form-label">Gender</label>
                            <select name="gender" id="gender" class="form-select" required>
                                <option value="">Select Gender</option>
                                <option value="Male">Male</option>
                                <option value="Female">Female</option>
                            </select>
                            <div class="invalid-feedback">This field is required.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
                            <span class="input-group-text" onclick="togglePassword('password', this)">
                                <i class="bi bi-eye-slash"></i>
                            </span>
                        </div>
                        <div class="form-text text-muted">
                            Password must be at least 6 characters long.
                        </div>
                        <div class="invalid-feedback">This field is required.</div>
                    </div>

                    <div class="mb-3">
                        <label for="confirm_password" class="form-label">Confirm Password</label>
                        <div class="input-group">
                            <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Confirm Password" required>
                            <span class="input-group-text" onclick="togglePassword('confirm_password', this)">
                                <i class="bi bi-eye-slash"></i>
                            </span>
                        </div>
                        <div class="form-text text-muted">
                            Your password must be at least 6 characters long.
                        </div>
                        <div class="invalid-feedback">This field is required.</div>
                    </div>

                    <input type="hidden" name="role" value="patient">
                    <button type="submit" class="btn btn-green w-100">Register</button>
                </form>

                <div class="text-center mt-3">
                    Already have an account? <a href="/health_appointment_system/patient/login.php">Login</a>
                </div>
                <div class="text-center mt-3">
                    <a href="/health_appointment_system/patient/forgot_password.php" class="text-decoration-none text-danger">Forgot Password?</a>
                </div>
                <div class="text-muted text-center mt-2" style="font-size: 0.9rem;">
                    This registration form is intended for <strong>patients</strong> only. Staff and admin accounts are handled by the clinic.
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS + Icons -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<script>
const phoneInputField = document.querySelector("#phone");
const iti = window.intlTelInput(phoneInputField, {
  preferredCountries: ["ph", "us", "gb"],
  separateDialCode: true,
  utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@17.0.19/build/js/utils.js"
});

const form = document.querySelector("form");
form.setAttribute("novalidate", true); // disable native browser validation

form.addEventListener("submit", function (e) {
  let isValid = true;
  const inputs = form.querySelectorAll("input, select, textarea");

  inputs.forEach(input => {
    const name = input.getAttribute("name");
    const error = input.parentElement.querySelector(".invalid-feedback");
    const value = input.value.trim();

    // Reset error message
    let message = "This field is required.";

    // Empty check
    if (input.hasAttribute("required") && value === "") {
      input.classList.add("is-invalid");
      if (error) {
        error.innerText = message;
        error.style.display = "block";
      }
      isValid = false;
    }

    // Format-specific validations
    else if (name === "email" && !/^\S+@\S+\.\S+$/.test(value)) {
      input.classList.add("is-invalid");
      if (error) {
        error.innerText = "Please enter a valid email address.";
        error.style.display = "block";
      }
      isValid = false;
    }
    else if (name === "password" && value.length < 6) {
      input.classList.add("is-invalid");
      if (error) {
        error.innerText = "Password must be at least 6 characters.";
        error.style.display = "block";
      }
      isValid = false;
    }
    else if (name === "confirm_password" && value !== form.querySelector("input[name='password']").value) {
      input.classList.add("is-invalid");
      if (error) {
        error.innerText = "Passwords do not match.";
        error.style.display = "block";
      }
      isValid = false;
    }
    else if (name === "contact") {
      const full_number = iti.getNumber();
      phoneInputField.value = full_number;
      if (!iti.isValidNumber()) {
        input.classList.add("is-invalid");
        if (error) {
          error.innerText = "Please enter a valid contact number.";
          error.style.display = "block";
        }
        isValid = false;
      } else {
        input.classList.remove("is-invalid");
        if (error) error.style.display = "none";
      }
    }
    else {
      input.classList.remove("is-invalid");
      if (error) error.style.display = "none";
    }
  });

  if (!isValid) {
    e.preventDefault(); // block form if any error
  }
});

document.querySelectorAll("input, select, textarea").forEach(input => {
  input.addEventListener("input", () => {
    if (input.classList.contains("is-invalid")) {
      input.classList.remove("is-invalid");
      const error = input.parentElement.querySelector(".invalid-feedback");
      if (error) error.style.display = "none";
    }
  });
});

function togglePassword(id, icon) {
    const input = document.getElementById(id);
    const isPassword = input.type === "password";
    input.type = isPassword ? "text" : "password";
    icon.innerHTML = isPassword ? '<i class="bi bi-eye"></i>' : '<i class="bi bi-eye-slash"></i>';
}
</script>

</body>
</html>
