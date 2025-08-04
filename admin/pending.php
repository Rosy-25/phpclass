<?php require './head.php' ?>

<body>
    <!----- sidebar ---->
    <?php require './sidebar.php' ?>

    <!-- Page Content -->
    <div id="content">
        <!-- Top Navigation -->
        <?php require 'navbar.php' ?>

        <!-- Main Content -->
        <div class="container-fluid " style="margin-top: 30px;">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Pending User Management</h6>
                    <button class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Add User</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <?php
                            $query = "SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC";
                            $stmt = $db->prepare($query);

                            // No bind_param needed since there are no placeholders
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>
                            

                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['name'] ?? 'NUll'; ?></td>
                                            <td><?php echo $row['email'] ?? ''; ?></td>
                                            <td>
                                                <span class="badge badge-pending">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['created_at']; ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-edit action-btn"><i class="fas fa-edit"></i></button>
                                                <button class="btn btn-sm btn-suspend action-btn"><i class="fas fa-pause"></i></button>
                                                <button class="btn btn-sm btn-ban action-btn"><i class="fas fa-ban"></i></button>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center alert alert-danger" role="alert" style="font-size: 20px; font-weight: bold; padding: 10px;">No pending users found</td>
                                    </tr>
                                <?php endif; ?>

                                <?php $stmt->close(); ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>



    </div>
    <?php require './footer.php' ?>
    <!-- Footer -->

    <?php require './script.php' ?>
</body>

</html>