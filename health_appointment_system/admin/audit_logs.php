<?php 
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

// Include database connection
include '../config/db.php';

// Set the limit for pagination
$resultsPerPage = 10;  // You can change this to your preferred number of results per page
$pageNumber = isset($_GET['page']) ? $_GET['page'] : 1;
$offset = ($pageNumber - 1) * $resultsPerPage;

// Fetch audit logs
$query = "SELECT *, DATE(action_date) AS action_date_only, TIME(action_date) AS action_time_only FROM audit_logs ORDER BY action_date DESC LIMIT ?, ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $offset, $resultsPerPage);
$stmt->execute();
$result = $stmt->get_result();

// Fetch total count for audit logs (for pagination)
$countQuery = "SELECT COUNT(*) AS total FROM audit_logs";
$countStmt = $conn->prepare($countQuery);
$countStmt->execute();
$countResult = $countStmt->get_result()->fetch_assoc();
$totalResults = $countResult['total'];

// Calculate the total number of pages
$totalPages = ceil($totalResults / $resultsPerPage);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Audit Logs</title>

    <!-- Bootstrap and SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sb-admin-2/4.0.1/css/sb-admin-2.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 12px; /* Smaller font size */
        }

        .sidebar {
            width: 250px;
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            background-color: #343a40;
            padding-top: 20px;
            color: white;
            transition: 0.3s;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 15px;
            display: block;
            transition: background-color 0.3s;
        }

        .sidebar a:hover {
            background-color: #575d63;
        }

        .sidebar .profile {
            padding: 15px;
            background-color: #4CAF50;
            margin-bottom: 20px;
            text-align: center;
        }

        .sidebar .profile img {
            border-radius: 50%;
            width: 60px;
            height: 60px;
        }

        .sidebar .profile .username {
            margin-top: 10px;
            font-weight: bold;
        }

        .content-container {
            margin-left: 270px;
            padding: 20px;
            width: calc(100% - 270px);
            overflow-x: auto;
            background-color: #f4f7fa;
        }

        .table th,
        .table td {
            text-align: center;
            font-size: 12px; /* Smaller font size */
        }

        .table thead {
            background-color: #f4f7fa;
        }

        .content-table {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow-x: auto;
        }

        .search-bar {
            margin-bottom: 15px;
        }

        .pagination {
            margin-top: 20px;
        }

        .pagination .page-item {
            font-size: 12px; /* Smaller font size */
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content-container {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body id="page-top">

    <!-- Sidebar -->
    <div class="sidebar">
        <div class="profile">
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo">
            <div class="username">Welcome, <?= $_SESSION['admin_username'] ?? 'Admin' ?>!</div>
        </div>

        <ul class="list-unstyled">
            <li><a href="dashboard.php"><i class="fa fa-tachometer"></i> Dashboard</a></li>
            <li class="dropdown">
                <a href="#" data-bs-toggle="collapse" data-bs-target="#collapseManageUsers" aria-expanded="true" aria-controls="collapseManageUsers">
                    <i class="fa fa-users"></i> Manage Users <i class="fa fa-chevron-down"></i>
                </a>
                <div id="collapseManageUsers" class="collapse" aria-labelledby="headingOne" data-bs-parent="#accordionSidebar">
                    <div class="bg-dark py-2 collapse-inner rounded">
                        <a class="collapse-item" href="add_staff.php">Add Doctor</a>
                        <a class="collapse-item" href="view_users.php">View Users Information</a>
                    </div>
                </div>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="audit_logs.php">
                    <i class="fa fa-history"></i> Audit Logs
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="profile.php">
                    <i class="fa fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
            </li>

            <li class="nav-item">
                <a class="nav-link logout-btn" href="logout.php">
                    <i class="fa fa-sign-out"></i>
                    <span>Logout</span>
                </a>
            </li>
        </ul>
    </div>

    <!-- Content Area -->
    <div class="content-container">
        <nav class="navbar navbar-expand-lg navbar-light bg-white topbar static-top shadow">
            <div class="container-fluid">
                <a class="navbar-brand" href="#">Health Appointment System</a>
            </div>
        </nav>

        <div class="container mt-4">
            <h3>Audit Logs</h3>

            <!-- Logs Table -->
            <table class="table table-bordered text-center">
                <thead>
                    <tr>
                        <th>Action</th>
                        <th>Description</th>
                        <th>Performed By</th>
                        <th>Affected User</th>
                        <th>Action Date</th>
                        <th>Action Time</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['action'] ?></td>
                                <td><?= $row['action_description'] ?></td>
                                <td><?= $row['performed_by'] ?></td>  <!-- Admin or Doctor -->
                                <td><?= $row['affected_user'] ?></td> <!-- Affected user (patient, doctor, etc.) -->
                                <td><?= $row['action_date_only'] ?></td>
                                <td><?= $row['action_time_only'] ?></td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr><td colspan="6">No logs found.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav aria-label="Page navigation example">
                <ul class="pagination">
                    <li class="page-item <?= ($pageNumber <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $pageNumber - 1 ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($pageNumber == $i) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($pageNumber >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $pageNumber + 1 ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
