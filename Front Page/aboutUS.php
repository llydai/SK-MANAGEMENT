<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - SK Youth</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #e6f5e6, #c8e6c9);
        }
        .hero-about {
            background: linear-gradient(rgba(46, 125, 50, 0.8), rgba(27, 94, 32, 0.8)), 
                        url('https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 5rem 0;
            margin-bottom: 3rem;
        }
        .mission-card {
            border-left: 4px solid #2e7d32;
            transition: all 0.3s;
            background-color: white;
        }
        .mission-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .timeline {
            position: relative;
            padding-left: 50px;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #2e7d32;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 30px;
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -38px;
            top: 5px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #2e7d32;
            border: 3px solid white;
        }
        .team-card img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border: 3px solid #2e7d32;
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
                        <a class="nav-link" href="main.php">Home</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-about text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">About SK Youth Volunteers</h1>
            <p class="lead mb-5">Empowering youth to create positive change in our community since 2010</p>
        </div>
    </section>

    <section class="container mb-5">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h2 class="mb-4">Our Story</h2>
                <p class="lead">The SK Youth Volunteers began as a small group of passionate young individuals who wanted to make a difference in our barangay.</p>
                <p>What started as a simple clean-up drive in 2010 has grown into a full-fledged youth organization with over 200 active volunteers working on various community projects throughout the year.</p>
                <p>Our organization was officially recognized by the Sangguniang Kabataan in 2012 and has since partnered with local government units, schools, and other NGOs to expand our impact.</p>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&auto=format&fit=crop&w=1350&q=80" 
                     class="img-fluid rounded shadow-lg" 
                     alt="Our Team">
            </div>
        </div>
    </section>

    <section class="bg-light py-5 mb-5">
        <div class="container">
            <h2 class="text-center mb-5">Our Mission & Vision</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 mission-card">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-bullseye fa-3x text-success"></i>
                            </div>
                            <h3 class="card-title text-center">Mission</h3>
                            <p class="card-text">To empower the youth of our community through volunteerism, skills development, and leadership opportunities that create lasting positive change.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 mission-card">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <i class="fas fa-eye fa-3x text-success"></i>
                            </div>
                            <h3 class="card-title text-center">Vision</h3>
                            <p class="card-text">A community where every young person has the opportunity, skills, and support to reach their full potential and contribute to sustainable development.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <h2 class="text-center mb-5">Our Journey</h2>
        <div class="timeline">
            <div class="timeline-item">
                <h4>2010 - Humble Beginnings</h4>
                <p>Founded by 15 high school students with our first community clean-up project</p>
            </div>
            <div class="timeline-item">
                <h4>2012 - Official Recognition</h4>
                <p>Recognized as an official SK youth organization with 50 registered volunteers</p>
            </div>
            <div class="timeline-item">
                <h4>2015 - First Major Project</h4>
                <p>Launched our Youth Education Program serving 100 out-of-school youth</p>
            </div>
            <div class="timeline-item">
                <h4>2018 - Expansion</h4>
                <p>Expanded to neighboring barangays with environmental and health initiatives</p>
            </div>
            <div class="timeline-item">
                <h4>2023 - Current</h4>
                <p>200+ active volunteers running 5 major community programs annually</p>
            </div>
        </div>
    </section>

    <section class="bg-light py-5 mb-5">
        <div class="container">
            <h2 class="text-center mb-5">Meet Our Core Team</h2>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-lg-3 text-center">
                    <div class="team-card">
                        <img src="../images/emerson.jpg" 
                             class="rounded-circle mb-3" 
                             alt="Team Member">
                        <h5>Emerson Cabasa</h5>
                        <p class="text-success">President</p>
                        <p>Volunteer since 2180</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center">
                    <div class="team-card">
                        <img src="../images/mark.jpg" 
                             class="rounded-circle mb-3" 
                             alt="Team Member">
                        <h5>Mark Aljhon Osit</h5>
                        <p class="text-success">Vice President</p>
                        <p>Volunteer since 2120</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center">
                    <div class="team-card">
                        <img src="../images/lhester.jpg" 
                             class="rounded-circle mb-3" 
                             alt="Team Member">
                        <h5>Lhester Tomenio</h5>
                        <p class="text-success">Program Director</p>
                        <p>Volunteer since 2181</p>
                    </div>
                </div>
                <div class="col-md-4 col-lg-3 text-center">
                    <div class="team-card">
                        <img src="../images/carlo.jpg" 
                             class="rounded-circle mb-3" 
                             alt="Team Member">
                        <h5>Jhon Carlo Pueblos</h5>
                        <p class="text-success">Operations Head</p>
                        <p>Volunteer since 2190</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mb-5">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h2 class="mb-4">Join Our Movement</h2>
                <p class="lead mb-4">We're always looking for passionate young individuals who want to make a difference.</p>
                <a href="registrationform.php" class="btn btn-success btn-lg px-4 me-2">Become a Volunteer</a>
                <a href="volunteer-opportunities.php" class="btn btn-outline-success btn-lg px-4">See Our Projects</a>
            </div>
        </div>
    </section>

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
                        <li><a href="index.html" class="text-white">Home</a></li>
                        <li><a href="projects.html" class="text-white">Projects</a></li>
                        <li><a href="about.html" class="text-white">About Us</a></li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>