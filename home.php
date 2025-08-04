<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechGift </title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Custom styles */
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://source.unsplash.com/random/1600x900/?technology');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 120px 0;
            margin-bottom: 30px;
        }

        .feature-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #0d6efd;
        }

        .testimonial-card {
            border-left: 4px solid #0d6efd;
        }

        .newsletter-section {
            background-color: #f8f9fa;
            padding: 60px 0;
        }

        footer {
            background-color: #343a40;
            color: white;
            padding: 40px 0;
        }

        .social-icons a {
            color: white;
            font-size: 1.5rem;
            margin-right: 15px;
            transition: color 0.3s;
        }

        .social-icons a:hover {
            color: #0d6efd;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .card-hover:hover {
            transform: translateY(-5px);
            transition: transform 0.3s;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>
    <!-- Header/Navbar -->
    <!-- <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-rocket me-2"></i>TechGift
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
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


                    </?php
                    if (!isset($_SESSION['userid'])) {
                        echo '<a href="register.php" class="btn btn-primary">Sign Up</a>';
                    } else {
                        echo '<a href="./dashboard/welcome.php" class="btn btn-primary">Dashboard</a>';
                    }
                    ?>
                     if userid is set hide the login -->
    <!-- </?php if (isset($_SESSION['userid'])) {
                        echo '<a href="./dashboard/logout.php" class="btn btn-outline-danger me-2">Logout</a>';
                    } else {
                        echo '<a href="login.php" class="btn btn-outline-light me-2">Login</a>';
                    }
                    ?> -->

    <!-- </div>
            </div>
        </div>
    </nav> -->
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

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });

        // Sidebar toggle functionality
        const navbarToggler = document.getElementById('navbarToggler');
        const navbarCollapse = document.getElementById('navbarNav');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const closeSidebar = document.getElementById('closeSidebar');

        navbarToggler.addEventListener('click', function() {
            navbarCollapse.classList.add('show');
            sidebarOverlay.classList.add('show');
            document.body.style.overflow = 'hidden'; // Prevent scrolling when sidebar is open
        });

        closeSidebar.addEventListener('click', function() {
            closeMobileMenu();
        });

        sidebarOverlay.addEventListener('click', function() {
            closeMobileMenu();
        });

        // Close navbar when clicking on a nav link
        const navLinks = document.querySelectorAll('.nav-link, .btn');
        navLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 991.98) {
                    closeMobileMenu();
                }
            });
        });

        function closeMobileMenu() {
            navbarCollapse.classList.remove('show');
            sidebarOverlay.classList.remove('show');
            document.body.style.overflow = 'auto'; // Re-enable scrolling
        }

        // Close menu when window is resized above mobile breakpoint
        window.addEventListener('resize', function() {
            if (window.innerWidth > 991.98) {
                closeMobileMenu();
            }
        });
    </script>

    <!-- Hero Section
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Innovative Solutions for Your Business</h1>
            <p class="lead mb-5">We help you grow your business with cutting-edge technology and expert services</p>
            <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                <button type="button" class="btn btn-primary btn-lg px-4 gap-3" onclick="window.location.href='login.php'">Get Started</button>
                <button type="button" class="btn btn-outline-light btn-lg px-4">Learn More</button>
            </div>
        </div>
    </section> -->


    <!-- Add these CDN links to your head section -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Hero Section with Background Image -->
    <section class="hero-section text-center position-relative" style="height: 80vh; min-height: 500px; max-height: 800px; overflow: hidden;">
        <!-- Background Image with Overlay -->
        <div class="hero-background" style="
        background-image: url('./01.jpg');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0.3;
        z-index: -1;
    "></div>

        <!-- Color Overlay -->
        <div class="hero-overlay" style="
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, rgba(71, 111, 198, 0.5) 0%, rgba(122, 73, 149, 0.5) 100%);
        z-index: -1;
    "></div>

        <div class="container h-100 d-flex align-items-center justify-content-center">
            <div class="hero-content animate__animated animate__fadeInUp" data-aos="fade-up" data-aos-duration="1000">
                <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown" style="animation-delay: 0.3s; color: #ffffff; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">Innovative Solutions for Your Business</h1>
                <p class="lead mb-5 animate__animated animate__fadeInUp" style="animation-delay: 0.6s; color: #ffffff; text-shadow: 0 1px 2px rgba(0,0,0,0.3);">We help you grow your business with cutting-edge technology and expert services</p>
                <div class="mm d-grid gap-3 d-sm-flex justify-content-sm-center animate__animated animate__fadeIn" style="animation-delay: 0.9s;">
                    <button type="button" class="btn btn-primary btn-lg px-4 gap-3" onclick="window.location.href='login.php'">Get Started</button>
                    <button type="button" class="btn btn-outline-light btn-lg px-4">Learn More</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Add these scripts before closing body tag -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        // Initialize AOS animation library
        AOS.init({
            once: true // Animations will only happen once
        });

        // Optional: Add scroll reveal effect
        document.addEventListener('DOMContentLoaded', function() {
            const hero = document.querySelector('.hero-section');
            window.addEventListener('scroll', function() {
                const scrollPosition = window.scrollY;
                hero.style.backgroundPositionY = scrollPosition * 0.5 + 'px';
            });
        });
    </script>

    <style>
        /* Additional CSS for smooth transitions */
        .hero-section {
            position: relative;
            overflow: hidden;
            transition: all 0.5s ease;
        }

        .hero-content {
            position: relative;
            z-index: 2;
        }

        .btn-outline-dark {
            transition: all 0.3s ease;
        }

        .btn-outline-dark:hover {
            background-color: #333;
            color: white;
        }
    </style>



    <!-- Features Section -->
    <!-- Why Choose Us Section with Animations -->
    <section class="container mb-5" id="about" data-aos="fade-up">
        <div class="text-center mb-5" data-aos="zoom-in">
            <h2 class="fw-bold animate__animated animate__fadeInDown">Why Choose Us</h2>
            <p class="lead text-muted animate__animated animate__fadeInUp animate__delay-1s">We provide the best services in the industry</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card h-100 card-hover animate__animated animate__fadeInLeft">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon animate__animated animate__bounceIn" style="animation-delay: 0.3s;">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="card-title animate__animated animate__fadeIn" style="animation-delay: 0.4s;">Fast Performance</h4>
                        <p class="card-text animate__animated animate__fadeIn" style="animation-delay: 0.5s;">Our solutions are optimized for speed and efficiency.</p>
                        <a href="#" class="btn btn-link animate__animated animate__fadeIn" style="animation-delay: 0.6s;">
                            Learn more <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 card-hover animate__animated animate__fadeInUp">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon animate__animated animate__bounceIn" style="animation-delay: 0.4s;">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="card-title animate__animated animate__fadeIn" style="animation-delay: 0.5s;">Secure Solutions</h4>
                        <p class="card-text animate__animated animate__fadeIn" style="animation-delay: 0.6s;">We implement the latest security measures to protect your data.</p>
                        <a href="#" class="btn btn-link animate__animated animate__fadeIn" style="animation-delay: 0.7s;">
                            Learn more <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="card h-100 card-hover animate__animated animate__fadeInRight">
                    <div class="card-body text-center p-4">
                        <div class="feature-icon animate__animated animate__bounceIn" style="animation-delay: 0.5s;">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="card-title animate__animated animate__fadeIn" style="animation-delay: 0.6s;">24/7 Support</h4>
                        <p class="card-text animate__animated animate__fadeIn" style="animation-delay: 0.7s;">Our dedicated support team is available round the clock.</p>
                        <a href="#" class="btn btn-link animate__animated animate__fadeIn" style="animation-delay: 0.8s;">
                            Learn more <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Hero Section -->
    <section class="mm hero-section bg-dark text-white py-5 position-relative overflow-hidden">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h1 class="display-4 fw-bold mb-4">
                        <span class="text-primary">Custom Software</span> Solutions
                        <span class="typewriter" data-text='["That Scale","That Perform","That Convert"]'></span>
                    </h1>
                    <p class="lead mb-4">We build high-performance applications tailored to your business needs.</p>
                    <div class="d-flex gap-3">
                        <a href="#contact" class="btn btn-primary btn-lg px-4 d-none d-sm-inline-block">Get Free Consultation</a>
                        <a href="#portfolio" class="btn btn-outline-light btn-lg px-4 d-none d-sm-inline-block">View Our Work</a>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71" alt="Software Development" class="img-fluid rounded-3 shadow-lg">
                </div>
            </div>
        </div>
    </section>

    <script>
        // Typewriter Effect
        class TypeWriter {
            constructor(txtElement, words, wait = 3000) {
                this.txtElement = txtElement;
                this.words = words;
                this.txt = '';
                this.wordIndex = 0;
                this.wait = parseInt(wait, 10);
                this.type();
                this.isDeleting = false;
            }

            type() {
                const current = this.wordIndex % this.words.length;
                const fullTxt = this.words[current];

                if (this.isDeleting) {
                    this.txt = fullTxt.substring(0, this.txt.length - 1);
                } else {
                    this.txt = fullTxt.substring(0, this.txt.length + 1);
                }

                this.txtElement.innerHTML = `<span class="txt">${this.txt}</span>`;

                let typeSpeed = 100;

                if (this.isDeleting) {
                    typeSpeed /= 2;
                }

                if (!this.isDeleting && this.txt === fullTxt) {
                    typeSpeed = this.wait;
                    this.isDeleting = true;
                } else if (this.isDeleting && this.txt === '') {
                    this.isDeleting = false;
                    this.wordIndex++;
                    typeSpeed = 500;
                }

                setTimeout(() => this.type(), typeSpeed);
            }
        }

        document.addEventListener('DOMContentLoaded', init);

        function init() {
            const txtElement = document.querySelector('.typewriter');
            const words = JSON.parse(txtElement.getAttribute('data-text'));
            const wait = txtElement.getAttribute('data-wait') || 3000;
            new TypeWriter(txtElement, words, wait);
        }
    </script>

    <!-- About Section with Animations -->
    <section class="bg-light py-5 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-right">
                    <img src="./01.jpg" alt="About Us" class="img-fluid rounded shadow animate__animated animate__zoomIn">
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="fw-bold mb-4 animate__animated animate__fadeInDown">About Our Company</h2>
                    <p class="lead mb-4 animate__animated animate__fadeInUp">We've been helping businesses grow since 2010 with innovative solutions.</p>
                    <p class="animate__animated animate__fadeInUp animate__delay-1s">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <div class="row mt-4">
                        <div class="col-6 animate__animated animate__fadeInLeft animate__delay-1s">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Certified Experts</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Award Winning</li>
                                <li><i class="fas fa-check text-primary me-2"></i> 99% Satisfaction</li>
                            </ul>
                        </div>
                        <div class="col-6 animate__animated animate__fadeInRight animate__delay-1s">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> 24/7 Support</li>
                                <li class="mb-2"><i class="fas fa-check text-primary me-2"></i> Competitive Pricing</li>
                                <li><i class="fas fa-check text-primary me-2"></i> Fast Delivery</li>
                            </ul>
                        </div>
                    </div>
                    <button class="btn btn-primary mt-3 animate__animated animate__pulse animate__delay-2s">Read Our Story</button>
                </div>
            </div>
        </div>
    </section>

    <!-- Animation CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- Initialize AOS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });

        // Add hover animation to cards
        document.querySelectorAll('.card-hover').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('animate__pulse');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('animate__pulse');
            });
        });
    </script>

    <style>
        /* Custom styles for animations */
        .feature-icon {
            font-size: 2.5rem;
            color: #0d6efd;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }

        .card-hover:hover .feature-icon {
            transform: scale(1.1);
            color: #0b5ed7;
        }

        .btn-link {
            transition: all 0.3s ease;
        }

        .btn-link:hover {
            transform: translateX(5px);
        }

        img.rounded {
            transition: transform 0.5s ease;
        }

        img.rounded:hover {
            transform: scale(1.02);
        }
    </style>

    <!-- Stats Section with Counting Animation -->
    <section class="container mb-5" data-aos="fade-up">
        <div class="row g-4 text-center">
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="100">
                <div class="p-4 border rounded stats-card animate__animated">
                    <h3 class="text-primary fw-bold counter" data-target="250">0</h3>
                    <p class="mb-0 text-muted">Happy Clients</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="200">
                <div class="p-4 border rounded stats-card animate__animated">
                    <h3 class="text-primary fw-bold counter" data-target="500">0</h3>
                    <p class="mb-0 text-muted">Projects Completed</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="300">
                <div class="p-4 border rounded stats-card animate__animated">
                    <h3 class="text-primary fw-bold counter" data-target="50">0</h3>
                    <p class="mb-0 text-muted">Team Members</p>
                </div>
            </div>
            <div class="col-md-3 col-6" data-aos="zoom-in" data-aos-delay="400">
                <div class="p-4 border rounded stats-card animate__animated">
                    <h3 class="text-primary fw-bold counter" data-target="10">0</h3>
                    <p class="mb-0 text-muted">Years Experience</p>
                </div>
            </div>
        </div>
    </section>
    <!-- Services Section -->
    <style>
        /* Services Section Styles */
        #services {
            position: relative;
            overflow: hidden;
        }

        .service-card {
            perspective: 1000px;
            height: 350px;
            /* Increased height for better content display */
            margin-bottom: 30px;
        }

        .service-card-inner {
            position: relative;
            width: 100%;
            height: 100%;
            transition: transform 0.6s ease;
            transform-style: preserve-3d;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
        }

        .service-card:hover .service-card-inner {
            transform: rotateY(180deg);
        }

        .service-card-front,
        .service-card-back {
            position: absolute;
            width: 100%;
            height: 100%;
            backface-visibility: hidden;
            display: flex;
            flex-direction: column;
            justify-content: center;
            border-radius: 12px;
            padding: 30px;
        }

        .service-card-front {
            background: white;
            align-items: center;
            text-align: center;
        }

        .service-card-back {
            background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
            transform: rotateY(180deg);
            color: white;
        }

        .icon-box {
            width: 90px;
            height: 90px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background-color: rgba(13, 110, 253, 0.1);
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        .service-card:hover .icon-box {
            transform: scale(1.1);
        }

        .service-card h4 {
            font-weight: 600;
            margin-bottom: 15px;
            font-size: 1.4rem;
        }

        .service-card-front p {
            color: #6c757d;
            font-size: 1rem;
        }

        .service-card-back ul {
            padding-left: 20px;
            margin-bottom: 25px;
        }

        .service-card-back ul li {
            margin-bottom: 8px;
            position: relative;
        }

        .service-card-back ul li:before {
            content: "•";
            color: #fff;
            font-weight: bold;
            display: inline-block;
            width: 1em;
            margin-left: -1em;
        }

        .service-card-back .btn {
            align-self: center;
            font-weight: 500;
            padding: 8px 20px;
            border-radius: 50px;
            transition: all 0.3s ease;
        }

        .service-card-back .btn:hover {
            background-color: rgba(255, 255, 255, 0.9);
        }

        /* Responsive adjustments */
        @media (max-width: 767.98px) {
            .service-card {
                height: auto;
                min-height: 300px;
                margin-bottom: 20px;
            }

            .service-card-inner {
                transform-style: flat;
            }

            .service-card:hover .service-card-inner {
                transform: none;
            }

            .service-card-front,
            .service-card-back {
                position: relative;
                height: auto;
                transform: none !important;
                backface-visibility: visible;
            }

            .service-card-back {
                display: none;
            }

            .service-card.active .service-card-back {
                display: flex;
                margin-top: -10px;
                border-top-left-radius: 0;
                border-top-right-radius: 0;
            }
        }
    </style>

    <section class="py-5 bg-light" id="services">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Our <span class="text-primary">Development</span> Services</h2>
                <p class="lead">Custom solutions for your digital transformation</p>
            </div>

            <div class="row g-4">
                <!-- Web Development -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-card h-100">
                        <div class="service-card-inner">
                            <div class="service-card-front bg-white p-4 rounded-3 text-center">
                                <div class="icon-box bg-primary-light mx-auto mb-4">
                                    <i class="fas fa-code text-primary fs-3"></i>
                                </div>
                                <h4>Web Development</h4>
                                <p>Responsive, modern web applications</p>
                                <div class="d-md-none mt-3">
                                    <button class="btn btn-sm btn-outline-primary toggle-service">Details</button>
                                </div>
                            </div>
                            <div class="service-card-back p-4 rounded-3 text-center">
                                <h4 class="text-white">Web Development</h4>
                                <ul class="text-start">
                                    <li>Custom CMS Solutions</li>
                                    <li>E-Commerce Platforms</li>
                                    <li>Web Portals</li>
                                    <li>API Integrations</li>
                                </ul>
                                <a href="#" class="btn btn-light btn-sm">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Development -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-card h-100">
                        <div class="service-card-inner">
                            <div class="service-card-front bg-white p-4 rounded-3 text-center">
                                <div class="icon-box bg-primary-light mx-auto mb-4">
                                    <i class="fas fa-mobile-alt text-primary fs-3"></i>
                                </div>
                                <h4>Mobile Development</h4>
                                <p>iOS & Android applications</p>
                                <div class="d-md-none mt-3">
                                    <button class="btn btn-sm btn-outline-primary toggle-service">Details</button>
                                </div>
                            </div>
                            <div class="service-card-back p-4 rounded-3 text-center">
                                <h4 class="text-white">Mobile Development</h4>
                                <ul class="text-start">
                                    <li>Native iOS/Android Apps</li>
                                    <li>Cross-Platform Solutions</li>
                                    <li>Enterprise Mobility</li>
                                    <li>App Maintenance</li>
                                </ul>
                                <a href="#" class="btn btn-light btn-sm">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Custom Software -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-card h-100">
                        <div class="service-card-inner">
                            <div class="service-card-front bg-white p-4 rounded-3 text-center">
                                <div class="icon-box bg-primary-light mx-auto mb-4">
                                    <i class="fas fa-laptop-code text-primary fs-3"></i>
                                </div>
                                <h4>Custom Software</h4>
                                <p>Tailored business solutions</p>
                                <div class="d-md-none mt-3">
                                    <button class="btn btn-sm btn-outline-primary toggle-service">Details</button>
                                </div>
                            </div>
                            <div class="service-card-back p-4 rounded-3 text-center">
                                <h4 class="text-white">Custom Software</h4>
                                <ul class="text-start">
                                    <li>Business Process Automation</li>
                                    <li>CRM/ERP Solutions</li>
                                    <li>Data Analytics Platforms</li>
                                    <li>Workflow Management</li>
                                </ul>
                                <a href="#" class="btn btn-light btn-sm">Learn More</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- <script>
    // Mobile toggle functionality
    document.querySelectorAll('.toggle-service').forEach(button => {
        button.addEventListener('click', function() {
            const card = this.closest('.service-card');
            card.classList.toggle('active');
            
            // Close other open cards
            document.querySelectorAll('.service-card').forEach(otherCard => {
                if (otherCard !== card && otherCard.classList.contains('active')) {
                    otherCard.classList.remove('active');
                }
            });
        });
    });
</script> -->

    <!-- Process Section -->
    <section class="py-5 bg-light" id="process">
        <div class="container py-5">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold">Our <span class="text-primary">Development</span> Process</h2>
                <p class="lead">A structured approach to deliver quality software</p>
            </div>

            <div class="process-steps">
                <!-- Step 1 -->
                <div class="process-step" data-aos="fade-right">
                    <div class="step-number">1</div>
                    <div class="step-content">
                        <h4>Discovery & Planning</h4>
                        <p>We analyze your requirements and create a detailed project roadmap with milestones and deliverables.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="process-step" data-aos="fade-left">
                    <div class="step-number">2</div>
                    <div class="step-content">
                        <h4>UI/UX Design</h4>
                        <p>Our designers create wireframes and prototypes to visualize the user experience before development begins.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="process-step" data-aos="fade-right">
                    <div class="step-number">3</div>
                    <div class="step-content">
                        <h4>Development</h4>
                        <p>We build your solution using agile methodology with regular updates and sprint reviews.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="process-step" data-aos="fade-left">
                    <div class="step-number">4</div>
                    <div class="step-content">
                        <h4>Testing & QA</h4>
                        <p>Rigorous testing ensures your software performs flawlessly across all scenarios.</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="process-step" data-aos="fade-right">
                    <div class="step-number">5</div>
                    <div class="step-content">
                        <h4>Deployment & Support</h4>
                        <p>We handle deployment and provide ongoing maintenance and support services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        .process-steps {
            position: relative;
            max-width: 800px;
            margin: 0 auto;
        }

        .process-steps:before {
            content: '';
            position: absolute;
            width: 2px;
            background: #0d6efd;
            top: 0;
            bottom: 0;
            left: 50px;
            z-index: 1;
        }

        .process-step {
            position: relative;
            margin-bottom: 30px;
            display: flex;
            align-items: flex-start;
        }

        .step-number {
            width: 60px;
            height: 60px;
            background: #0d6efd;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin-right: 20px;
            z-index: 2;
            flex-shrink: 0;
        }

        .step-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            flex-grow: 1;
        }

        .step-content h4 {
            color: #0d6efd;
            margin-bottom: 10px;
        }

        @media (max-width: 768px) {
            .process-steps:before {
                left: 30px;
            }

            .step-number {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }
        }
    </style>

    <!-- Testimonials Section with Animations -->
    <section class="container mb-5">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="fw-bold animate__animated animate__fadeInDown">What Our Clients Say</h2>
            <p class="lead text-muted animate__animated animate__fadeInUp animate__delay-1s">Don't just take our word for it</p>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-right" data-aos-delay="100">
                <div class="card h-100 card-hover testimonial-card animate__animated animate__fadeInLeft">
                    <div class="card-body p-4">
                        <div class="mb-3 animate__animated animate__bounceIn" style="animation-delay: 0.3s;">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-4 animate__animated animate__fadeIn" style="animation-delay: 0.4s;">"This company transformed our business operations completely. Their solutions are top-notch and their support is exceptional."</p>
                        <div class="d-flex align-items-center animate__animated animate__fadeIn" style="animation-delay: 0.5s;">
                            <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Sarah Johnson</h6>
                                <small class="text-muted">CEO, TechCorp</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card h-100 card-hover testimonial-card animate__animated animate__fadeInUp">
                    <div class="card-body p-4">
                        <div class="mb-3 animate__animated animate__bounceIn" style="animation-delay: 0.4s;">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <p class="card-text mb-4 animate__animated animate__fadeIn" style="animation-delay: 0.5s;">"The team was professional and delivered beyond our expectations. We've seen a 40% increase in productivity since implementation."</p>
                        <div class="d-flex align-items-center animate__animated animate__fadeIn" style="animation-delay: 0.6s;">
                            <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Michael Chen</h6>
                                <small class="text-muted">Director, Global Solutions</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-left" data-aos-delay="300">
                <div class="card h-100 card-hover testimonial-card animate__animated animate__fadeInRight">
                    <div class="card-body p-4">
                        <div class="mb-3 animate__animated animate__bounceIn" style="animation-delay: 0.5s;">
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star-half-alt text-warning"></i>
                        </div>
                        <p class="card-text mb-4 animate__animated animate__fadeIn" style="animation-delay: 0.6s;">"Reliable service with quick response times. They've become an essential partner for our digital transformation journey."</p>
                        <div class="d-flex align-items-center animate__animated animate__fadeIn" style="animation-delay: 0.7s;">
                            <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Client" class="rounded-circle me-3" width="50">
                            <div>
                                <h6 class="mb-0">Emma Rodriguez</h6>
                                <small class="text-muted">CTO, Innovate Inc</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Additional CSS -->
    <style>
        /* Stats Card Animation */
        .stats-card {
            transition: all 0.3s ease;
            background: white;
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Testimonial Card Styles */
        .testimonial-card {
            transition: all 0.3s ease;
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.2);
        }

        /* Star Rating Animation */
        .fa-star {
            transition: all 0.2s ease;
        }

        .testimonial-card:hover .fa-star {
            transform: scale(1.2);
        }
    </style>

    <!-- Counting Animation Script -->
    <script>
        // Counter animation for stats
        const counters = document.querySelectorAll('.counter');
        const speed = 200;

        function animateCounters() {
            counters.forEach(counter => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText;
                const increment = target / speed;

                if (count < target) {
                    counter.innerText = Math.ceil(count + increment);
                    setTimeout(animateCounters, 1);
                } else {
                    counter.innerText = target + '+';
                }
            });
        }

        // Start counting when section is in view
        const statsSection = document.querySelector('.stats-card');
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                animateCounters();
            }
        });

        if (statsSection) {
            observer.observe(statsSection);
        }

        // Add hover class to cards
        document.querySelectorAll('.card-hover').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.classList.add('animate__pulse');
            });
            card.addEventListener('mouseleave', () => {
                card.classList.remove('animate__pulse');
            });
        });
    </script>

    <!-- Newsletter Section with Animations -->
    <section class="newsletter-section mb-5 py-5 position-relative overflow-hidden" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
        <!-- Animated Background Elements -->
        <div class="position-absolute top-0 start-0 w-100 h-100">
            <div class="newsletter-circle circle-1 animate__animated animate__pulse animate__infinite" style="
            position: absolute;
            width: 200px;
            height: 200px;
            background: rgba(13, 110, 253, 0.1);
            border-radius: 50%;
            top: -50px;
            left: -50px;
            animation-delay: 0.3s;
        "></div>
            <div class="newsletter-circle circle-2 animate__animated animate__pulse animate__infinite" style="
            position: absolute;
            width: 300px;
            height: 300px;
            background: rgba(13, 110, 253, 0.05);
            border-radius: 50%;
            bottom: -100px;
            right: -100px;
            animation-delay: 0.7s;
        "></div>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center" data-aos="zoom-in">
                    <h2 class="fw-bold mb-4 animate__animated animate__fadeInDown">Subscribe to Our Newsletter</h2>
                    <p class="lead mb-5 animate__animated animate__fadeInUp animate__delay-1s">Stay updated with our latest news, products, and special offers.</p>

                    <form class="row g-3 justify-content-center needs-validation" novalidate>
                        <div class="col-md-8 animate__animated animate__fadeInLeft animate__delay-2s">
                            <div class="input-group input-group-lg">
                                <span class="input-group-text bg-white">
                                    <i class="fas fa-envelope text-primary"></i>
                                </span>
                                <input type="email" class="form-control form-control-lg" placeholder="Your email address" required>
                                <div class="invalid-feedback text-start">
                                    Please provide a valid email.
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 animate__animated animate__fadeInRight animate__delay-2s">
                            <button type="submit" class="btn btn-primary btn-lg w-100 py-3 subscribe-btn">
                                <span class="subscribe-text">Subscribe</span>
                                <span class="subscribe-icon ms-2"><i class="fas fa-paper-plane"></i></span>
                            </button>
                        </div>
                        <div class="col-12 animate__animated animate__fadeIn animate__delay-3s">
                            <small class="text-muted">We'll never share your email with anyone else.</small>
                        </div>
                    </form>

                    <!-- Success Message (Hidden by Default) -->
                    <div class="alert alert-success mt-4 animate__animated animate__fadeIn d-none" id="newsletterSuccess" role="alert">
                        <i class="fas fa-check-circle me-2"></i> Thank you for subscribing! Please check your email to confirm.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Styles -->
    <style>
        .newsletter-section {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            border: 1px solid rgba(0, 0, 0, 0.05);
        }

        .subscribe-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .subscribe-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        .subscribe-btn:hover .subscribe-icon {
            transform: translateX(5px);
        }

        .subscribe-icon {
            display: inline-block;
            transition: transform 0.3s ease;
        }

        .input-group-text {
            transition: all 0.3s ease;
        }

        .form-control:focus+.input-group-text {
            background-color: #e9ecef;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-10px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .newsletter-circle {
            animation: float 6s ease-in-out infinite;
        }

        .circle-1 {
            animation-delay: 0s;
        }

        .circle-2 {
            animation-delay: 2s;
        }
    </style>

    <!-- Newsletter Script -->
    <script>
        // Form validation
        (function() {
            'use strict';
            const forms = document.querySelectorAll('.needs-validation');

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', function(event) {
                    if (!form.checkValidity()) {
                        event.preventDefault();
                        event.stopPropagation();
                    } else {
                        event.preventDefault();
                        // Show success message
                        document.getElementById('newsletterSuccess').classList.remove('d-none');
                        document.getElementById('newsletterSuccess').classList.add('animate__bounceIn');
                        // Reset form
                        form.reset();
                        // Hide after 5 seconds
                        setTimeout(() => {
                            document.getElementById('newsletterSuccess').classList.add('animate__fadeOut');
                        }, 5000);
                    }

                    form.classList.add('was-validated');
                }, false);
            });
        })();

        // Add animation to circles on scroll
        document.addEventListener('DOMContentLoaded', function() {
            const circles = document.querySelectorAll('.newsletter-circle');
            circles.forEach(circle => {
                circle.style.opacity = '0';
            });

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.classList.add('animate__animated', 'animate__fadeIn');
                    }
                });
            }, {
                threshold: 0.1
            });

            circles.forEach(circle => {
                observer.observe(circle);
            });
        });
    </script>



    <!-- Footer -->
    <footer class="bg-dark text-white pt-5 pb-4 position-relative overflow-hidden">
        <!-- Animated Background Elements -->
        <div class="footer-circle circle-1 position-absolute"></div>
        <div class="footer-circle circle-2 position-absolute"></div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row g-4">
                <!-- Company Info Column -->
                <div class="col-lg-4" data-aos="fade-up">
                    <h5 class="text-white mb-4 animate__animated animate__fadeInDown">
                        <i class="fas fa-rocket me-2 text-primary animate__animated animate__pulse animate__infinite" style="animation-duration: 2s;"></i>TechGift
                    </h5>
                    <p class="animate__animated animate__fadeIn animate__delay-1s">
                        Innovative solutions for your business growth. We provide the best services to help you succeed in the digital world.
                    </p>
                    <div class="social-icons mt-4 animate__animated animate__fadeIn animate__delay-2s">
                        <a href="#" class="social-icon animate__animated"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon animate__animated"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon animate__animated"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-icon animate__animated"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon animate__animated"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>

                <!-- Quick Links Column -->
                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <h5 class="text-white mb-4 animate__animated animate__fadeInDown">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 animate__animated animate__fadeInLeft animate__delay-1s">
                            <a href="#about" class="footer-link">Home</a>
                        </li>
                        <li class="mb-2 animate__animated animate__fadeInLeft animate__delay-2s">
                            <a href="#" class="footer-link">About Us</a>
                        </li>
                        <li class="animate__animated animate__fadeInLeft animate__delay-3s">
                            <a href="#" class="footer-link">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Services Column -->
                <div class="col-lg-2 col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <h5 class="text-white mb-4 animate__animated animate__fadeInDown">Services</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2 animate__animated animate__fadeInRight animate__delay-1s">
                            <a href="#" class="footer-link">Web Design</a>
                        </li>
                        <li class="mb-2 animate__animated animate__fadeInRight animate__delay-2s">
                            <a href="#" class="footer-link">Development</a>
                        </li>
                        <li class="mb-2 animate__animated animate__fadeInRight animate__delay-3s">
                            <a href="#" class="footer-link">Marketing</a>
                        </li>
                        <li class="mb-2 animate__animated animate__fadeInRight animate__delay-4s">
                            <a href="#" class="footer-link">SEO</a>
                        </li>
                        <li class="animate__animated animate__fadeInRight animate__delay-5s">
                            <a href="#" class="footer-link">Support</a>
                        </li>
                    </ul>
                </div>

                <!-- Contact Column -->
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <h5 class="text-white mb-4 animate__animated animate__fadeInDown">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3 animate__animated animate__fadeInUp animate__delay-1s">
                            <i class="fas fa-map-marker-alt me-2 text-primary"></i> 123 Business Ave, Suite 456, New York, NY 10001
                        </li>
                        <li class="mb-3 animate__animated animate__fadeInUp animate__delay-2s">
                            <i class="fas fa-phone me-2 text-primary"></i> +1 (555) 123-4567
                        </li>
                        <li class="mb-3 animate__animated animate__fadeInUp animate__delay-3s">
                            <i class="fas fa-envelope me-2 text-primary"></i> info@TechGift.com
                        </li>
                        <li class="animate__animated animate__fadeInUp animate__delay-4s">
                            <i class="fas fa-clock me-2 text-primary"></i> <?php echo date_format(new DateTime(), 'l, F j, g:i a') ?>
                        </li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 bg-light opacity-25">

            <div class="row">
                <div class="col-md-6 text-center text-md-start animate__animated animate__fadeIn">
                    <p class="mb-0">&copy; <?php echo date('Y') ?> TechGift. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end animate__animated animate__fadeIn">
                    <p class="mb-0">
                        <a href="#" class="footer-link me-3">Privacy Policy</a>
                        <a href="#" class="footer-link">Terms of Service</a>
                    </p>
                </div>
            </div>

            <!-- Back to Top Button -->
            <div class="text-center mt-4 animate__animated animate__fadeInUp">
                <a href="#" class="btn btn-primary btn-back-to-top animate__animated animate__pulse animate__infinite" style="animation-duration: 3s;">
                    <i class="fas fa-arrow-up"></i> Back to Top
                </a>
            </div>
        </div>
    </footer>

    <!-- Footer Styles -->
    <style>
        /* Footer Base Styles */
        footer {
            position: relative;
            overflow: hidden;
        }

        /* Footer Circles */
        .footer-circle {
            border-radius: 50%;
            background: rgba(13, 110, 253, 0.05);
            z-index: 1;
        }

        .circle-1 {
            width: 300px;
            height: 300px;
            top: -150px;
            left: -150px;
            animation: float 8s ease-in-out infinite;
        }

        .circle-2 {
            width: 200px;
            height: 200px;
            bottom: -100px;
            right: -100px;
            animation: float 6s ease-in-out infinite reverse;
        }

        /* Footer Links */
        .footer-link {
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .footer-link:hover {
            color: white;
            padding-left: 5px;
        }

        .footer-link:before {
            content: '';
            position: absolute;
            width: 0;
            height: 1px;
            bottom: 0;
            left: 0;
            background-color: #0d6efd;
            transition: all 0.3s ease;
        }

        .footer-link:hover:before {
            width: 100%;
        }

        /* Social Icons */
        .social-icons {
            display: flex;
            gap: 15px;
        }

        .social-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: #0d6efd;
            transform: translateY(-3px);
        }

        /* Back to Top Button */
        .btn-back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            display: none;
            z-index: 99;
            border-radius: 50px;
            padding: 10px 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        /* Floating Animation */
        @keyframes float {
            0% {
                transform: translateY(0px) rotate(0deg);
            }

            50% {
                transform: translateY(-20px) rotate(5deg);
            }

            100% {
                transform: translateY(0px) rotate(0deg);
            }
        }
    </style>

    <!-- Footer Scripts -->
    <script>
        // Back to Top Button
        window.addEventListener('scroll', function() {
            const backToTopButton = document.querySelector('.btn-back-to-top');
            if (window.pageYOffset > 300) {
                backToTopButton.style.display = 'block';
            } else {
                backToTopButton.style.display = 'none';
            }
        });

        document.querySelector('.btn-back-to-top').addEventListener('click', function(e) {
            e.preventDefault();
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });

        // Animate social icons on hover
        document.querySelectorAll('.social-icon').forEach((icon, index) => {
            icon.addEventListener('mouseenter', () => {
                icon.classList.add('animate__rubberBand');
            });
            icon.addEventListener('mouseleave', () => {
                setTimeout(() => {
                    icon.classList.remove('animate__rubberBand');
                }, 1000);
            });
        });

        // Initialize AOS animations
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: true
            });
        });
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>