<?php
// 1. CONNECT TO DATABASE
include 'connection.php'; // your DB connection file

// 2a. GET TOTAL ACTIVE VOLUNTEERS
$active = $conn->query("SELECT COUNT(*) FROM volunteers WHERE LOWER(status) = 'active'")->fetch_row()[0];
// 2. GET TOTAL VOLUNTEERS
$total = $conn->query("SELECT COUNT(*) FROM volunteers")->fetch_row()[0];

// 3. FETCH VOLUNTEER DATA
$sql = "SELECT * FROM volunteers";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>SK Youth Project Management System - Volunteers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .volunteer-status {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-active { background-color: #d4edda; color: #155724; }
        .status-inactive { background-color: #f8d7da; color: #721c24; }
        .volunteer-photo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
        }
    </style>
</head>
<body>
    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="base.html">SK Youth PMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="dash-projects.php"><i class="fas fa-project-diagram"></i> Projects</a></li>
                    <li class="nav-item"><a class="nav-link" href="dash-finances.html"><i class="fas fa-money-bill-wave"></i> Finances</a></li>
                    <li class="nav-item"><a class="nav-link active" href="dash-volunteers.php"><i class="fas fa-users"></i> Volunteers</a></li>
                    <li class="nav-item"><a class="nav-link" href="dash-reports.php"><i class="fas fa-file-alt"></i> Reports</a></li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Admin User
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="dash-login.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- MAIN CONTENT -->
    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-users me-2"></i>Volunteers Management</h1>
            <a href="new-volunteer.php" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add Volunteer
            </a>
        </div>

        <!-- METRIC CARDS -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $total; ?></h3>
                        <p class="card-text">Total Volunteers</p>
                        <i class="fas fa-users fa-2x text-primary"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title"><?= $active; ?></h3>
                        <p class="card-text">Active Volunteers</p>
                        <i class="fas fa-user-check fa-2x text-success"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <h3 class="card-title">--</h3>
                        <p class="card-text">New This Month</p>
                        <i class="fas fa-star fa-2x text-warning"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- VOLUNTEER TABLE -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th></th>
                                <th>Name</th>
                                <th>Contact</th>
                                <th>Skills</th>
                                <th>Projects</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $result->fetch_assoc()): ?>
                                <tr class="<?= (isset($row['status']) && strtolower($row['status']) === 'active') ? 'table-success' : ''; ?>">
                                    <td>
                                        <img src="<?= !empty($row['photo']) ? htmlspecialchars($row['photo']) : 'https://via.placeholder.com/40'; ?>" 
                                            class="volunteer-photo" alt="Volunteer">
                                    </td>
                                    <td>
                                        <?= htmlspecialchars(($row['first_name'] ?? '') . ' ' . ($row['last_name'] ?? '')); ?>
                                        <?php if (isset($row['status']) && strtolower($row['status']) === 'active'): ?>
                                            <i class="fas fa-star text-warning ms-2" title="Active Volunteer"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?= !empty($row['email']) ? htmlspecialchars($row['email']) : 'N/A'; ?><br>
                                        <?= !empty($row['phone']) ? htmlspecialchars($row['phone']) : 'N/A'; ?>
                                    </td>
                                    <td><?= !empty($row['skills']) ? htmlspecialchars($row['skills']) : 'N/A'; ?></td>
                                    <td><?= !empty($row['preferred_projects']) ? htmlspecialchars($row['preferred_projects']) : 'N/A'; ?></td>
                                    <td>
                                        <span class="volunteer-status 
                                            <?= (isset($row['status']) && strtolower($row['status']) === 'active') ? 'status-active' : 'status-inactive'; ?>">
                                            <?= !empty($row['status']) ? htmlspecialchars(ucfirst($row['status'])) : 'Inactive'; ?>
                                        </span>
                                    <td>
                                        <a href="edit-volunteers.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-outline-secondary me-1" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="delete-volunteer.php?id=<?= $row['id']; ?>" 
                                        class="btn btn-sm btn-outline-danger" 
                                        title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this volunteer?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($result->num_rows === 0): ?>
                                <tr>
                                    <td colspan="7" class="text-center">No volunteers found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER -->
    <footer class="bg-light mt-5 py-3">
        <div class="container text-center">
            <p class="mb-0">SK Youth Project Management System &copy; 2023. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
