<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers | TechSpark</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary: #0d6efd;
            --primary-light: rgba(13, 110, 253, 0.1);
        }
        
        .hero-careers {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://images.unsplash.com/photo-1521791136064-7986c2920216');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
        }
        
        .benefit-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
            height: 100%;
        }
        
        .benefit-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
        }
        
        .benefit-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: var(--primary-light);
            color: var(--primary);
            font-size: 30px;
            margin-bottom: 20px;
        }
        
        .job-card {
            transition: all 0.3s ease;
            border-left: 4px solid var(--primary);
        }
        
        .job-card:hover {
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            transform: translateX(5px);
        }
        
        .culture-img {
            height: 300px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <section class="hero-careers">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center">
                    <h1 class="display-4 fw-bold mb-4">Build Your Career at TechSpark</h1>
                    <p class="lead mb-5">Join our team of innovators and help shape the future of technology.</p>
                    <a href="#openings" class="btn btn-primary btn-lg me-3">View Open Positions</a>
                    <a href="#culture" class="btn btn-outline-light btn-lg">Our Culture</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits Section -->
    <section class="py-5">
        <div class="container py-5">
            <h2 class="fw-bold mb-5 text-center">Why <span class="text-primary">Work With Us</span></h2>
            
            <div class="row g-4">
                <!-- Benefit 1 -->
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="benefit-icon mx-auto">
                                <i class="fas fa-laptop-code"></i>
                            </div>
                            <h4>Cutting-Edge Tech</h4>
                            <p>Work with the latest technologies and frameworks on meaningful projects.</p>
                        </div>
                    </div>
                </div>

                <!-- Benefit 2 -->
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="benefit-icon mx-auto">
                                <i class="fas fa-chart-line"></i>
                            </div>
                            <h4>Career Growth</h4>
                            <p>Continuous learning opportunities and clear paths for advancement.</p>
                        </div>
                    </div>
                </div>

                <!-- Benefit 3 -->
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="benefit-icon mx-auto">
                                <i class="fas fa-heart"></i>
                            </div>
                            <h4>Great Benefits</h4>
                            <p>Comprehensive health coverage, generous PTO, and retirement plans.</p>
                        </div>
                    </div>
                </div>

                <!-- Benefit 4 -->
                <div class="col-lg-3 col-md-6">
                    <div class="benefit-card card h-100">
                        <div class="card-body text-center p-4">
                            <div class="benefit-icon mx-auto">
                                <i class="fas fa-users"></i>
                            </div>
                            <h4>Awesome Team</h4>
                            <p>Collaborate with talented, passionate professionals every day.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Culture Section -->
    <section class="py-5 bg-light" id="culture">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="fw-bold mb-4">Our <span class="text-primary">Culture</span></h2>
                    <p class="lead">We believe work should be challenging, rewarding, and fun.</p>
                    <p>At TechSpark, we've created an environment that fosters creativity, collaboration, and continuous learning. Our team is our greatest asset, and we invest heavily in creating a workplace where people can do their best work.</p>
                    
                    <div class="row mt-4">
                        <div class="col-md-6">
                            <div class="d-flex mb-4">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-lightbulb fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Innovation</h5>
                                    <p class="mb-0">We encourage experimentation and new ideas.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-4">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-balance-scale fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Work-Life Balance</h5>
                                    <p class="mb-0">Flexible schedules and remote options.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex mb-4">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-graduation-cap fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Learning</h5>
                                    <p class="mb-0">Annual training budget for each employee.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="d-flex">
                                <div class="me-3 text-primary">
                                    <i class="fas fa-hand-holding-heart fa-2x"></i>
                                </div>
                                <div>
                                    <h5>Community</h5>
                                    <p class="mb-0">Regular team events and volunteer opportunities.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="row g-3">
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c" alt="Team Meeting" class="culture-img w-100">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1521791136064-7986c2920216" alt="Office Space" class="culture-img w-100">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0" alt="Team Event" class="culture-img w-100">
                        </div>
                        <div class="col-6">
                            <img src="https://images.unsplash.com/photo-1552664730-d307ca884978" alt="Collaboration" class="culture-img w-100">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Job Openings -->
    <section class="py-5" id="openings">
        <div class="container py-5">
            <h2 class="fw-bold mb-5 text-center">Current <span class="text-primary">Openings</span></h2>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <!-- Job 1 -->
                    <div class="job-card bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4>Senior Frontend Developer</h4>
                                <div class="d-flex flex-wrap mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">React</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">TypeScript</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Redux</span>
                                </div>
                                <p class="mb-0">Lead the development of user interfaces for our enterprise SaaS platform.</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-10 text-success mb-2">Full-time</span>
                                <p class="text-muted mb-0">San Francisco / Remote</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="#" class="btn btn-outline-primary">View Details</a>
                            <small class="text-muted">Posted 5 days ago</small>
                        </div>
                    </div>

                    <!-- Job 2 -->
                    <div class="job-card bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4>DevOps Engineer</h4>
                                <div class="d-flex flex-wrap mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">AWS</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Docker</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Kubernetes</span>
                                </div>
                                <p class="mb-0">Design and maintain our cloud infrastructure and CI/CD pipelines.</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-10 text-success mb-2">Full-time</span>
                                <p class="text-muted mb-0">Remote</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="#" class="btn btn-outline-primary">View Details</a>
                            <small class="text-muted">Posted 2 weeks ago</small>
                        </div>
                    </div>

                    <!-- Job 3 -->
                    <div class="job-card bg-white p-4 mb-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4>UX/UI Designer</h4>
                                <div class="d-flex flex-wrap mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Figma</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Sketch</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">User Research</span>
                                </div>
                                <p class="mb-0">Create beautiful, intuitive interfaces for our products.</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-success bg-opacity-10 text-success mb-2">Full-time</span>
                                <p class="text-muted mb-0">New York / Hybrid</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="#" class="btn btn-outline-primary">View Details</a>
                            <small class="text-muted">Posted 3 weeks ago</small>
                        </div>
                    </div>

                    <!-- Job 4 -->
                    <div class="job-card bg-white p-4">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h4>Technical Instructor</h4>
                                <div class="d-flex flex-wrap mb-3">
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Teaching</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">JavaScript</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2 mb-2">Python</span>
                                </div>
                                <p class="mb-0">Lead our coding bootcamp and professional training programs.</p>
                            </div>
                            <div class="text-end">
                                <span class="badge bg-warning bg-opacity-10 text-warning mb-2">Part-time</span>
                                <p class="text-muted mb-0">Remote</p>
                            </div>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <a href="#" class="btn btn-outline-primary">View Details</a>
                            <small class="text-muted">Posted 1 month ago</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <p class="lead mb-4">Don't see the perfect role? We're always looking for talented people.</p>
                <a href="#" class="btn btn-primary btn-lg">Submit General Application</a>
            </div>
        </div>
    </section>

    <!-- Hiring Process -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <h2 class="fw-bold mb-5 text-center">Our <span class="text-primary">Hiring Process</span></h2>
            
            <div class="row g-4">
                <!-- Step 1 -->
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <h3 class="mb-0">1</h3>
                        </div>
                        <h4>Application</h4>
                        <p>Submit your resume and portfolio through our careers page.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <h3 class="mb-0">2</h3>
                        </div>
                        <h4>Screening</h4>
                        <p>Initial phone call with our HR team to discuss your experience.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <h3 class="mb-0">3</h3>
                        </div>
                        <h4>Technical Interview</h4>
                        <p>Meet with our technical team for skills assessment.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="col-md-3">
                    <div class="text-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3" style="width: 70px; height: 70px;">
                            <h3 class="mb-0">4</h3>
                        </div>
                        <h4>Offer</h4>
                        <p>Successful candidates receive an offer to join our team.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-5 bg-primary text-white">
        <div class="container py-5 text-center">
            <h2 class="display-5 fw-bold mb-4">Ready to Join Our Team?</h2>
            <p class="lead mb-5">We're always looking for passionate, talented individuals to join our growing team.</p>
            <a href="#openings" class="btn btn-light btn-lg px-4 me-3">View Openings</a>
            <a href="#" class="btn btn-outline-light btn-lg px-4">Employee Referral</a>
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