<?php require './head.php' ?>
<style>
    :root {
        --sidebar-width: 250px;
        --primary-color: #4e73df;
        --sidebar-bg: #2c3e50;
        --sidebar-active: #34495e;
    }

    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #f8f9fc;
        overflow-x: hidden;
    }


    /* Dashboard Cards */
    .dashboard-card {
        border: none;
        border-radius: 0.35rem;
        box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        transition: transform 0.3s;
        height: 100%;
        /* max-height: 140px !important; */
    }

    .dashboard-card:hover {
        transform: translateY(-5px);
    }

    .card-icon {
        font-size: 2rem;
        opacity: 0.3;
        position: absolute;
        right: 20px;
        top: 20px;
    }

    .card-active {
        border-left: 4px solid #1cc88a;
    }

    .card-pending {
        border-left: 4px solid #f6c23e;
    }

    .card-suspended {
        border-left: 4px solid #e74a3b;
    }

    .card-banned {
        border-left: 4px solid #5a5c69;
    }

    .card-profile {
        border-left: 4px solid #36b9cc;
    }

    .card-password {
        border-left: 4px solid #858796;
    }

    .card-logout {
        border-left: 4px solid #4e73df;
    }

    .card-title {
        font-size: 0.9rem;
        font-weight: 600;
        text-transform: uppercase;
        color: #5a5c69;
    }

    .card-value {
        font-size: 1.5rem;
        font-weight: 700;
        color: #5a5c69;
    }

    .card-link {
        color: #4e73df;
        text-decoration: none;
        font-size: 0.8rem;
        font-weight: 600;
    }

    .card-link:hover {
        color: #224abe;
        text-decoration: underline;
    }

    /* Profile Card */
    .profile-card {
        position: relative;
    }

    .profile-img {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 5px solid #fff;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin: -60px auto 20px;
        display: block;
    }

    .profile-name {
        font-size: 1.5rem;
        font-weight: 700;
        text-align: center;
        margin-bottom: 5px;
    }

    .profile-role {
        color: #858796;
        text-align: center;
        margin-bottom: 20px;
    }

    .profile-stats {
        display: flex;
        justify-content: space-around;
        text-align: center;
        margin: 20px 0;
    }

    .stat-item {
        padding: 0 10px;
    }

    .stat-value {
        font-weight: 700;
        font-size: 1.2rem;
    }

    .stat-label {
        color: #858796;
        font-size: 0.8rem;
    }

    /* Action Cards */
    .action-card {
        cursor: pointer;
        transition: all 0.3s;
    }

    .action-card:hover {
        box-shadow: 0 0.5rem 1.5rem 0 rgba(58, 59, 69, 0.2);
    }

    .action-icon {
        font-size: 2rem;
        margin-bottom: 15px;
        color: #4e73df;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .profile-stats {
            flex-direction: column;
        }

        .stat-item {
            margin-bottom: 15px;
        }

        .card-value {
            font-size: 1.2rem;
        }
    }
</style>

<body>
    <!-- Sidebar and top navigation -->
    <?php require './sidebar.php' ?>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navigation-->
        <?php require 'navbar.php' ?>

        <!-- Main Content -->
        <div class="container-fluid" style="margin-top: 30px;">
            <?php if (isset($_SESSION['success'])) : ?>
                <div class="alert alert-success" style="font-weight: 800;">
                    <li><?= $_SESSION['success'] ?></li>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
            </div>

            <!-- User Status Cards -->
            <div class="row mb-4">
                <!-- Active Users Card -->
                <div class="col-md-4 col-md- mb-4" onclick="window.location.href='./active-user.php'">
                    <div class="card dashboard-card card-active h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="card-title">Active Users</div>
                                    <?php
                                   
                                    $query = "SELECT COUNT(*) as count FROM users WHERE status = 'active'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    $activeCount = $row['count'] ?? 0; // Default to 0 if no result
                                    ?>
                                    <div class="card-value mb-1"><?php echo $activeCount; ?></div>
                                    <a href="#" class="card-link">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-check card-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pending Users Card -->
                <div class="col-md-4 mb-4" onclick="window.location.href='./pending.php'">
                    <div class="card dashboard-card card-pending h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="card-title">Pending Users</div>
                                    <?php
                                   
                                    $query = "SELECT COUNT(*) as count FROM users WHERE status = 'pending'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    $pendingCount = $row['count'] ?? 0; // Default to 0 if no result
                                    ?>
                                    <div class="card-value mb-1"><?php echo $pendingCount; ?></div>
                                    <a href="#" class="card-link">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-clock card-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Suspended Users Card -->
                <div class="col-md-4 mb-4" onclick="window.location.href='./supended.php'">
                    <div class="card dashboard-card card-suspended h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="card-title">Suspended Users</div>
                                    <?php
                                   
                                    $query = "SELECT COUNT(*) as count FROM users WHERE status = 'supended'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    $supenedCount = $row['count'] ?? 0; // Default to 0 if no result
                                    ?>
                                    <div class="card-value mb-1"><?php echo $supenedCount; ?></div>
                                    <a href="#" class="card-link">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-slash card-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Banned Users Card -->
                <div class="col-md-4 mb-4" onclick="window.location.href='./banned.php'">
                    <div class="card dashboard-card card-banned h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="card-title">Banned Users</div>
                                    <?php
                                   
                                    $query = "SELECT COUNT(*) as count FROM users WHERE status = 'banned'";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    $bannedCount = $row['count'] ?? 0; // Default to 0 if no result
                                    ?>
                                    <div class="card-value mb-1"><?php echo $bannedCount; ?></div>
                                    <a href="#" class="card-link">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-times card-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- </div> -->


                <!-- manage message Card -->
                <div class="col-md-4 mb-4" onclick="window.location.href='./manage-messages.php'">
                    <div class="card dashboard-card card-suspended h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="card-title">Manage Messages</div>
                                    <?php
                                   
                                    $query = "SELECT COUNT(*) as count FROM contact_db";
                                    $stmt = $db->prepare($query);
                                    $stmt->execute();
                                    $result = $stmt->get_result();
                                    $row = $result->fetch_assoc();
                                    $messageCount = $row['count'] ?? 0; // Default to 0 if no result
                                    ?>
                                    <div class="card-value mb-1"><?php echo $messageCount; ?></div>
                                    <a href="#" class="card-link">View Details <i class="fas fa-arrow-right"></i></a>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-user-slash card-icon"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>



                <!-- Change Password Card -->
                <div class="col-md-4 mb-4">
                    <div class="card action-card card-password h-100">
                        <div class="card-body text-center p-4">
                            <div class="action-icon">
                                <i class="fas fa-key"></i>
                            </div>
                            <h5 class="card-title">Change Password</h5>
                            <p class="card-text small text-muted mb-4">
                                Update your account password for security purposes
                            </p>
                            <button class="btn btn-outline-primary">
                                Change Password
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Logout Card -->
                <div class="col-md-4 mb-4" onclick="window.location.href='logout.php'">
                    <div class="card action-card card-logout h-100">
                        <div class="card-body text-center p-4">
                            <div class="action-icon">
                                <i class="fas fa-sign-out-alt"></i>
                            </div>
                            <h5 class="card-title">Logout</h5>
                            <p class="card-text small text-muted mb-4">
                                Securely logout from your admin session
                            </p>
                            <button class="btn btn-outline-danger">
                                Logout Now
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Footer from previous example... -->
    <?php require './footer.php' ?>

    <?php require './script.php' ?>
</body>

</html>