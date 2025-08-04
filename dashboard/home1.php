<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Appexcon Assets Management</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
  <!-- AOS Animation Library -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css" />

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
    }

    .hero {
      background: linear-gradient(to right, #0d6efd, #0a58ca);
      color: white;
      padding: 100px 0;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
    }

    .features .icon {
      font-size: 40px;
      color: #0d6efd;
    }

    footer {
      background-color: #f8f9fa;
      padding: 20px 0;
      text-align: center;
      border-top: 1px solid #dee2e6;
    }
  </style>
</head>
<body>

  <!-- Header -->
  <nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold text-primary" href="#">Appexcon</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
        <ul class="navbar-nav gap-2">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#features">Features</a></li>
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="btn btn-primary btn-sm" href="login.php">Login</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero text-center">
    <div class="container" data-aos="fade-up">
      <h1>Welcome to Appexcon</h1>
      <p class="lead mt-3">Your trusted partner in secure digital asset and investment management.</p>
      <a href="register.php" class="btn btn-light btn-lg mt-4">Get Started</a>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features py-5" id="features">
    <div class="container">
      <div class="text-center mb-5" data-aos="fade-up">
        <h2 class="fw-bold">Our Features</h2>
        <p class="text-muted">Explore the powerful features that make Appexcon stand out.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="100">
          <div class="icon mb-3"><i class="bi bi-shield-lock"></i></div>
          <h5>Secure Platform</h5>
          <p>We ensure your data and investments are protected with top-tier security systems.</p>
        </div>
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="200">
          <div class="icon mb-3"><i class="bi bi-graph-up-arrow"></i></div>
          <h5>Smart Investments</h5>
          <p>Our AI-driven analysis helps optimize your profits with minimal risk.</p>
        </div>
        <div class="col-md-4 text-center" data-aos="fade-up" data-aos-delay="300">
          <div class="icon mb-3"><i class="bi bi-headset"></i></div>
          <h5>24/7 Support</h5>
          <p>Our expert support team is available around the clock to assist you.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section id="about" class="py-5 bg-light">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-md-6 mb-4 mb-md-0" data-aos="zoom-in-right">
          <img src="https://via.placeholder.com/500x300" class="img-fluid rounded shadow" alt="About Image">
        </div>
        <div class="col-md-6" data-aos="fade-left">
          <h3>About Appexcon</h3>
          <p>Appexcon Assets Management is a cutting-edge digital platform designed to help individuals and organizations grow wealth through safe and reliable investment methods. We believe in transparency, technology, and trust.</p>
          <ul class="list-unstyled">
            <li>✔ Flexible investment plans</li>
            <li>✔ Instant withdrawals</li>
            <li>✔ Easy-to-use dashboard</li>
            <li>✔ Verified trader network</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Call to Action -->
  <section class="py-5 text-center">
    <div class="container" data-aos="zoom-in">
      <h2 class="fw-bold">Join Thousands of Happy Investors Today</h2>
      <p class="text-muted">Start investing in a smarter future with Appexcon.</p>
      <a href="register.php" class="btn btn-primary btn-lg">Create Account</a>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <div class="container">
      <p class="mb-0">&copy; <span id="year"></span> Appexcon Assets Management. All rights reserved.</p>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- AOS Animation JS -->
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 1000,
      once: true
    });
    document.getElementById("year").textContent = new Date().getFullYear();
  </script>

</body>
</html>
