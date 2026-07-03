<?php 
session_start();
if (!isset($_SESSION['admin_id'])
) {
    header("Location: login.php");
    exit();
}

// Include database connection
include '../config/db.php';

$searchTermRaw = isset($_GET['search']) ? trim($_GET['search']) : '';
$roleFilter = isset($_GET['role']) ? trim($_GET['role']) : '';
$searchTerm = "%" . $searchTermRaw . "%"; // for LIKE queries

// Pagination setup
$resultsPerPage = 10;
$pageNumber = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($pageNumber - 1) * $resultsPerPage;


// Build WHERE clause and queries
$whereClause = "WHERE (CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR contact LIKE ?)";
$params = [$searchTerm, $searchTerm, $searchTerm];

// Default role filter is empty
$roleFilter = isset($_GET['role']) ? $_GET['role'] : '';
$searchTerm = isset($_GET['search']) ? $_GET['search'] : '';





// Define the query for patients and doctors based on filters with pagination
$patientsQuery = "SELECT id, first_name, last_name, email, contact, address, birthday, gender 
                  FROM patients 
                  WHERE (CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR contact LIKE ?)";
if ($roleFilter === 'Patient') {
    $patientsQuery .= " AND 'Patient' = 'Patient'";
}
$patientsQuery .= " LIMIT ?, ?";

$doctorsQuery = "SELECT id, first_name, last_name, email, contact, address, specialty, role 
                 FROM doctors 
                 WHERE (CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR contact LIKE ?)";
if ($roleFilter === 'Doctor') {
    $doctorsQuery .= " AND role = 'Doctor'";
}
$doctorsQuery .= " LIMIT ?, ?";


// Add the role filter to the queries
if ($roleFilter === 'Patient') {
    $patientsQuery .= " AND role = 'patient'";
} elseif ($roleFilter === 'Doctor') {
    $doctorsQuery .= " AND role = 'Doctor'";
}

// Prepare the search query with wildcards
$searchTerm = "%" . $searchTerm . "%"; // Adding wildcards for LIKE query

// Execute queries for patients and doctors
$patientsStmt = $conn->prepare($patientsQuery);
$patientsStmt->bind_param("ssssi", $searchTerm, $searchTerm, $searchTerm, $offset, $resultsPerPage);
$patientsStmt->execute();
$patientsResult = $patientsStmt->get_result();

$doctorsStmt = $conn->prepare($doctorsQuery);
$doctorsStmt->bind_param("ssssi", $searchTerm, $searchTerm, $searchTerm, $offset, $resultsPerPage);
$doctorsStmt->execute();
$doctorsResult = $doctorsStmt->get_result();

// Fetch total count for patients and doctors (for pagination)
$patientsCountQuery = "SELECT COUNT(*) AS total FROM patients WHERE CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR contact LIKE ?";
$doctorsCountQuery = "SELECT COUNT(*) AS total FROM doctors WHERE CONCAT(first_name, ' ', last_name) LIKE ? OR email LIKE ? OR contact LIKE ?";

// Count total results for patients
$patientsCountStmt = $conn->prepare($patientsCountQuery);
$patientsCountStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$patientsCountStmt->execute();
$patientsCountResult = $patientsCountStmt->get_result()->fetch_assoc();
$totalPatientsCount = $patientsCountResult['total'];

// Count total results for doctors
$doctorsCountStmt = $conn->prepare($doctorsCountQuery);
$doctorsCountStmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$doctorsCountStmt->execute();
$doctorsCountResult = $doctorsCountStmt->get_result()->fetch_assoc();
$totalDoctorsCount = $doctorsCountResult['total'];

// Calculate total records (patients + doctors)
$totalResults = $totalPatientsCount + $totalDoctorsCount;

