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
            <?php if (isset($_SESSION['success'])) : ?>
                <div class="alert alert-success" style="font-weight: 800;">
                    <li><?= $_SESSION['success'] ?></li>
                </div>
                <?php unset($_SESSION['success']); ?>
            <?php endif; ?>
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Banned User Management</h6>
                    <button class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Add User</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <?php
                            $query = "SELECT * FROM users WHERE status = 'banned' ORDER BY created_at DESC";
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
                                                <span class="badge badge-success" style="background-color: red;">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['created_at']; ?></td>

                                            <td>
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#unbanModal" data-id="<?php echo $row['userid']; ?>">
                                                    <i class="fas fa-ban"></i> Unban
                                                </button>

                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center alert alert-danger" role="alert" style="font-size: 20px; font-weight: bold; padding: 10px;">No banned users found</td>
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
    <!-- Ban Confirmation Modal -->
    <div class="modal fade" id="unbanModal" tabindex="-1">
        <div class="modal-dialog">
            <form action="ban_user.php" method="POST" class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">UnBan User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Are you sure you want to Unban this user?
                    <input type="hidden" name="userid" id="unbanUserId">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="unban_user" class="btn btn-danger">Yes, UnBan</button>
                </div>
            </form>
        </div>
    </div>
    <script>
        // Ban Modal
        document.addEventListener('DOMContentLoaded', function() {
            var unbanModal = document.getElementById('unbanModal');
            if (unbanModal) {
                unbanModal.addEventListener('show.bs.modal', function(event) {
                    var button = event.relatedTarget;
                    var userId = button.getAttribute('data-id');
                    document.getElementById('unbanUserId').value = userId;
                });
            }
        });
    </script>
    <?php require './footer.php' ?>
    <!-- Footer -->

    <?php require './script.php' ?>
</body>

</html>