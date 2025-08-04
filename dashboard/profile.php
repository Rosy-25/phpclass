<?php require './head.php' ?>

<body>

    <div id="wrapper">
        <?php require './sidebar.php' ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Navbar -->
            <?php include './navbar.php' ?>

            <!-- Main Content -->
            <div class="container-fluid p-4">
                <div class="d-flex justify-content-center align-items-center">
                    <div class="card shadow-sm p-4" style="max-width: 500px; width: 100%; font-weight: 900;">
                        <h4 class="mb-4 text-center text-primary">Update your profile</h4>
                        <?php if (isset($_SESSION['errors'])): ?>
                            <div class="alert alert-danger">
                                <ul>
                                    <?php foreach ($_SESSION['errors'] as $error): ?>
                                        <li><?= htmlspecialchars($error) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php unset($_SESSION['errors']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success" style="font-weight: 800;">
                                <?= htmlspecialchars($_SESSION['success']) ?>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <form action="process-update-profile.php" method="POST">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">Full Name</label>
                                <input type="hidden" name="userid" value="<?php echo $userId; ?>">
                                <input type="text" value="<?php echo $userFullName; ?>" class="form-control form-control-lg" name="name" placeholder="Enter your full name">
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email Address</label>
                                <input type="email" value="<?php echo $userEmail; ?>" class="form-control form-control-lg" name="email" placeholder="Enter your email address">
                            </div>

                            <div class="mb-4">
                                <label for="phone Number" class="form-label">Phone Number</label>
                                <input type="tel" value="<?php echo $userNumber; ?>" class="form-control form-control-lg" id="phone Number" name="number" placeholder="08187828357">
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="update-profile" class="btn btn-primary btn-lg">Update Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <style>
                .card {
                    border-radius: 16px;
                    border: none;
                }
            </style>


            <?php include './footer.php' ?>
        </div>
    </div>

    <!-- Overlay for small screens -->
    <div id="overlay" class="hidden"></div>

    <script src="./script.js"></script>

</body>

</html>