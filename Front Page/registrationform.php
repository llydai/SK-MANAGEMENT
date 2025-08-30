<?php
require 'connection.php';

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $conn->real_escape_string($_POST['firstName']);
    $last_name = $conn->real_escape_string($_POST['lastName']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $address = $conn->real_escape_string($_POST['address']);
    $birthdate = $conn->real_escape_string($_POST['birthdate']);
    $occupation = $conn->real_escape_string($_POST['occupation']);
    $availability = $conn->real_escape_string($_POST['availability']);

    $skills = [];
    foreach (['teaching', 'organizing', 'art', 'sports', 'tech', 'other'] as $skill) {
        if (isset($_POST[$skill])) {
            $skills[] = $skill;
        }
    }
    $skills_str = implode(', ', $skills);

    $projects = isset($_POST['projects']) ? implode(', ', $_POST['projects']) : '';

    $sql = "INSERT INTO volunteers 
        (first_name, last_name, email, phone, address, birthdate, occupation, skills, availability, preferred_projects)
        VALUES ('$first_name', '$last_name', '$email', '$phone', '$address', '$birthdate', '$occupation', '$skills_str', '$availability', '$projects')";

    if ($conn->query($sql) === TRUE) {
        $success = "Registration successful!";
    } else {
        $error = "Error: " . $conn->error;
    }

    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Volunteer Registration | VolunteerHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-image: url('sk.jpg');
        }
        .form-section {
            background-color: #7BC17E;
            border-radius: 10px;
            padding: 2rem;
            color: white;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">VolunteerHub</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="main.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</nav>

<section class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= $success ?></div>
            <?php elseif (!empty($error)): ?>
                <div class="alert alert-danger"><?= $error ?></div>
            <?php endif; ?>

            <div class="form-section">
                <h2 class="text-center mb-4"><i class="fas fa-hands-helping me-2"></i>Volunteer Registration</h2>
                <form method="POST" action="">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">First Name *</label>
                            <input type="text" class="form-control" name="firstName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Last Name *</label>
                            <input type="text" class="form-control" name="lastName" required>
                        </div>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Email *</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Phone *</label>
                            <input type="tel" class="form-control" name="phone" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Address *</label>
                        <textarea class="form-control" name="address" rows="2" required></textarea>
                    </div>

                    <div class="row mb-3">
                        <div class="col-md-6">
                            <label class="form-label">Birthdate *</label>
                            <input type="date" class="form-control" name="birthdate" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Occupation</label>
                            <input type="text" class="form-control" name="occupation">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Skills & Interests *</label>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="teaching"> Teaching/Education</div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="organizing"> Event Organizing</div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="art"> Arts & Crafts</div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="sports"> Sports Coaching</div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="tech"> Technology Support</div>
                        <div class="form-check"><input class="form-check-input" type="checkbox" name="other"> Other</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Availability *</label>
                        <select class="form-select" name="availability" required>
                            <option value="">Select your availability</option>
                            <option value="weekends">Weekends only</option>
                            <option value="weekdays">Weekdays only</option>
                            <option value="both">Both weekends and weekdays</option>
                            <option value="flexible">Flexible schedule</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Preferred Projects</label>
                        <select class="form-select" name="projects[]" multiple>
                            <option value="education">Youth Education Program</option>
                            <option value="cleanup">Community Clean-up</option>
                            <option value="senior">Senior Companion Program</option>
                            <option value="animal">Animal Shelter Support</option>
                            <option value="food">Food Bank Assistance</option>
                            <option value="blood">Blood Donation Drives</option>
                            <option value="sk">SK Events Assistance</option>
                            <option value="techsupport">Tech Support for NGOs/Schools</option>
                        </select>
                        <div class="form-text">Hold Ctrl/Cmd to select multiple options</div>
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" required>
                        <label class="form-check-label">I agree to the terms and conditions *</label>
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-success btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Submit Application
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
</body>
</html>
