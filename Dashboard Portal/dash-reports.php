<?php
require 'connection.php';

// Handle report deletion
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $sql = "DELETE FROM reports WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: dash-reports.php?message=deleted");
    } else {
        header("Location: dash-reports.php?message=delete_error");
    }
    exit();
}

// Handle report generation form
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['generate_report'])) {
    $report_type = $_POST['report_type'];
    $period = $_POST['report_period'];
    $format = $_POST['report_format'];
    $user_id = 1; // This should be the logged-in user's ID
    
    // Determine dates based on period selection
    $start_date = date('Y-m-01'); // Default to current month start
    $end_date = date('Y-m-t'); // Default to current month end
    
    if ($period == 'last_month') {
        $start_date = date('Y-m-01', strtotime('-1 month'));
        $end_date = date('Y-m-t', strtotime('-1 month'));
    } elseif ($period == 'custom' && !empty($_POST['start_date']) && !empty($_POST['end_date'])) {
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];
    }
    
    // Generate a unique filename
    $filename = 'report_' . $report_type . '_' . date('YmdHis') . '.' . $format;
    $filepath = 'reports/' . $filename;
    
    // In a real application, you would generate the actual report file here
    // For this example, we'll just simulate it
    
    // Insert into database
    $sql = "INSERT INTO reports (name, report_type_id, generated_by, period_start, period_end, file_path, file_format) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    
    $report_name = ucfirst($report_type) . " Report " . date('M Y');
    $stmt->bind_param("siissss", $report_name, $report_type, $user_id, $start_date, $end_date, $filepath, $format);
    
    if ($stmt->execute()) {
        header("Location: dash-reports.php?message=generated");
    } else {
        header("Location: dash-reports.php?message=generate_error");
    }
    exit();
}

// Fetch report types for cards
$report_types = $conn->query("SELECT * FROM report_types");

