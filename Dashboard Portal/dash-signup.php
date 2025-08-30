<?php
require_once 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize input
    $full_name = $_POST['full_name'];
    $position = $_POST['official_position'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $verification_code = $_POST['verification_code'] ?? '';

    // Insert into DB
    $sql = "INSERT INTO admin_users (full_name, official_position, email, username, password)
        VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $full_name, $position, $email, $username, $password);


    if ($stmt->execute()) {
    session_start(); // Start the session

    // Get the newly inserted user's ID
    $admin_id = $stmt->insert_id;

    // Store user info in session
    $_SESSION['admin_id'] = $admin_id;
    $_SESSION['admin_username'] = $username;
    $_SESSION['admin_fullname'] = $full_name;

    // Redirect to dashboard
    header("Location: dash-login.php");
    exit();
}

    $stmt->close();
    $conn->close();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Signup - SK Youth PMS</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sk-blue: #058e47;
            --sk-green: #013220;
        }
        body {
            background: url('assets/auth-bg.jpg') no-repeat center center fixed;
            background-color: #7BC17E;
            background-size: cover;
            height: 100vh;
        }
        .auth-card {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(5px);
            background: rgba(255, 255, 255, 0.9);
        }
        .auth-header {
            background: linear-gradient(135deg, var(--sk-green) 0%, var(--sk-blue) 100%);
            color: white;
        }
        .btn-sk {
            background: var(--sk-green);
            transition: all 0.3s;
        }
        .btn-sk:hover {
            transform: translateY(2px);
            box-shadow: 0 5px 15px rgba(1, 50, 32, 0.3);
        }
        .password-strength {
            height: 5px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card auth-card border-0 overflow-hidden">
                    <!-- Header -->
                    <div class="auth-header text-center py-4">
                        <img src="assets/sk-logo-white.png" width="80" alt="SK Logo">
                        <h3 class="mt-3 mb-0">ADMIN SIGNUP REQUEST</h3>
                    </div>

                    <!-- Signup Form -->
                    <div class="card-body p-4">
                        <form id="signupForm" action="dash-signup.php" method="POST">
                            <!-- Personal Info -->
                            <div class="row mb-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Full Name</label>
                                    <input type="text" class="form-control" name="full_name" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="for-label">Official Position</label>
                                    <input type="text" class="form-control" name="official_position" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Barangay Email</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" class="form-control" placeholder="name@barangay.gov.ph" name="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Create Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control" name="username" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Create Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control" id="signupPassword" name="password" required>
                                    <button class="btn btn-light password-toggle" type="button">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="password-strength bg-light rounded">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 0%"></div>
                                </div>
                                <small class="text-muted">Minimum 8 characters with uppercase, number, and symbol</small>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Confirm Password</label>
                                <input type="password" class="form-control" name="confirm_password" required>
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Verification Code</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" placeholder="From Barangay secretary" name="verification_code" optional>
                                    <button class="btn btn-outline-success" type="button">Request Code</button>
                                </div>
                            </div>

                            <button  type="submit" class="btn btn-success d-block mx-auto">
                                <i class="fas fa-user-plus me-2 justify-content-center display-flex"></i> Submit Request
                            </button>

                            <div class="text-center">
                                <p>Already have an account? <a href="dash-login.php">Login here</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle
        document.querySelector('.password-toggle').addEventListener('click', function() {
            const password = document.getElementById('signupPassword');
            const icon = this.querySelector('i');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });

        // Password strength meter (simplified)
        document.getElementById('signupPassword').addEventListener('input', function() {
            const strengthBar = document.querySelector('.progress-bar');
            const strength = Math.min(this.value.length * 10, 100);
            strengthBar.style.width = strength + '%';
            
            if (strength < 40) {
                strengthBar.className = 'progress-bar bg-danger';
            } else if (strength < 70) {
                strengthBar.className = 'progress-bar bg-warning';
            } else {
                strengthBar.className = 'progress-bar bg-success';
            }
        });
    </script>
</body>
</html>