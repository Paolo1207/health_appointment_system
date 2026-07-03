<?php
session_start();
if (!isset($_SESSION['doctor_id'])) {
    header("Location: ../login/login.php");
    exit();
}

include '../config/db.php';

// Fetch the appointments for the doctor
$doctor_id = $_SESSION['doctor_id'];
$appointmentsQuery = $conn->prepare("SELECT * FROM appointments WHERE doctor_id = ? ORDER BY appointment_date ASC");
$appointmentsQuery->bind_param("i", $doctor_id);
$appointmentsQuery->execute();
$appointments = $appointmentsQuery->get_result();
$appointmentsByDate = [];

while ($appointment = $appointments->fetch_assoc()) {
    $appointmentsByDate[$appointment['appointment_date']][] = $appointment;
}

// Get current month
$currentMonth = date('m');
$currentYear = date('Y');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Calendar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .calendar {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 1px;
            text-align: center;
        }
        .calendar .day {
            padding: 10px;
            background-color: #f9f9f9;
            border: 1px solid #ddd;
        }
        .calendar .day-header {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
        }
        .calendar .day.active {
            background-color: #90caf9;
        }
        .appointment-time {
            font-size: 0.8rem;
            color: #43a047;
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h3>Doctor's Calendar</h3>

    <!-- Calendar for the current month -->
    <div class="calendar">
        <!-- Calendar headers (Day names) -->
        <div class="day-header">Sun</div>
        <div class="day-header">Mon</div>
        <div class="day-header">Tue</div>
        <div class="day-header">Wed</div>
        <div class="day-header">Thu</div>
        <div class="day-header">Fri</div>
        <div class="day-header">Sat</div>

        <?php
        // Start and end date for current month
        $firstDayOfMonth = date('Y-m-01', strtotime("$currentYear-$currentMonth-01"));
        $lastDayOfMonth = date('Y-m-t', strtotime("$currentYear-$currentMonth-01"));
        
        // Get the first day of the week
        $startDay = date('w', strtotime($firstDayOfMonth));

        // Create calendar grid
        $daysInMonth = date('t', strtotime($firstDayOfMonth));
        $currentDay = 1;

        // Empty cells before the start day of the month
        for ($i = 0; $i < $startDay; $i++) {
            echo "<div class='day'></div>";
        }

        // Display each day of the month
        for ($day = $currentDay; $day <= $daysInMonth; $day++) {
            $date = "$currentYear-$currentMonth-" . str_pad($day, 2, '0', STR_PAD_LEFT);
            echo "<div class='day'>";
            echo "<strong>$day</strong>";

            // Display appointments for that day
            if (isset($appointmentsByDate[$date])) {
                foreach ($appointmentsByDate[$date] as $appointment) {
                    $time = date('h:i A', strtotime($appointment['appointment_date']));
                    echo "<div class='appointment-time'>$time</div>";
                }
            }
            echo "</div>";
        }
        ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
