<?php
session_start();
if (!isset($_SESSION['user'])) {
    header("Location: /health_appointment_system/login/index.php");
    exit();
}

$user = $_SESSION['user'];

function redirectByRole($role) {
    switch ($role) {
        case 'admin':
            header("Location: /health_appointment_system/admin/dashboard.php");
            break;
        case 'doctor':
            header("Location: /health_appointment_system/doctor/dashboard.php");
            break;
        case 'patient':
            header("Location: /health_appointment_system/patient/dashboard.php");
            break;
    }
}
?>