// Fetch recent reports for table
$recent_reports = $conn->query("SELECT r.*, rt.name AS type_name, u.full_name 
                               FROM reports r
                               JOIN report_types rt ON r.report_type_id = rt.id
                               JOIN users u ON r.generated_by = u.id
                               ORDER BY r.generated_at DESC LIMIT 10");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SK Youth Project Management System - Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .report-card {
            transition: transform 0.2s;
            height: 100%;
        }
        .report-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .report-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
            color: #0d6efd;
        }
        .badge-report {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
        }
        .badge-monthly { background-color: #d1e7dd; color: #0a3622; }
        .badge-project { background-color: #cfe2ff; color: #084298; }
        .badge-financial { background-color: #fff3cd; color: #664d03; }
        .badge-annual { background-color: #f8d7da; color: #842029; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand" href="dashboard.html">SK Youth PMS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-projects.php"><i class="fas fa-project-diagram"></i> Projects</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-finances.html"><i class="fas fa-money-bill-wave"></i> Finances</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="dash-volunteers.php"><i class="fas fa-users"></i> Volunteers</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="dash-reports.html"><i class="fas fa-file-alt"></i> Reports</a>
                    </li>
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
                            <li><a class="dropdown-item" href="login.html"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div class="container mt-4">
        <!-- Message display -->
        <?php if (isset($_GET['message'])): ?>
            <?php
                $messages = [
                    'deleted' => ['type' => 'success', 'text' => 'Report deleted successfully'],
                    'delete_error' => ['type' => 'danger', 'text' => 'Failed to delete report'],
                    'generated' => ['type' => 'success', 'text' => 'Report generated successfully'],
                    'generate_error' => ['type' => 'danger', 'text' => 'Failed to generate report']
                ];
                $msg = $_GET['message'];
                if (array_key_exists($msg, $messages)) {
                    echo '<div class="alert alert-'.$messages[$msg]['type'].'">'.$messages[$msg]['text'].'</div>';
                }
            ?>
        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1><i class="fas fa-file-alt me-2"></i>Report Management</h1>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#generateReportModal">
                <i class="fas fa-plus me-2"></i>Generate Report
            </button>
        </div>

        <!-- Report Type Cards -->
        <div class="row mb-4">
            <?php while($type = $report_types->fetch_assoc()): ?>
            <div class="col-md-3 mb-4">
                <div class="card report-card">
                    <div class="card-body text-center">
                        <i class="fas <?= 
                            $type['name'] == 'Monthly' ? 'fa-calendar-alt' : 
                            ($type['name'] == 'Project' ? 'fa-project-diagram' : 
                            ($type['name'] == 'Financial' ? 'fa-money-bill-wave' : 'fa-chart-bar'))
                        ?> report-icon"></i>
                        <h5 class="card-title"><?= htmlspecialchars($type['name']) ?> Report</h5>
                        <span class="badge-report badge-<?= strtolower($type['name']) ?> mb-2"><?= htmlspecialchars($type['name']) ?></span>
                        <p class="card-text"><?= htmlspecialchars($type['description']) ?></p>
                        <a href="#" class="btn btn-outline-primary btn-sm">View Sample</a>
                        <a href="#" class="btn btn-primary btn-sm ms-2" 
                           data-bs-toggle="modal" data-bs-target="#generateReportModal"
                           onclick="setReportType(<?= $type['id'] ?>)">Generate</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>

        <!-- Recent Reports Table -->
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-4"><i class="fas fa-history me-2"></i>Recently Generated Reports</h5>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Report Name</th>
                                <th>Type</th>
                                <th>Generated On</th>
                                <th>Period</th>
                                <th>Generated By</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($recent_reports && $recent_reports->num_rows > 0): ?>
                                <?php while($report = $recent_reports->fetch_assoc()): ?>
                                <tr>
                                    <td><?= htmlspecialchars($report['name']) ?></td>
                                    <td><span class="badge-report badge-<?= strtolower($report['type_name']) ?>"><?= htmlspecialchars($report['type_name']) ?></span></td>
                                    <td><?= date('Y-m-d', strtotime($report['generated_at'])) ?></td>
                                    <td>
                                        <?= date('M j, Y', strtotime($report['period_start'])) ?> - 
                                        <?= date('M j, Y', strtotime($report['period_end'])) ?>
                                    </td>
                                    <td><?= htmlspecialchars($report['full_name']) ?></td>
                                    <td>
                                        <a href="<?= htmlspecialchars($report['file_path']) ?>" class="btn btn-sm btn-outline-primary me-1" download>
                                            <i class="fas fa-download"></i>
                                        </a>
                                        <a href="#" class="btn btn-sm btn-outline-secondary me-1" onclick="window.print()">
                                            <i class="fas fa-print"></i>
                                        </a>
                                        <a href="dash-reports.php?delete=<?= $report['id'] ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure you want to delete this report?');">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center">No reports found</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Generate Report Modal -->
    <div class="modal fade" id="generateReportModal" tabindex="-1" aria-labelledby="generateReportModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST" action="dash-reports.php">
                    <input type="hidden" name="generate_report" value="1">
                    <div class="modal-header">
                        <h5 class="modal-title" id="generateReportModalLabel">Generate New Report</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="reportType" class="form-label">Report Type</label>
                            <select class="form-select" id="reportType" name="report_type" required>
                                <option value="">Select report type</option>
                                <?php 
                                $types = $conn->query("SELECT * FROM report_types");
                                while($type = $types->fetch_assoc()): ?>
                                <option value="<?= $type['id'] ?>"><?= htmlspecialchars($type['name']) ?> Report</option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="reportPeriod" class="form-label">Period</label>
                            <select class="form-select" id="reportPeriod" name="report_period" required>
                                <option value="">Select period</option>
                                <option value="current_month">Current Month</option>
                                <option value="last_month">Last Month</option>
                                <option value="current_quarter">Current Quarter</option>
                                <option value="last_quarter">Last Quarter</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>
                        <div class="mb-3" id="customDateRange" style="display: none;">
                            <div class="row">
                                <div class="col-md-6">
                                    <label for="startDate" class="form-label">Start Date</label>
                                    <input type="date" class="form-control" id="startDate" name="start_date">
                                </div>
                                <div class="col-md-6">
                                    <label for="endDate" class="form-label">End Date</label>
                                    <input type="date" class="form-control" id="endDate" name="end_date">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="reportFormat" class="form-label">Format</label>
                            <select class="form-select" id="reportFormat" name="report_format" required>
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel</option>
                                <option value="word">Word</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Generate Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-light mt-5 py-3">
        <div class="container text-center">
            <p class="mb-0">SK Youth Project Management System &copy; 2023. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Show/hide custom date range
        document.getElementById('reportPeriod').addEventListener('change', function() {
            document.getElementById('customDateRange').style.display = 
                this.value === 'custom' ? 'block' : 'none';
        });

        // Set report type when clicking generate from card
        function setReportType(typeId) {
            document.getElementById('reportType').value = typeId;
        }
    </script>
</body>
</html>