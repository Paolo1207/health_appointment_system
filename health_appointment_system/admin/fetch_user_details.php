<?php
include '../config/db.php';

if (isset($_GET['user_id']) && isset($_GET['role'])) {
    $userId = $_GET['user_id'];
    $role = $_GET['role'];

    // Fetch user details
    if ($role == 'patient') {
        $userQuery = "SELECT id, first_name, last_name, email, contact, address, role FROM patients WHERE id = ?";
    } else {
        $userQuery = "SELECT id, first_name, last_name, email, contact, address, specialty, role FROM doctors WHERE id = ?";
    }

    $stmt = $conn->prepare($userQuery);
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $userResult = $stmt->get_result();
    $userData = $userResult->fetch_assoc();

    // Fetch user appointment history
    $appointmentsQuery = "SELECT a.appointment_date, a.status, a.remarks, al.action, al.action_date
                            FROM appointments a
                            LEFT JOIN appointment_logs al ON a.id = al.appointment_id
                            WHERE a.patient_id = ? OR a.doctor_id = ?
                            ORDER BY a.appointment_date DESC";
    $stmtHistory = $conn->prepare($appointmentsQuery);
    $stmtHistory->bind_param("ii", $userId, $userId); 
    $stmtHistory->execute();
    $historyResult = $stmtHistory->get_result();

    // Prepare response
    $response = [
        'user' => $userData,
        'history' => $historyResult->fetch_all(MYSQLI_ASSOC)
    ];

    echo json_encode($response);
}
?>
