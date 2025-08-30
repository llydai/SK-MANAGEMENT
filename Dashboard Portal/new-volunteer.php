<?php
include 'connection.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $first_name = $_POST["first_name"] ?? '';
    $last_name = $_POST["last_name"] ?? '';
    $email = $_POST["email"] ?? '';
    $phone = $_POST["phone"] ?? '';
    $address = $_POST["address"] ?? '';
    $birthdate = $_POST["birthdate"] ?? '';
    $occupation = $_POST["occupation"] ?? '';
    $skills = $_POST["skills"] ?? '';
    $availability = $_POST["availability"] ?? '';
    $preferred_projects = $_POST["preferred_projects"] ?? '';
    $status = $_POST["status"] ?? 'inactive';

    $stmt = $conn->prepare("INSERT INTO volunteers (first_name, last_name, email, phone, address, birthdate, occupation, skills, availability, preferred_projects, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssssssss", $first_name, $last_name, $email, $phone, $address, $birthdate, $occupation, $skills, $availability, $preferred_projects, $status);
    $stmt->execute();

    header("Location: dash-volunteers.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Add New Volunteer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>
<body>
    <div class="container mt-5">
        <h2><i class="fas fa-user-plus me-2"></i>Add New Volunteer</h2>
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>First Name</label>
                    <input type="text" name="first_name" class="form-control" required />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Last Name</label>
                    <input type="text" name="last_name" class="form-control" required />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Address</label>
                    <input type="text" name="address" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Birthdate</label>
                    <input type="date" name="birthdate" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Occupation</label>
                    <input type="text" name="occupation" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Skills</label>
                    <input type="text" name="skills" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Availability</label>
                    <input type="text" name="availability" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Preferred Projects</label>
                    <input type="text" name="preferred_projects" class="form-control" />
                </div>
                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-select">
                        <option value="active">Active</option>
                        <option value="inactive" selected>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-success"><i class="fas fa-save me-2"></i>Save</button>
                <a href="dash-volunteers.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
