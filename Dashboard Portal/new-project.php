<?php
require 'connection.php'; // make sure this contains: $conn = new mysqli(...)

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['project_name'];
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    $status = $_POST['status'];
    $description = $_POST['description'];
    $volunteers_needed = $_POST['volunteers_needed'];

    $imageFileName = null;

    if (isset($_FILES['project_image']) && $_FILES['project_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['project_image']['tmp_name'];
        $fileName = $_FILES['project_image']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        $allowedfileExtensions = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileExtension, $allowedfileExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = './uploads/';
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            $dest_path = $uploadFileDir . $newFileName;

            if (move_uploaded_file($fileTmpPath, $dest_path)) {
                $imageFileName = $newFileName;
            } else {
                header("Location: dash-projects.php?message=upload_error");
                exit();
            }
        } else {
            header("Location: dash-projects.php?message=invalid_file");
            exit();
        }
    }

    $stmt = $conn->prepare("INSERT INTO projects (name, start_date, end_date, status, image, description, volunteers_needed) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssss", $name, $start, $end, $status, $imageFileName, $description, $volunteers_needed);

    if ($stmt->execute()) {
        header("Location: dash-projects.php?message=success");
        exit();
    } else {
        header("Location: dash-projects.php?message=error");
        exit();
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add New Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Add New Project</h2>
    <form action="new-project.php" method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="project_name" class="form-label">Project Name</label>
            <input type="text" name="project_name" id="project_name" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Project Description</label>
            <textarea name="description" id="description" class="form-control" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="volunteers_needed" class="form-label">Volunteers Needed</label>
            <input type="text" name="volunteers_needed" id="volunteers_needed" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="start_date" class="form-label">Start Date</label>
            <input type="date" name="start_date" id="start_date" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="end_date" class="form-label">End Date</label>
            <input type="date" name="end_date" id="end_date" class="form-control" required />
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" id="status" class="form-select" required>
                <option value="Planning">Planning</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
                <option value="Cancelled">Cancelled</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="project_image" class="form-label">Project Image</label>
            <input type="file" name="project_image" id="project_image" class="form-control" accept="image/*" />
        </div>

        <button type="submit" class="btn btn-success">Add Project</button>
    </form>
</div>
</body>
</html>
