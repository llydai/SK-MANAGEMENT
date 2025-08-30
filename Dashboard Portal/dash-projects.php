<?php
require 'connection.php';

// Handle delete request
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        header("Location: dash-projects.php?message=deleted");
    } else {
        header("Location: dash-projects.php?message=delete_failed");
    }
    exit();
}

// Handle update request
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_project'])) {
    $id = intval($_POST['project_id']);
    $name = $_POST['project_name'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    $volunteers_needed = $_POST['volunteers_needed'];

    $stmt = $conn->prepare("UPDATE projects SET name=?, start_date=?, end_date=?, status=?, description=?, volunteers_needed=? WHERE id=?");
    $stmt->bind_param("ssssssi", $name, $start, $end, $status, $description, $volunteers_needed, $id);

    if ($stmt->execute()) {
        header("Location: dash-projects.php?message=updated");
    } else {
        header("Location: dash-projects.php?message=update_failed");
    }
    exit();
}

// Fetch all projects
$sql = "SELECT * FROM projects ORDER BY start_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Projects Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    <style>
        .project-status-badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-planning { background-color: #d1ecf1; color: #0c5460; }
        .status-ongoing { background-color: #fff3cd; color: #856404; }
        .status-completed { background-color: #d4edda; color: #155724; }
        .status-cancelled { background-color: #f8d7da; color: #721c24; }
        .edit-form { display: none; }
        .editing .view-mode { display: none; }
        .editing .edit-form { display: block; }
        .action-column {
            width: 250px;
            min-width: 250px;
        }
        .project-name-cell {
            min-width: 250px;
        }
        .view-modal-img {
            max-height: 200px;
            width: auto;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-success">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">SK Youth PMS</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="dash-projects.php"><i class="fas fa-project-diagram"></i> Projects</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dash-finances.html"><i class="fas fa-money-bill-wave"></i> Finances</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dash-volunteers.php"><i class="fas fa-users"></i> Volunteers</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="dash-reports.html"><i class="fas fa-file-alt"></i> Reports</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"><i class="fas fa-user-circle"></i> Admin</a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1><i class="fas fa-project-diagram me-2"></i>Projects Management</h1>
        <a href="new-project.php" class="btn btn-primary"><i class="fas fa-plus me-2"></i>New Project</a>
    </div>

    <?php if (isset($_GET['message'])): ?>
        <?php
            $msg = $_GET['message'];
            $alertType = in_array($msg, ['success', 'deleted', 'updated']) ? 'success' : 'danger';
            $alertText = match($msg) {
                'success' => 'Project added successfully!',
                'deleted' => 'Project deleted successfully!',
                'updated' => 'Project updated successfully!',
                'delete_failed' => 'Failed to delete project.',
                'update_failed' => 'Failed to update project.',
                'invalid_id' => 'Invalid project ID.',
                default => 'An unknown error occurred.'
            };
        ?>
        <div class="alert alert-<?= $alertType ?>">
            <?= $alertText ?>
        </div>
    <?php endif; ?>

    <!-- View Project Modal -->
    <div class="modal fade" id="viewProjectModal" tabindex="-1" aria-labelledby="viewProjectModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="viewProjectModalLabel">Project Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="projectDetailsContent">
                    <!-- Content will be loaded via JavaScript -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th class="project-name-cell">Project Name</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            <th class="action-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($result && $result->num_rows > 0): ?>
                            <?php while($row = $result->fetch_assoc()): ?>
                                <tr id="project-<?= $row['id'] ?>" class="project-row">
                                    <!-- View Mode -->
                                    <td class="view-mode project-name-cell">
                                        <strong><?= htmlspecialchars($row['name']) ?></strong>
                                        <?php if (!empty($row['description'])): ?>
                                        <p class="text-muted small mb-0"><?= htmlspecialchars(substr($row['description'], 0, 50)) ?>...</p>
                                        <?php endif; ?>
                                    </td>
                                    <td class="view-mode"><?= htmlspecialchars($row['start_date']) ?></td>
                                    <td class="view-mode"><?= htmlspecialchars($row['end_date']) ?></td>
                                    <td class="view-mode">
                                        <?php
                                        $status = strtolower($row['status']);
                                        $class = match($status) {
                                            'planning' => 'status-planning',
                                            'ongoing' => 'status-ongoing',
                                            'completed' => 'status-completed',
                                            'cancelled' => 'status-cancelled',
                                            default => ''
                                        };
                                        ?>
                                        <span class="project-status-badge <?= $class ?>"><?= htmlspecialchars($row['status']) ?></span>
                                    </td>
                                    <td class="view-mode action-column">
                                        <div class="d-flex gap-2">
                                            <button onclick="viewProject(<?= $row['id'] ?>)" class="btn btn-sm btn-outline-primary flex-grow-1">
                                                <i class="fas fa-eye"></i> View
                                            </button>
                                            <button onclick="enableEdit(<?= $row['id'] ?>)" class="btn btn-sm btn-outline-secondary flex-grow-1">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button onclick="confirmDelete(<?= $row['id'] ?>)" class="btn btn-sm btn-outline-danger flex-grow-1">
                                                <i class="fas fa-trash-alt"></i> Delete
                                            </button>
                                        </div>
                                    </td>

                                    <!-- Edit Mode -->
                                    <td colspan="5" class="edit-form">
                                        <form method="POST" action="dash-projects.php" class="row g-3 align-items-center">
                                            <input type="hidden" name="update_project" value="1">
                                            <input type="hidden" name="project_id" value="<?= $row['id'] ?>">
                                            
                                            <div class="col-md-3">
                                                <label class="form-label">Project Name</label>
                                                <input type="text" name="project_name" class="form-control form-control-sm" value="<?= htmlspecialchars($row['name']) ?>" required>
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label class="form-label">Start Date</label>
                                                <input type="date" name="start_date" class="form-control form-control-sm" value="<?= htmlspecialchars($row['start_date']) ?>" required>
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label class="form-label">End Date</label>
                                                <input type="date" name="end_date" class="form-control form-control-sm" value="<?= htmlspecialchars($row['end_date']) ?>" required>
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-select form-select-sm" required>
                                                    <option value="Planning" <?= $row['status'] == 'Planning' ? 'selected' : '' ?>>Planning</option>
                                                    <option value="Ongoing" <?= $row['status'] == 'Ongoing' ? 'selected' : '' ?>>Ongoing</option>
                                                    <option value="Completed" <?= $row['status'] == 'Completed' ? 'selected' : '' ?>>Completed</option>
                                                    <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                </select>
                                            </div>
                                            
                                            <div class="col-md-3">
                                                <label class="form-label">Description</label>
                                                <textarea name="description" class="form-control form-control-sm" rows="1"><?= htmlspecialchars($row['description']) ?></textarea>
                                            </div>
                                            
                                            <div class="col-md-2">
                                                <label class="form-label">Volunteers Needed</label>
                                                <input type="text" name="volunteers_needed" class="form-control form-control-sm" value="<?= htmlspecialchars($row['volunteers_needed']) ?>">
                                            </div>
                                            
                                            <div class="col-md-12">
                                                <div class="d-flex gap-2">
                                                    <button type="submit" class="btn btn-sm btn-success">Update</button>
                                                    <button type="button" class="btn btn-sm btn-secondary" onclick="cancelEdit(<?= $row['id'] ?>)">Cancel</button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr><td colspan="5" class="text-center">No projects found.</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function enableEdit(projectId) {
        const row = document.getElementById(`project-${projectId}`);
        row.classList.add('editing');
    }
    
    function cancelEdit(projectId) {
        const row = document.getElementById(`project-${projectId}`);
        row.classList.remove('editing');
    }
    
    function confirmDelete(projectId) {
        if (confirm('Are you sure you want to delete this project?')) {
            window.location.href = `dash-projects.php?delete=${projectId}`;
        }
    }
    
    function viewProject(projectId) {
        // Fetch project details via AJAX
        fetch(`get-project-details.php?id=${projectId}`)
            .then(response => response.text())
            .then(data => {
                document.getElementById('projectDetailsContent').innerHTML = data;
                const viewModal = new bootstrap.Modal(document.getElementById('viewProjectModal'));
                viewModal.show();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Failed to load project details');
            });
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn->close(); ?>