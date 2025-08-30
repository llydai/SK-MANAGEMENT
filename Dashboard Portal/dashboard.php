<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: dash-login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Youth Project Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2e7d32;
            --secondary-color: #43a047;
            --accent-color: #8bc34a;
            --light-bg: #f5f7fa;
            --dark-text: #263238;
        }
        
        body {
            background-color: var(--light-bg);
            color: var(--dark-text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .navbar {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        
        .nav-link {
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 4px;
            margin: 0 2px;
            transition: all 0.3s ease;
        }
        
        .nav-link:hover {
            background-color: rgba(255,255,255,0.15);
        }
        
        .nav-link i {
            margin-right: 8px;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .dropdown-item {
            padding: 0.5rem 1.5rem;
        }
        
        .welcome-section {
            background: linear-gradient(135deg, rgba(46, 125, 50, 0.1), rgba(67, 160, 71, 0.1));
            border-radius: 20px;
            padding: 3rem;
            margin: 2rem auto;
            max-width: 800px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(46, 125, 50, 0.2);
        }
        
        .welcome-title {
            font-size: 3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        
        .welcome-subtitle {
            font-size: 1.2rem;
            color: #546e7a;
            margin-bottom: 2rem;
        }
        
        .quick-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-top: 3rem;
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            width: 200px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: transform 0.3s ease;
            border-left: 4px solid var(--accent-color);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-value {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 10px 0;
        }
        
        .stat-label {
            color: #78909c;
            font-size: 0.9rem;
        }
        
        footer {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1.5rem 0;
            margin-top: 3rem;
        }
        
        .alert-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 350px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand">SK Youth Dashboard</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-projects.php"><i class="fas fa-project-diagram"></i> Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-finances.php"><i class="fas fa-money-bill-wave"></i> Finances</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-volunteers.php"><i class="fas fa-users"></i> Volunteers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-reports.php"><i class="fas fa-file-alt"></i> Reports</a>
                    </li>
                </ul>
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> <?php echo $_SESSION['admin_username']; ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="fas fa-user"></i> Profile</a></li>
                            <li><a class="dropdown-item" href="#"><i class="fas fa-cog"></i> Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
    <!-- Welcome Section -->
    <div class="welcome-section text-center">
        <h1 class="welcome-title">Welcome, <?php echo $_SESSION['admin_username']; ?>!</h1>
        <p class="welcome-subtitle">Manage your SK Youth programs and activities efficiently</p>
        
        <div class="quick-stats">
            <div class="stat-card">
                <i class="fas fa-project-diagram fa-2x" style="color: var(--accent-color);"></i>
                <div class="stat-value">12</div>
                <div class="stat-label">Active Projects</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users fa-2x" style="color: var(--accent-color);"></i>
                <div class="stat-value">156</div>
                <div class="stat-label">Volunteers</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-money-bill-wave fa-2x" style="color: var(--accent-color);"></i>
                <div class="stat-value">₱85K</div>
                <div class="stat-label">Budget</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-check fa-2x" style="color: var(--accent-color);"></i>
                <div class="stat-value">3</div>
                <div class="stat-label">Upcoming Events</div>
            </div>
        </div>
    </div>

    <!-- Main Dashboard Content -->
    <div class="row mt-4">
        <!-- Recent Activities Column -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="fas fa-bell me-2 text-primary"></i>Recent Activities</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-user-plus text-primary"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">5 new volunteers joined</h6>
                                    <small class="text-muted">2 hours ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-check-circle text-success"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Project "Clean-Up Drive" completed</h6>
                                    <small class="text-muted">Yesterday</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-money-bill-wave text-info"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">New budget allocation approved</h6>
                                    <small class="text-muted">2 days ago</small>
                                </div>
                            </div>
                        </div>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                    <i class="fas fa-exclamation-triangle text-warning"></i>
                                </div>
                                <div>
                                    <h6 class="mb-1">Upcoming event needs volunteers</h6>
                                    <small class="text-muted">3 days ago</small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 text-end">
                        <a href="#" class="btn btn-sm btn-outline-primary">View All Activities</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upcoming Events Column -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="fas fa-calendar-alt me-2 text-danger"></i>Upcoming Events</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Youth Leadership Training</h6>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i>May 28, 2023 | 9:00 AM</small>
                                    <div class="mt-2">
                                        <span class="badge bg-primary me-1">Training</span>
                                        <span class="badge bg-success">25 Volunteers</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary">Details</button>
                            </div>
                        </div>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Community Sports Festival</h6>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i>June 5, 2023 | 8:00 AM</small>
                                    <div class="mt-2">
                                        <span class="badge bg-info me-1">Sports</span>
                                        <span class="badge bg-warning text-dark">Need Volunteers</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary">Details</button>
                            </div>
                        </div>
                        <div class="list-group-item border-0 py-3">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1">Monthly SK Meeting</h6>
                                    <small class="text-muted"><i class="far fa-clock me-1"></i>June 10, 2023 | 2:00 PM</small>
                                    <div class="mt-2">
                                        <span class="badge bg-secondary me-1">Meeting</span>
                                        <span class="badge bg-success">All Members</span>
                                    </div>
                                </div>
                                <button class="btn btn-sm btn-outline-secondary">Details</button>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 text-end">
                        <a href="dash-projects.php" class="btn btn-sm btn-outline-primary">View All Events</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Progress Section -->
   <div class="card shadow-sm border-0 mb-4">
    <div class="card-header bg-white border-0">
        <h5 class="mb-0"><i class="fas fa-tasks me-2 text-success"></i>Project Progress</h5>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Project Name</th>
                        <th>Start Date</th>
                        <th>Deadline</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    require 'connection.php';
                    
                    // Fetch projects without progress column
                    $sql = "SELECT id, name, start_date, end_date, status FROM projects ORDER BY start_date DESC LIMIT 5";
                    $result = $conn->query($sql);
                    
                    if ($result && $result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            // Calculate progress based on timeline
                            $startDate = new DateTime($row['start_date']);
                            $endDate = new DateTime($row['end_date']);
                            $today = new DateTime();
                            
                            $totalDays = $startDate->diff($endDate)->days;
                            $daysPassed = $startDate->diff($today)->days;
                            
                            // Ensure we don't divide by zero
                            $totalDays = $totalDays > 0 ? $totalDays : 1;
                            
                            // Calculate percentage (capped at 100)
                            $progress = min(100, ($daysPassed / $totalDays) * 100);
                            
                            // Adjust progress based on status
                            $status = strtolower($row['status']);
                            if ($status == 'completed') {
                                $progress = 100;
                            } elseif ($status == 'cancelled') {
                                $progress = 0;
                            }
                            
                            // Determine progress bar color
                            $progressClass = 'bg-primary'; // default
                            if ($status == 'completed') {
                                $progressClass = 'bg-success';
                            } elseif ($status == 'cancelled') {
                                $progressClass = 'bg-secondary';
                            } elseif ($progress < 30) {
                                $progressClass = 'bg-danger';
                            } elseif ($progress < 70) {
                                $progressClass = 'bg-warning';
                            } elseif ($progress < 100) {
                                $progressClass = 'bg-info';
                            }
                            
                            // Format dates
                            $formattedStart = date('M j, Y', strtotime($row['start_date']));
                            $formattedEnd = date('M j, Y', strtotime($row['end_date']));
                            
                            // Status badge
                            $statusClass = match($status) {
                                'planning' => 'bg-primary',
                                'ongoing' => 'bg-info',
                                'completed' => 'bg-success',
                                'cancelled' => 'bg-secondary',
                                default => 'bg-warning'
                            };
                            
                            echo '<tr>
                                <td>'.htmlspecialchars($row['name']).'</td>
                                <td>'.$formattedStart.'</td>
                                <td>'.$formattedEnd.'</td>
                                <td>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar '.$progressClass.'" role="progressbar" style="width: '.$progress.'%;" 
                                            aria-valuenow="'.$progress.'" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                    <small class="text-muted">'.round($progress).'% complete</small>
                                </td>
                                <td><span class="badge '.$statusClass.'">'.htmlspecialchars($row['status']).'</span></td>
                                <td>
                                    <a href="dash-projects.php?view='.$row['id'].'" class="btn btn-sm btn-outline-primary">View</a>
                                    <a href="dash-projects.php?edit='.$row['id'].'" class="btn btn-sm btn-outline-secondary">Edit</a>
                                </td>
                            </tr>';
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center">No projects found</td></tr>';
                    }
                    
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
        <div class="text-end mt-3">
            <a href="dash-projects.php" class="btn btn-sm btn-primary">View All Projects</a>
        </div>
    </div>
</div>
    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2 text-warning"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-3">
                        <a href="dash-projects.php?action=new" class="btn btn-primary d-flex align-items-center">
                            <i class="fas fa-plus-circle me-2"></i> New Project
                        </a>
                        <a href="dash-volunteers.php?action=add" class="btn btn-success d-flex align-items-center">
                            <i class="fas fa-user-plus me-2"></i> Add Volunteer
                        </a>
                        <a href="dash-finances.php?action=record" class="btn btn-info d-flex align-items-center">
                            <i class="fas fa-receipt me-2"></i> Record Expense
                        </a>
                        <a href="dash-reports.php" class="btn btn-secondary d-flex align-items-center">
                            <i class="fas fa-file-export me-2"></i> Generate Report
                        </a>
                        <a href="#" class="btn btn-warning d-flex align-items-center">
                            <i class="fas fa-bullhorn me-2"></i> Send Announcement
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer>
    <div class="container text-center">
        <p class="mb-0">SK Youth Project Management System &copy; <?php echo date('Y'); ?>. All rights reserved.</p>
    </div>
</footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sample notification system
        function showNotification(message, type = 'success') {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type} alert-notification alert-dismissible fade show`;
            alert.role = 'alert';
            alert.innerHTML = `
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            `;
            document.body.appendChild(alert);
            
            setTimeout(() => {
                alert.remove();
            }, 5000);
        }
        
        // Example usage:
        // showNotification('Login successful!', 'success');
    </script>
</body>
</html>