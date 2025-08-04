<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | BrandName</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css for animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        /* Custom styles */
        .contact-hero {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://source.unsplash.com/random/1600x900/?contact');
            background-size: cover;
            background-position: center;
            color: white;
            padding: 100px 0;
            margin-bottom: 50px;
        }
        
        .contact-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .contact-icon {
            font-size: 2rem;
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }
        
        .contact-form {
            background-color: #f8f9fa;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }
        
        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
        }
        
        .btn-submit {
            background-color: #0d6efd;
            color: white;
            padding: 10px 25px;
            border: none;
            transition: all 0.3s ease;
        }
        
        .btn-submit:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
        }
        
        .map-container {
            overflow: hidden;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .map-container:hover {
            transform: scale(1.02);
        }
        
        /* Animation delays */
        .animate-delay-1 {
            animation-delay: 0.2s;
        }
        
        .animate-delay-2 {
            animation-delay: 0.4s;
        }
        
        .animate-delay-3 {
            animation-delay: 0.6s;
        }
        
        /* Keyframe animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .fade-in-up {
            animation: fadeInUp 0.8s ease forwards;
        }
        
        /* Pulse animation for submit button */
        @keyframes pulse {
            0% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
            100% {
                transform: scale(1);
            }
        }
        
        .btn-pulse:hover {
            animation: pulse 1s infinite;
        }
    </style>
</head>
<body>
    <!-- Header/Navbar (Same as homepage) -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="fas fa-rocket me-2"></i>BrandName
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.html">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Pricing</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            Products
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">Product 1</a></li>
                            <li><a class="dropdown-item" href="#">Product 2</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="#">All Products</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="contact.html">Contact</a>
                    </li>
                </ul>
                <div class="ms-3">
                    <a href="#" class="btn btn-outline-light me-2">Login</a>
                    <a href="#" class="btn btn-primary">Sign Up</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="contact-hero text-center animate__animated animate__fadeIn">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4 animate__animated animate__fadeInDown">Get In Touch</h1>
            <p class="lead mb-5 animate__animated animate__fadeInUp animate-delay-1">We'd love to hear from you! Reach out to our team for any questions or inquiries.</p>
            <div class="d-flex justify-content-center animate__animated animate__fadeInUp animate-delay-2">
                <a href="#contact-form" class="btn btn-primary btn-lg px-4 me-3">
                    <i class="fas fa-paper-plane me-2"></i>Send Message
                </a>
                <a href="#contact-info" class="btn btn-outline-light btn-lg px-4">
                    <i class="fas fa-phone me-2"></i>Contact Info
                </a>
            </div>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section id="contact-info" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold animate__animated animate__fadeIn">How Can We Help?</h2>
                <p class="lead text-muted animate__animated animate__fadeIn animate-delay-1">Choose your preferred method of contact</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="contact-card card h-100 text-center p-4 animate__animated animate__fadeInUp animate-delay-1 fade-in-up">
                        <div class="contact-icon bg-primary bg-opacity-10 text-primary mx-auto">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Visit Us</h4>
                        <p class="text-muted">123 Business Ave, Suite 456<br>New York, NY 10001</p>
                        <a href="#" class="btn btn-outline-primary mt-auto">Get Directions</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-card card h-100 text-center p-4 animate__animated animate__fadeInUp animate-delay-2 fade-in-up">
                        <div class="contact-icon bg-success bg-opacity-10 text-success mx-auto">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <h4>Call Us</h4>
                        <p class="text-muted">+1 (555) 123-4567<br>Mon-Fri: 9AM - 5PM</p>
                        <a href="tel:+15551234567" class="btn btn-outline-success mt-auto">Call Now</a>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="contact-card card h-100 text-center p-4 animate__animated animate__fadeInUp animate-delay-3 fade-in-up">
                        <div class="contact-icon bg-info bg-opacity-10 text-info mx-auto">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email Us</h4>
                        <p class="text-muted">info@brandname.com<br>support@brandname.com</p>
                        <a href="mailto:info@brandname.com" class="btn btn-outline-info mt-auto">Send Email</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form and Map Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6">
                    <div id="contact-form" class="contact-form animate__animated animate__fadeInLeft">
                        <h3 class="fw-bold mb-4">Send Us a Message</h3>
                        <form>
                            <div class="mb-3">
                                <label for="name" class="form-label">Your Name</label>
                                <input type="text" class="form-control form-control-lg" id="name" placeholder="John Doe" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" class="form-control form-control-lg" id="email" placeholder="john@example.com" required>
                            </div>
                            <div class="mb-3">
                                <label for="phone" class="form-label">Phone Number</label>
                                <input type="tel" class="form-control form-control-lg" id="phone" placeholder="+1 (555) 123-4567">
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <select class="form-select form-select-lg" id="subject">
                                    <option selected>Select a subject</option>
                                    <option>General Inquiry</option>
                                    <option>Support</option>
                                    <option>Sales</option>
                                    <option>Feedback</option>
                                </select>
                            </div>
                            <div class="mb-4">
                                <label for="message" class="form-label">Your Message</label>
                                <textarea class="form-control form-control-lg" id="message" rows="5" placeholder="Type your message here..." required></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg btn-submit btn-pulse">
                                <i class="fas fa-paper-plane me-2"></i>Send Message
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="map-container animate__animated animate__fadeInRight">
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.215573291234!2d-73.98784492423901!3d40.74844097138958!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c259a9b3117469%3A0xd134e199a405a163!2sEmpire%20State%20Building!5e0!3m2!1sen!2sus!4v1689876422539!5m2!1sen!2sus" 
                                width="100%" height="500" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold animate__animated animate__fadeIn">Frequently Asked Questions</h2>
                <p class="lead text-muted animate__animated animate__fadeIn animate-delay-1">Find answers to common questions</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3 border-0 shadow-sm animate__animated animate__fadeInUp animate-delay-1">
                            <h3 class="accordion-header" id="headingOne">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne">
                                    How quickly can I expect a response to my inquiry?
                                </button>
                            </h3>
                            <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    We typically respond to all inquiries within 24 hours during business days. For urgent matters, please call our support line for immediate assistance.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border-0 shadow-sm animate__animated animate__fadeInUp animate-delay-2">
                            <h3 class="accordion-header" id="headingTwo">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo">
                                    What are your business hours?
                                </button>
                            </h3>
                            <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our standard business hours are Monday through Friday, 9:00 AM to 5:00 PM EST. Our support team is available 24/7 for critical issues.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border-0 shadow-sm animate__animated animate__fadeInUp animate-delay-3">
                            <h3 class="accordion-header" id="headingThree">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree">
                                    Do you offer support for your products?
                                </button>
                            </h3>
                            <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we offer comprehensive support for all our products. Support options include email, phone, and live chat during business hours. Premium support packages are also available.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item mb-3 border-0 shadow-sm animate__animated animate__fadeInUp">
                            <h3 class="accordion-header" id="headingFour">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour">
                                    Can I schedule a meeting with your team?
                                </button>
                            </h3>
                            <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Absolutely! You can schedule a meeting with our team by calling our office or using the online scheduling tool on our website. We offer both in-person and virtual meeting options.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer (Same as homepage) -->
    <footer class="bg-dark text-white pt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="text-white mb-4"><i class="fas fa-rocket me-2"></i>BrandName</h5>
                    <p>Innovative solutions for your business growth. We provide the best services to help you succeed in the digital world.</p>
                    <div class="social-icons mt-4">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-4">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="index.html" class="text-white text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Services</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Pricing</a></li>
                        <li><a href="contact.html" class="text-white text-decoration-none">Contact</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-6">
                    <h5 class="text-white mb-4">Services</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Web Design</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Development</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">Marketing</a></li>
                        <li class="mb-2"><a href="#" class="text-white text-decoration-none">SEO</a></li>
                        <li><a href="#" class="text-white text-decoration-none">Support</a></li>
                    </ul>
                </div>
                <div class="col-lg-4">
                    <h5 class="text-white mb-4">Contact Us</h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <i class="fas fa-map-marker-alt me-2"></i> 123 Business Ave, Suite 456, New York, NY 10001
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-phone me-2"></i> +1 (555) 123-4567
                        </li>
                        <li class="mb-3">
                            <i class="fas fa-envelope me-2"></i> info@brandname.com
                        </li>
                        <li>
                            <i class="fas fa-clock me-2"></i> Mon-Fri: 9AM - 5PM
                        </li>
                    </ul>
                </div>
            </div>
            <hr class="my-4 bg-light">
            <div class="row">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0">&copy; 2023 BrandName. All rights reserved.</p>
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

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS for animations -->
    <script>
        // Add animation classes when elements come into view
        document.addEventListener('DOMContentLoaded', function() {
            // Animate elements on scroll
            const animateOnScroll = function() {
                const elements = document.querySelectorAll('.fade-in-up');
                
                elements.forEach(element => {
                    const elementPosition = element.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    
                    if (elementPosition < windowHeight - 100) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            };
            
            // Run once on page load
            animateOnScroll();
            
            // Run on scroll
            window.addEventListener('scroll', animateOnScroll);
            
            // Form submission animation
            const contactForm = document.querySelector('#contact-form form');
            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    e.preventDefault();
                    
                    // Add submission animation
                    const submitBtn = this.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Sending...';
                    submitBtn.disabled = true;
                    
                    // Simulate form submission
                    setTimeout(() => {
                        submitBtn.innerHTML = '<i class="fas fa-check me-2"></i>Message Sent!';
                        submitBtn.classList.remove('btn-primary');
                        submitBtn.classList.add('btn-success');
                        
                        // Show success message
                        const successAlert = document.createElement('div');
                        successAlert.className = 'alert alert-success mt-3 animate__animated animate__fadeIn';
                        successAlert.innerHTML = 'Thank you! Your message has been sent successfully. We will get back to you soon.';
                        this.appendChild(successAlert);
                        
                        // Reset form after 5 seconds
                        setTimeout(() => {
                            this.reset();
                            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Send Message';
                            submitBtn.classList.remove('btn-success');
                            submitBtn.classList.add('btn-primary');
                            submitBtn.disabled = false;
                            successAlert.remove();
                        }, 5000);
                    }, 2000);
                });
            }
        });
    </script>
</body>
</html>