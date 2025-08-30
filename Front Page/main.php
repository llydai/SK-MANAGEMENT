<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join as Volunteer - SK Youth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e6f5e6, #c8e6c9);
        }
        .hero-section {
            background: linear-gradient(rgba(46, 125, 50, 0.8), rgba(27, 94, 32, 0.8)), 
                        url('https://images.unsplash.com/photo-1521791136064-7986c2920216?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
        }
        .benefit-card {
            border-left: 4px solid #2e7d32;
            transition: all 0.3s;
            background-color: white;
        }
        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .skill-tag {
            display: inline-block;
            background-color: #e9ecef;
            padding: 5px 10px;
            border-radius: 20px;
            margin: 3px;
            font-size: 0.8rem;
        }
        .card {
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
        }
        .bg-light {
            background-color: #f1f8e9 !important;
        }
        .btn-outline-primary {
            border-color: #2e7d32;
            color: #2e7d32;
        }
        .btn-outline-primary:hover {
            background-color: #2e7d32;
            color: white;
        }
        .btn-primary {
            background-color: #2e7d32;
            border-color: #2e7d32;
        }
        .btn-primary:hover {
            background-color: #1b5e20;
            border-color: #1b5e20;
        }
        .badge.bg-success {
            background-color: #2e7d32 !important;
        }
        .navbar {
            background: linear-gradient(to right, #2e7d32, #43a047) !important;
        }
        footer {
            background: linear-gradient(to right, #1b5e20, #2e7d32) !important;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark text-center">
        <div class="container">
            <a class="navbar-brand text-center">SK Youth Volunteers</a>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="aboutUS.php">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Make a Difference in Your Community</h1>
            <p class="lead mb-5">Join our team of passionate volunteers and help create positive change for the youth in our barangay</p>
                <a class="btn btn-outline-light btn-lg px-4" href="index.php">Register now!</a>
                <a href="#benefits" class="btn btn-outline-light btn-lg px-4">
                    <i class="fas fa-info-circle me-2"></i>Learn More
                </a>
        </div>
    </section>
    <section id="benefits" class="container mb-5">
        <h2 class="text-center mb-4">Why Volunteer With Us?</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 benefit-card">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-users fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title text-center">Community Building</h4>
                        <p class="card-text">Connect with like-minded individuals and build lasting relationships while serving your community.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 benefit-card">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-graduation-cap fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title text-center">Skill Development</h4>
                        <p class="card-text">Gain valuable experience and develop new skills through hands-on projects and training.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 benefit-card">
                    <div class="card-body">
                        <div class="text-center mb-3">
                            <i class="fas fa-award fa-3x text-success"></i>
                        </div>
                        <h4 class="card-title text-center">Recognition</h4>
                        <p class="card-text">Receive certificates and recognition for your contributions to community development.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <h2 class="text-center mb-4">Current Volunteer Opportunities</h2>
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="../images/sk.jpg" 
                                 class="img-fluid rounded-start h-100" 
                                 style="object-fit: cover;" 
                                 alt="Youth Education">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Youth Education Program</h5>
                                <p class="card-text">Help teach basic literacy and numeracy to out-of-school youth every Saturday morning.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">8 volunteers needed</small>
                                    <span class="badge bg-success">Ongoing</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="row g-0">
                        <div class="col-md-4">
                            <img src="../images/clean.jpg" 
                                 class="img-fluid rounded-start h-100" 
                                 style="object-fit: cover;" 
                                 alt="Community Cleanup">
                        </div>
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Community Clean-up</h5>
                                <p class="card-text">Join our monthly clean-up drive to maintain cleanliness in public spaces.</p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <small class="text-muted">20 volunteers needed</small>
                                    <span class="badge bg-success">Ongoing</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center mt-4">
            <a href="volunteer-opportunities.php" class="btn btn-outline-primary">View All Projects</a>
        </div>
    </section>
    
    <!-- Testimonials -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="text-center mb-5">What Our Volunteers Say</h2>
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="../images/carlo.jpg" 
                                 class="rounded-circle mb-3" 
                                 width="100"
                                 alt="Volunteer">
                            <p class="card-text">"Panlimpyo kam, kaghuhubya niyo."</p>
                            <h5 class="card-title">Jhon Carlo Pueblos</h5>
                            <p class="text-muted">Volunteer since 2120</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="../images/lhester.jpg" 
                                 class="rounded-circle mb-3" 
                                 width="100" 
                                 alt="Volunteer">
                            <p class="card-text">"Maattend la kun panhatag na 3k."</p>
                            <h5 class="card-title">Lhester Tomenio</h5>
                            <p class="text-muted">Volunteer since 2095</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body text-center">
                            <img src="../images/mark.jpg" 
                                 class="rounded-circle mb-3" 
                                 width="100"
                                 alt="Volunteer">
                            <p class="card-text">"chill lang tika mga Bay."</p>
                            <h5 class="card-title">Mark Aljhon Osit</h5>
                            <p class="text-muted">Volunteer since 2056</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5>SK Youth Volunteers</h5>
                    <p>Empowering youth through community service and development programs.</p>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="#" class="text-white">Upcoming Events</a></li>
                        <li><a href="#" class="text-white">Success Stories</a></li>
                        <li><a href="#" class="text-white">Contact Us</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Connect With Us</h5>
                    <a href="https://www.facebook.com/Imllyd.lwky" target="_blank" class="text-white me-2"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-white me-2"><i class="fab fa-instagram fa-lg"></i></a>
                    <a href="#" class="text-white"><i class="fab fa-youtube fa-lg"></i></a>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="text-center">
                <p class="mb-0">SK Youth Project Management System &copy; 2025. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Terms Modal -->
    <div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="termsModalLabel">Volunteer Terms and Conditions</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h6>1. Commitment</h6>
                    <p>Volunteers are expected to commit to the agreed schedule and notify coordinators in advance if unable to attend.</p>
                    
                    <h6>2. Conduct</h6>
                    <p>All volunteers must maintain professional conduct and adhere to our code of ethics during activities.</p>
                    
                    <h6>3. Confidentiality</h6>
                    <p>Volunteers may not disclose any confidential information about participants or the organization.</p>
                    
                    <h6>4. Safety</h6>
                    <p>Volunteers must follow all safety guidelines during activities and events.</p>
                    
                    <h6>5. Termination</h6>
                    <p>The organization reserves the right to terminate volunteer participation for violations of these terms.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">I Understand</button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>