// Calculate the total number of pages
$totalPages = ceil($totalResults / $resultsPerPage);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Users</title>

    <!-- Bootstrap and SB Admin 2 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/font-awesome@4.7.0/css/font-awesome.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/sb-admin-2/4.0.1/css/sb-admin-2.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Arial', sans-serif;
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
        }

        .table thead {
            background-color: #f4f7fa;
        }

        .search-bar {
            margin-bottom: 15px;
        }

        .pagination {
            margin-top: 20px;
        }

        .content-table {
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow-x: auto;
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
            <img src="/health_appointment_system/assets/img/logo.png" alt="Logo"> <!-- Update the logo path -->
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
                    <i class="fa fa-journal-text"></i> <!-- Audit logs icon -->
                    <span>Audit Logs</span>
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
            <div class="row">
                <!-- Search and Role Filter -->
                <div class="col-md-12 mb-4">
                    <div class="search-bar">
                        <input type="text" class="form-control" id="userSearch" name="search" value="<?= htmlspecialchars($searchTermRaw) ?>" placeholder="Search by name, email, contact..." oninput="filterUsers()">
<select class="form-select" id="roleFilter" name="role" onchange="filterUsers()">
    <option value="" <?= $roleFilter === '' ? 'selected' : '' ?>>All Roles</option>
    <option value="Patient" <?= $roleFilter === 'Patient' ? 'selected' : '' ?>>Patient</option>
    <option value="Doctor" <?= $roleFilter === 'Doctor' ? 'selected' : '' ?>>Doctor</option>
</select>

                </div>

                <!-- Users Information -->
                <div class="col-md-12">
                    <div class="card shadow mb-4 content-table">
                        <div class="card-header bg-primary text-white">
                            <h5>Users Information</h5>
                        </div>
                        <div class="card-body">
                            <p><strong>Total Results:</strong> <?= $totalPatientsCount + $totalDoctorsCount ?></p>
                            <p><strong>Search Results:</strong> <span id="searchCount">0</span></p>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Contact</th>
                                        <th>Role</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody id="userTableBody">
                                    <?php while ($patient = $patientsResult->fetch_assoc()) : ?>
                                        <tr class="patient-row">
                                            <td><?= $patient['first_name'] . ' ' . $patient['last_name'] ?></td>
                                            <td><?= $patient['email'] ?></td>
                                            <td><?= $patient['contact'] ?></td>
                                            <td>Patient</td>
                                            <td>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#userModal" onclick="viewUser(<?= $patient['id'] ?>, 'patient')">View</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>

                                    <?php while ($doctor = $doctorsResult->fetch_assoc()) : ?>
                                        <tr class="doctor-row">
                                            <td><?= $doctor['first_name'] . ' ' . $doctor['last_name'] ?></td>
                                            <td><?= $doctor['email'] ?></td>
                                            <td><?= $doctor['contact'] ?></td>
                                            <td>Doctor</td>
                                            <td>
                                                <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#userModal" onclick="viewUser(<?= $doctor['id'] ?>, 'doctor')">View</button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                            <!-- Pagination -->
                            <nav aria-label="Page navigation example">
                                <ul class="pagination">
                                    <li class="page-item <?= ($pageNumber <= 1) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?page=<?= $pageNumber - 1 ?>&search=<?= urlencode($searchTermRaw) ?>&role=<?= urlencode($roleFilter) ?>">Previous</a>
                                    </li>
                                    <?php for ($i = 1; $i <= $totalPages; $i++) : ?>
                                        <li class="page-item <?= ($pageNumber == $i) ? 'active' : '' ?>">
                                            <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($searchTermRaw) ?>&role=<?= urlencode($roleFilter) ?>"><?= $i ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    <li class="page-item <?= ($pageNumber >= $totalPages) ? 'disabled' : '' ?>">
                                        <a class="page-link" href="?page=<?= $pageNumber + 1 ?>&search=<?= urlencode($searchTermRaw) ?>&role=<?= urlencode($roleFilter) ?>">Next</a>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal to view user details -->
    <div class="modal fade" id="userModal" tabindex="-1" aria-labelledby="userModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userModalLabel">User Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p><strong>Name: </strong><span id="userName"></span></p>
                    <p><strong>Email: </strong><span id="userEmail"></span></p>
                    <p><strong>Contact: </strong><span id="userContact"></span></p>
                    <p><strong>Address: </strong><span id="userAddress"></span></p>
                    <p><strong>Role: </strong><span id="userRole"></span></p>
                    <hr>
                    <h6>Appointment History:</h6>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Action</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Remarks</th>
                            </tr>
                        </thead>
                        <tbody id="userHistory">
                            <!-- Appointment history will go here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- JS Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        function viewUser(userId, role) {
            // Fetch user details and appointment history via AJAX
            fetchUserDetails(userId, role);
        }

        function fetchUserDetails(userId, role) {
            fetch(`fetch_user_details.php?user_id=${userId}&role=${role}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('userName').innerText = data.user.first_name + ' ' + data.user.last_name;
                    document.getElementById('userEmail').innerText = data.user.email;
                    document.getElementById('userContact').innerText = data.user.contact;
                    document.getElementById('userAddress').innerText = data.user.address;
                    document.getElementById('userRole').innerText = data.user.role.charAt(0).toUpperCase() + data.user.role.slice(1);

                    let historyTable = document.getElementById('userHistory');
                    historyTable.innerHTML = ''; // Clear previous history

                    data.history.forEach(entry => {
                        let row = `<tr>
                                    <td>${entry.action}</td>
                                    <td>${entry.appointment_date}</td>
                                    <td>${entry.status}</td>
                                    <td>${entry.remarks || 'N/A'}</td>
                                </tr>`;
                        historyTable.innerHTML += row;
                    });
                })
                .catch(error => {
                    console.log('Error fetching user details:', error);
                });
        }

        function filterUsers() {
            let searchValue = document.getElementById('userSearch').value.toLowerCase();
            let roleFilter = document.getElementById('roleFilter').value.toLowerCase();
            let rows = document.getElementById('userTableBody').getElementsByTagName('tr');
            let searchCount = 0;

            for (let row of rows) {
                let name = row.cells[0].textContent.toLowerCase();
                let email = row.cells[1].textContent.toLowerCase();
                let contact = row.cells[2].textContent.toLowerCase();
                let role = row.cells[3].textContent.toLowerCase();

                // Check if the row matches both the search term and the selected role
                if (
                    (name.includes(searchValue) || email.includes(searchValue) || contact.includes(searchValue)) &&
                    (roleFilter === '' || role.includes(roleFilter))
                ) {
                    row.style.display = '';
                    searchCount++;
                } else {
                    row.style.display = 'none';
                }
            }
            document.getElementById('searchCount').textContent = searchCount;
        }

        // Call filterUsers whenever search or role changes
        document.getElementById('userSearch').addEventListener('input', filterUsers);
        document.getElementById('roleFilter').addEventListener('change', filterUsers);
    </script>

</body>

</html>
