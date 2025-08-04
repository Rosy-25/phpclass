<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - TechSpark</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-light: rgba(13, 110, 253, 0.1);
        }
        
        .hero-section {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            padding: 100px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 50px;
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            width: 80px;
            height: 4px;
            background: var(--primary);
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
        }
        
        .team-card {
            transition: all 0.3s ease;
            border: none;
            overflow: hidden;
        }
        
        .team-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }
        
        .team-img {
            height: 250px;
            object-fit: cover;
            transition: all 0.5s ease;
        }
        
        .team-card:hover .team-img {
            transform: scale(1.05);
        }
        
        .social-links a {
            width: 35px;
            height: 35px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            margin: 0 5px;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
        }
        
        .timeline {
            position: relative;
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .timeline::after {
            content: '';
            position: absolute;
            width: 6px;
            background: var(--primary);
            top: 0;
            bottom: 0;
            left: 50%;
            margin-left: -3px;
        }
        
        .timeline-item {
            padding: 10px 40px;
            position: relative;
            width: 50%;
            box-sizing: border-box;
        }
        
        .timeline-item::after {
            content: '';
            position: absolute;
            width: 25px;
            height: 25px;
            right: -12px;
            background: white;
            border: 4px solid var(--primary);
            top: 15px;
            border-radius: 50%;
            z-index: 1;
        }
        
        .left {
            left: 0;
        }
        
        .right {
            left: 50%;
        }
        
        .left::before {
            content: " ";
            height: 0;
            position: absolute;
            top: 22px;
            width: 0;
            z-index: 1;
            right: 30px;
            border: medium solid white;
            border-width: 10px 0 10px 10px;
            border-color: transparent transparent transparent white;
        }
        
        .right::before {
            content: " ";
            height: 0;
            position: absolute;
            top: 22px;
            width: 0;
            z-index: 1;
            left: 30px;
            border: medium solid white;
            border-width: 10px 10px 10px 0;
            border-color: transparent white transparent transparent;
        }
        
        .right::after {
            left: -12px;
        }
        
        .timeline-content {
            padding: 20px 30px;
            background: white;
            position: relative;
            border-radius: 6px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        @media screen and (max-width: 768px) {
            .timeline::after {
                left: 31px;
            }
            
            .timeline-item {
                width: 100%;
                padding-left: 70px;
                padding-right: 25px;
            }
            
            .timeline-item::before {
                left: 60px;
                border: medium solid white;
                border-width: 10px 10px 10px 0;
                border-color: transparent white transparent transparent;
            }
            
            .left::after, .right::after {
                left: 18px;
            }
            
            .right {
                left: 0%;
            }
        }
    </style>
</head>
<body>
     <style>
        /* Navbar Styles */
        .navbar {
            transition: all 0.3s ease;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .navbar.scrolled {
            padding: 10px 0;
            background-color: rgba(0, 0, 0, 0.9) !important;
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            transition: all 0.3s ease;
        }

        .navbar-brand i {
            color: #4e73df;
            transition: all 0.3s ease;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 8px;
            position: relative;
            transition: all 0.3s ease;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 0;
            background-color: #4e73df;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after,
        .nav-link.active::after {
            width: 100%;
        }

        .navbar-toggler {
            border: none;
            padding: 0.5rem;
        }

        .navbar-toggler:focus {
            box-shadow: none;
        }

        /* Sidebar Mobile Menu */
        @media (max-width: 991.98px) {
            .navbar-collapse {
                position: fixed;
                top: 0;
                right: -100%;
                width: 280px;
                height: 100vh;
                background-color: rgba(0, 0, 0, 0.95);
                padding: 80px 30px 30px;
                box-shadow: -5px 0 15px rgba(0, 0, 0, 0.2);
                transition: right 0.4s cubic-bezier(0.4, 0, 0.2, 1);
                z-index: 1000;
                overflow-y: auto;
            }

            .navbar-collapse.show {
                right: 0;
            }

            .navbar-nav {
                flex-direction: column !important;
            }

            .nav-item {
                opacity: 0;
                transform: translateX(20px);
                transition: all 0.3s ease;
                margin-bottom: 15px;
            }

            .navbar-collapse.show .nav-item {
                opacity: 1;
                transform: translateX(0);
            }

            .navbar-collapse.show .nav-item:nth-child(1) {
                transition-delay: 0.1s;
            }

            .navbar-collapse.show .nav-item:nth-child(2) {
                transition-delay: 0.2s;
            }

            .navbar-collapse.show .nav-item:nth-child(3) {
                transition-delay: 0.3s;
            }

            .ms-3 {
                opacity: 0;
                transform: translateX(20px);
                transition: all 0.3s ease;
                transition-delay: 0.4s;
                margin-top: 20px;
            }

            .navbar-collapse.show .ms-3 {
                opacity: 1;
                transform: translateX(0);
            }

            /* Close button */
            .close-sidebar {
                position: absolute;
                top: 20px;
                right: 20px;
                color: white;
                font-size: 1.5rem;
                background: none;
                border: none;
                cursor: pointer;
            }

            /* Overlay when sidebar is open */
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
                opacity: 0;
                visibility: hidden;
                transition: all 0.3s ease;
            }

            .sidebar-overlay.show {
                opacity: 1;
                visibility: visible;
            }

            .mm {
                padding: 10px;
            }
        }
    </style>

    <!-- Header/Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-rocket me-2"></i>TechGift
            </a>
            <button class="navbar-toggler " type="button" aria-label="Toggle navigation" id="navbarToggler">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Overlay that will appear when sidebar is open -->
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <div class="collapse navbar-collapse" id="navbarNav">
                <button class="close-sidebar d-lg-none" id="closeSidebar">&times;</button>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="home.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./about-us.php">About Us</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="./contact-us.php">Contact</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <?php
                    if (!isset($_SESSION['userid'])) {
                        echo '<a href="register.php" class="btn btn-primary">Sign Up</a>';
                    } else {
                        echo '<a href="./dashboard/welcome.php" class="btn btn-primary">Dashboard</a>';
                    }
                    ?>
                    <?php if (isset($_SESSION['userid'])) {
                        echo '<a href="./dashboard/logout.php" class="btn btn-outline-danger me-2">Logout</a>';
                    } else {
                        echo '<a href="login.php" class="btn btn-outline-light me-2">Login</a>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </nav>
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">About <span class="text-primary">TechSpark</span></h1>
                    <p class="lead mb-4">We transform ideas into powerful digital solutions that drive business growth.</p>
                    <p>Founded in 2015, TechSpark has been at the forefront of digital innovation, helping businesses of all sizes navigate the complex world of technology.</p>
                    <a href="#contact" class="btn btn-primary btn-lg mt-3">Get in Touch</a>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c" alt="Our Team" class="img-fluid rounded shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <!-- Our Mission Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978" alt="Our Mission" class="img-fluid rounded shadow">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="section-title text-center text-lg-start">Our Mission</h2>
                    <p class="lead">To empower businesses through innovative technology solutions.</p>
                    <p>We believe that technology should be an enabler, not a barrier. Our mission is to create software solutions that are powerful yet intuitive, helping our clients achieve their business objectives efficiently.</p>
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-bullseye fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Our Vision</h5>
                                    <p class="mb-0">To be the most trusted technology partner for SMBs worldwide.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-3">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-chart-line fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Our Approach</h5>
                                    <p class="mb-0">Agile development with a focus on measurable results.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Story Timeline -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title text-center" data-aos="fade-up">Our Story</h2>
            <div class="timeline">
                <div class="timeline-item left" data-aos="fade-right">
                    <div class="timeline-content">
                        <h3>2015</h3>
                        <p>Founded in a small office with just 3 developers and a vision to make technology accessible.</p>
                    </div>
                </div>
                <div class="timeline-item right" data-aos="fade-left">
                    <div class="timeline-content">
                        <h3>2017</h3>
                        <p>Landed our first major client and expanded our team to 10 members.</p>
                    </div>
                </div>
                <div class="timeline-item left" data-aos="fade-right">
                    <div class="timeline-content">
                        <h3>2019</h3>
                        <p>Opened our second office and launched our SaaS product line.</p>
                    </div>
                </div>
                <div class="timeline-item right" data-aos="fade-left">
                    <div class="timeline-content">
                        <h3>2021</h3>
                        <p>Recognized as one of the fastest growing tech companies in our region.</p>
                    </div>
                </div>
                <div class="timeline-item left" data-aos="fade-right">
                    <div class="timeline-content">
                        <h3>2023</h3>
                        <p>Serving over 200 clients worldwide with a team of 50+ experts.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="section-title text-center" data-aos="fade-up">Meet Our Team</h2>
            <p class="text-center mb-5" data-aos="fade-up" data-aos-delay="100">The talented people behind our success</p>
            
            <div class="row g-4">
                <!-- Team Member 1 -->
                <div class="col-lg-3 col-md-6" data-aos="zoom-in">
                    <div class="team-card card h-100">
                        <img src="https://randomuser.me/api/portraits/men/32.jpg" class="card-img-top team-img" alt="John Doe">
                        <div class="card-body text-center">
                            <h5 class="card-title">John Doe</h5>
                            <p class="text-muted">CEO & Founder</p>
                            <div class="social-links mt-3">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 2 -->
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
                    <div class="team-card card h-100">
                        <img src="https://randomuser.me/api/portraits/women/44.jpg" class="card-img-top team-img" alt="Jane Smith">
                        <div class="card-body text-center">
                            <h5 class="card-title">Jane Smith</h5>
                            <p class="text-muted">CTO</p>
                            <div class="social-links mt-3">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-github"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 3 -->
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                    <div class="team-card card h-100">
                        <img src="https://randomuser.me/api/portraits/men/67.jpg" class="card-img-top team-img" alt="Mike Johnson">
                        <div class="card-body text-center">
                            <h5 class="card-title">Mike Johnson</h5>
                            <p class="text-muted">Lead Developer</p>
                            <div class="social-links mt-3">
                                <a href="#"><i class="fab fa-linkedin-in"></i></a>
                                <a href="#"><i class="fab fa-stack-overflow"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Team Member 4 -->
                <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                    <div class="team-card card h-100">
                        <img src="https://randomuser.me/api/portraits/women/68.jpg" class="card-img-top team-img" alt="Sarah Williams">
                        <div class="card-body text-center">
                            <h5 class="card-title">Sarah Williams</h5>
                            <p class="text-muted">UX Designer</p>
                            <div class="social-links mt-3">
                                <a href="#"><i class="fab fa-behance"></i></a>
                                <a href="#"><i class="fab fa-dribbble"></i></a>
                                <a href="#"><i class="fas fa-envelope"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Values Section -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="section-title text-center" data-aos="fade-up">Our Core Values</h2>
            
            <div class="row g-4">
                <!-- Value 1 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-primary-light mx-auto mb-4">
                                <i class="fas fa-lightbulb text-primary fa-2x"></i>
                            </div>
                            <h4>Innovation</h4>
                            <p>We constantly push boundaries to deliver cutting-edge solutions that give our clients a competitive edge.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Value 2 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-primary-light mx-auto mb-4">
                                <i class="fas fa-handshake text-primary fa-2x"></i>
                            </div>
                            <h4>Integrity</h4>
                            <p>We believe in transparency, honesty, and doing what's right - even when no one is watching.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Value 3 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm">
                        <div class="card-body text-center p-4">
                            <div class="icon-box bg-primary-light mx-auto mb-4">
                                <i class="fas fa-users text-primary fa-2x"></i>
                            </div>
                            <h4>Collaboration</h4>
                            <p>We work closely with our clients as partners, not vendors, to achieve shared success.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container py-5 text-center" data-aos="zoom-in">
            <h2 class="display-5 fw-bold mb-4">Ready to Start Your Project?</h2>
            <p class="lead mb-5">Let's discuss how we can help you achieve your business goals.</p>
            <a href="contact.html" class="btn btn-light btn-lg px-4">Contact Us Today</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2023 TechSpark. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">
                        <a href="#" class="text-white text-decoration-none me-3">Privacy Policy</a>
                        <a href="#" class="text-white text-decoration-none">Terms of Service</a>
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>