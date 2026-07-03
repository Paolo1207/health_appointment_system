<?php
// Include necessary files
include '../config/db.php';
session_start();

// Check if user is logged in as doctor
if (!isset($_SESSION['doctor_id'])) {
    header("Location: login.php");
    exit();
}

// Get appointment ID and new details from the form
$appointment_id = $_POST['appointment_id'];  // Get appointment ID
$status = $_POST['status'];  // New status
$symptoms = $_POST['symptoms'];  // Updated symptoms
$remarks = $_POST['remarks'];  // Updated remarks
$patient_id = $_POST['patient_id'];  // Patient ID from the form
$doctor_id = $_SESSION['doctor_id'];  // Get doctor ID from session

// Update the appointment in the database
$updateAppointmentQuery = "UPDATE appointments SET status = ?, symptoms = ?, remarks = ? WHERE id = ?";
$stmt = $conn->prepare($updateAppointmentQuery);
$stmt->bind_param("sssi", $status, $symptoms, $remarks, $appointment_id);
$stmt->execute();

// After updating, log the action in the audit logs
$action = "Update Appointment";
$description = "Doctor updated the appointment for patient " . $patient_first_name . " " . $patient_last_name . " to status: " . $status;
$action_type = 'appointment';

// Insert into the audit logs table
$auditQuery = "INSERT INTO audit_logs (action, action_description, action_type, performed_by, affected_user) VALUES (?, ?, ?, ?, ?)";
$auditStmt = $conn->prepare($auditQuery);
$auditStmt->bind_param("sssii", $action, $description, $action_type, $doctor_id, $patient_id);
$auditStmt->execute();

// Redirect back to the dashboard or a success page
header("Location: dashboard.php");
exit();
?>
