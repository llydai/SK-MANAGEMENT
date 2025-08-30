<?php
require_once 'connection.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $sql = "SELECT * FROM admin_users WHERE username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            header("Location: dashboard.php");
            exit();
        } else {
            echo "<script>alert('Invalid password.');</script>";
        }
    } else {
        echo "<script>alert('User not found.');</script>";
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
    <title>Admin Login - SK Youth PMS</title>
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
            background: linear-gradient(135deg, var(--sk-blue) 0%, var(--sk-green) 100%);
            color: white;
        }
        .btn-sk {
            background: var(--sk-blue);
            transition: all 0.3s;
        }
        .btn-sk:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 82, 212, 0.3);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-5">
                <div class="card auth-card border-0 overflow-hidden">
                    <!-- Header -->
                    <div class="auth-header text-center py-4">
                        <img src="assets/sk-logo-white.png" width="80" alt="SK Logo">
                        <h3 class="mt-3 mb-0">ADMIN LOGIN</h3>
                    </div>

                    <!-- Login Form -->
                    <div class="card-body p-4">
                        <form id="loginForm" method="POST" action="dash-login.php">
                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light">
                                        <i class="fas fa-user text-muted"></i>
                                    </span>
                                    <input type="text" class="form-control" name='username' required>
                                </div>
                            </div>

                            <!-- Password -->
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-white">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" class="form-control" name="password" id="loginPassword" required>
                                            <button class="btn btn-light password-toggle" type="button">
                                                <i class="fas fa-eye"></i>
                                            </button>                         
                               </div>
                            </div>

                            <!-- Remember & Forgot -->
                            <div class="d-flex justify-content-between mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox">
                                    <label class="form-check-label">Remember me</label>
                                </div>
                                <a href="#forgotPassword" data-bs-toggle="modal">Forgot password?</a>
                            </div>

                            <!-- Submit -->
                            <!-- HTML -->
                              <div class="d-grid mx-auto" style="max-width: 200px;">
                                <button type="submit" class="btn btn-success">
                                  <i class="fas fa-sign-in-alt me-2"></i>Login
                                </button>
                              </div>
                            <!-- Signup Link -->
                            <div class="text-center mt-4">
                                <p>New admin? <a href="dash-signup.php">Request access</a></p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Password toggle
        document.querySelector('.password-toggle').addEventListener('click', function() {
            const password = document.getElementById('loginPassword');
            const icon = this.querySelector('i');
            if (password.type === 'password') {
                password.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                password.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    </script>
</body>
</html>