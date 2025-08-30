<?php
// CONNECT TO DATABASE
include 'connection.php';

// GET VOLUNTEER ID FROM URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die('Invalid volunteer ID.');
}

// FETCH VOLUNTEER DATA
$stmt = $conn->prepare("SELECT * FROM volunteers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$volunteer = $result->fetch_assoc();

if (!$volunteer) {
    die('Volunteer not found.');
}

// HANDLE UPDATE SUBMISSION
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $first_name = $_POST['first_name'] ?? '';
    $last_name = $_POST['last_name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $skills = $_POST['skills'] ?? '';
    $preferred_projects = $_POST['preferred_projects'] ?? '';
    $status = $_POST['status'] ?? 'inactive';

    $update = $conn->prepare("UPDATE volunteers SET first_name=?, last_name=?, email=?, phone=?, skills=?, preferred_projects=?, status=? WHERE id=?");
    $update->bind_param("sssssssi", $first_name, $last_name, $email, $phone, $skills, $preferred_projects, $status, $id);

    
    if ($update->execute()) {
        header("Location: dash-volunteers.php"); // redirect back
        exit();
    } else {
        echo "Update failed: " . $conn->error;
    }
}
?>

<!-- EDIT FORM -->
<!DOCTYPE html>
<html>
<head>
    <title>Edit Volunteer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body class="container py-4">
    <h2>Edit Volunteer</h2>
    <form method="post">
        <div class="mb-3">
            <label>First Name</label>
            <input name="first_name" class="form-control" value="<?= htmlspecialchars($volunteer['first_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Last Name</label>
            <input name="last_name" class="form-control" value="<?= htmlspecialchars($volunteer['last_name']) ?>" required>
        </div>
        <div class="mb-3">
            <label>Email</label>
            <input name="email" type="email" class="form-control" value="<?= htmlspecialchars($volunteer['email']) ?>">
        </div>
        <div class="mb-3">
            <label>Phone</label>
            <input name="phone" class="form-control" value="<?= htmlspecialchars($volunteer['phone']) ?>">
        </div>
        <div class="mb-3">
            <label>Skills</label>
            <input name="skills" class="form-control" value="<?= htmlspecialchars($volunteer['skills']) ?>">
        </div>
        <div class="mb-3">
            <label>Projects</label>
        <input name="preferred_projects" class="form-control" value="<?= htmlspecialchars($volunteer['preferred_projects'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-select">
                <option value="active" <?= $volunteer['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                <option value="inactive" <?= $volunteer['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Update Volunteer</button>
        <a href="dash-volunteers.php" class="btn btn-secondary">Cancel</a>
    </form>
</body>
</html>
