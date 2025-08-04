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

                <div class="d-flex justify-content-center align-items-center">
                    <div class="card shadow-sm p-4" style="max-width: 500px; width: 100%;">
                        <h4 class="mb-4 text-center text-primary">Change Email</h4>
                        <form action="process-email.php" method="POST">
                            <div class="mb-3">
                                <label for="current_password" class="form-label">New Email</label>
                                <input type="hidden" name="userid" value="<?php echo $_SESSION['userid']; ?>">
                                <input type="email" value="<?php echo $userEmail; ?>" class="form-control form-control-lg" id="new_email" name="email" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" name="update" class="btn btn-primary btn-lg">Update Email</button>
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