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
                <div class="card shadow-sm p-4" style="max-width: 500px; width: 100%;">
                    <h4 class="mb-4 text-center text-primary">Change Password</h4>



                    <form action="process-change-password.php" method="POST">
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control form-control-lg" id="current_password" name="current_password" required>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">New Password</label>
                            <input type="password" class="form-control form-control-lg" id="new_password" name="new_password" required minlength="6">
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm New Password</label>
                            <input type="password" class="form-control form-control-lg" id="confirm_password" name="confirm_password" required minlength="6">
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">Update Password</button>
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