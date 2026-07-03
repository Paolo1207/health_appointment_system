<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Health Appointment System - Welcome</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Bootstrap 5 CDN -->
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
        .carousel-img {
            height: 400px;
            object-fit: cover;
        }
        @media (max-width: 768px) {
            .carousel-img {
                height: 180px;
            }
        }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Health Appointment System</a>
        <div class="d-flex">
            <a href="/health_appointment_system/patient/register.php" class="btn btn-green me-2">Register</a>
            <a href="/health_appointment_system/patient/login.php" class="btn btn-outline-success">Login</a>
        </div>
    </div>
</nav>

<!-- Carousel -->
<div class="container-fluid px-0 mt-2 mb-3">
    <div id="infoCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="/health_appointment_system/assets/img/booking.jpg" class="d-block w-100 carousel-img" alt="Booking Appointment">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                    <h5 class="text-light fw-bold">Book Appointments Anytime</h5>
                    <p class="text-light">Schedule your doctor’s visit online—even after hours or weekends.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="/health_appointment_system/assets/img/calendarr.jpg" class="d-block w-100 carousel-img" alt="Track Appointments">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                    <h5 class="text-light fw-bold">Track Your Medical Visits</h5>
                    <p class="text-light">Follow your appointment status: confirmed, rescheduled, or completed.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="/health_appointment_system/assets/img/secure.jpg" class="d-block w-100 carousel-img" alt="Secure System">
                <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
                    <h5 class="text-light fw-bold">Your Health, Protected</h5>
                    <p class="text-light">We secure your records with encrypted logins and safe access control.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#infoCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#infoCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>
</div>

<!-- Info Cards -->
<div class="container mb-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success">Real-Time Doctor Availability</h5>
                    <p class="card-text">See which doctors and nurses are online and book instantly.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success">Track Appointment Status</h5>
                    <p class="card-text">From pending to completed – know the status of your appointments anytime.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-success">User-Friendly Design</h5>
                    <p class="card-text">Optimized for desktop and mobile to ensure seamless access for all users.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
