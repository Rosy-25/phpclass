<?php require './head.php' ?>
<!-- Font Awesome CSS (for icons) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
  integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
  crossorigin="anonymous" referrerpolicy="no-referrer" />

<body>

  <div id="wrapper">
    <?php require './sidebar.php' ?>

    <!-- Page Content -->
    <div id="page-content-wrapper">
      <!-- Navbar -->
      <?php include './navbar.php' ?>


      <!-- Main Content -->
      <div class="container-fluid p-4">
        <?php if (isset($_SESSION['success'])) : ?>
          <div class="alert alert-success" style="font-weight: 800;">
            <li><?= $_SESSION['success'] ?></li>
          </div>
          <?php unset($_SESSION['success']); ?>
        <?php endif; ?>
        <h2>User Information</h2>


        <div class="card mt-4 shadow-sm border-0 rounded-4" style="max-width: 100%; margin: auto;">
          <div class="card-body p-4">
            <div class="row align-items-center">
              <!-- Left Column - User Info -->
              <div class="col-md-7 pe-md-4">
                <?php if (isset($error)): ?>
                  <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php else: ?>
                  <div class="user-info-container" style="display: flex; flex-direction: column; gap: 16px;">
                    <h3 class="mb-3" style="color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 8px;">
                      <i class="fas fa-id-card me-2"></i>Profile Details
                    </h3>

                    <!-- Name -->
                    <div class="d-flex align-items-center">
                      <div class="icon-container me-3" style="width: 36px; height: 36px; background-color: #e8f4fc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user" style="font-size: 1rem; color: #3498db;"></i>
                      </div>
                      <div>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">Full Name</p>
                        <p class="mb-0" style="font-size: 1.1rem; font-weight: 500;"><?php echo $userFullName; ?></p>
                      </div>
                    </div>

                    <!-- Email -->
                    <div class="d-flex align-items-center">
                      <div class="icon-container me-3" style="width: 36px; height: 36px; background-color: #e8f4fc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-envelope" style="font-size: 1rem; color: #3498db;"></i>
                      </div>
                      <div>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">Email</p>
                        <p class="mb-0" style="font-size: 1.1rem; font-weight: 500;"><?php echo $userEmail; ?></p>
                      </div>
                    </div>

                    <!-- Phone -->
                    <div class="d-flex align-items-center">
                      <div class="icon-container me-3" style="width: 36px; height: 36px; background-color: #e8f4fc; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-phone" style="font-size: 1rem; color: #3498db;"></i>
                      </div>
                      <div>
                        <p class="mb-0 text-muted" style="font-size: 0.9rem;">Phone</p>
                        <p class="mb-0" style="font-size: 1.1rem; font-weight: 500;"><?php echo $userNumber; ?></p>
                      </div>
                    </div>

                    <!-- Update Button -->
                    <div class="mt-4 pt-2">
                      <a href="./profile.php" class="btn btn-primary px-4 py-2" style="border-radius: 30px; font-weight: 500;">
                        <i class="fas fa-user-edit me-2"></i> Update Profile
                      </a>
                    </div>
                  </div>
                <?php endif; ?>
              </div>

              <!-- Right Column - Profile Image -->
              <div class="col-md-5 text-center">
                <?php if (!empty($row['image']) && file_exists("uploads/" . $row['image'])): ?>
                  <img src="uploads/<?php echo $row['image']; ?>"
                    alt="Profile Image"
                    class="img-fluid rounded-circle shadow"
                    style="width: 300px; height: 300px; object-fit: cover; border: 5px solid #e8f4fc; box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);">
                <?php else: ?>
                  <img src="default-avatar.png"
                    alt="Default Image"
                    class="img-fluid rounded-circle shadow"
                    style="width: 200px; height: 200px; object-fit: cover; border: 5px solid #e8f4fc; opacity: 0.8; box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);">
                <?php endif; ?>

                <div class="mt-3">
                  <h4 style="color: #2c3e50;"><?php echo $userFullName; ?></h4>
                  <p class="text-muted mb-0" style="font-size: 0.9rem;">Member Since: <?php echo date('Y'); ?></p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

      <?php include './footer.php' ?>
    </div>
  </div>

  <!-- Overlay for small screens -->
  <div id="overlay" class="hidden"></div>

  <script src="./script.js"></script>

</body>

</html>