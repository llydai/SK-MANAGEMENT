<?php
require 'connection.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM projects WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($project = $result->fetch_assoc()):
        $statusClass = match(strtolower($project['status'])) {
            'planning' => 'status-planning',
            'ongoing' => 'status-ongoing',
            'completed' => 'status-completed',
            'cancelled' => 'status-cancelled',
            default => ''
        };
?>
        <div class="row">
            <?php if ($project['image']): ?>
            <div class="col-md-4 mb-3">
                <img src="uploads/<?= htmlspecialchars($project['image']) ?>" class="img-fluid view-modal-img rounded" alt="Project Image">
            </div>
            <?php endif; ?>
            <div class="<?= $project['image'] ? 'col-md-8' : 'col-md-12' ?>">
                <h4><?= htmlspecialchars($project['name']) ?></h4>
                <p><span class="project-status-badge <?= $statusClass ?>"><?= htmlspecialchars($project['status']) ?></span></p>
                
                <div class="mb-3">
                    <h5>Description</h5>
                    <p><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Start Date:</strong> <?= htmlspecialchars($project['start_date']) ?></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>End Date:</strong> <?= htmlspecialchars($project['end_date']) ?></p>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Volunteers Needed:</strong> <?= htmlspecialchars($project['volunteers_needed']) ?></p>
                    </div>
                </div>
            </div>
        </div>
<?php
    else:
        echo '<div class="alert alert-danger">Project not found</div>';
    endif;
} else {
    echo '<div class="alert alert-danger">Invalid request</div>';
}
?>