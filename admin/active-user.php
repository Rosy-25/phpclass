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
                    <h6 class="m-0 font-weight-bold text-primary">Active User Management</h6>
                    <button class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i> Add User</button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <?php
                            $query = "SELECT * FROM users WHERE status = 'active' ORDER BY created_at DESC";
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
                                                <span class="badge badge-active">
                                                    <?php echo $row['status']; ?>
                                                </span>
                                            </td>
                                            <td><?php echo $row['created_at']; ?></td>

                                            <td>
                                                <!-- Edit -->
                                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editModal"
                                                    data-id="<?php echo $row['userid']; ?>"
                                                    data-name="<?php echo $row['name']; ?>"
                                                    data-email="<?php echo $row['email']; ?>">Edit</button>

                                                <!-- Suspend -->
                                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#suspendModal"
                                                    data-id="<?php echo $row['userid']; ?>">Suspend</button>

                                                <!-- Delete -->
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                    data-id="<?php echo $row['userid']; ?>">Delete</button>
                                            </td>

                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center alert alert-danger" role="alert" style="font-size: 20px; font-weight: bold; padding: 10px;">No active users found</td>
                                    </tr>
                                <?php endif; ?>

                                <?php $stmt->close(); ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
        <!-- edit modal -->
        <div class="modal fade" id="editModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="edit_user.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="userid" id="editUserId">
                        <div class="mb-2">
                            <label>Name:</label>
                            <input type="text" name="name" id="editUserName" class="form-control">
                        </div>
                        <div class="mb-2">
                            <label>Email:</label>
                            <input type="email" name="email" id="editUserEmail" class="form-control">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="update_user" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- suspened useer modal -->
        <div class="modal fade" id="suspendModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="edit_user.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Suspend User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to suspend this user?
                        <input type="hidden" name="userid" id="suspendUserId">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="suspend_user" class="btn btn-warning">Yes, Suspend</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- delete user modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="edit_user.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete User</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this user?
                        <input type="hidden" name="userid" id="deleteUserId">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="delete_user" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                const editModal = document.getElementById('editModal');
                editModal.addEventListener('show.bs.modal', function(event) {
                    const button = event.relatedTarget;
                    document.getElementById('editUserId').value = button.getAttribute('data-id');
                    document.getElementById('editUserName').value = button.getAttribute('data-name');
                    document.getElementById('editUserEmail').value = button.getAttribute('data-email');
                });

                const suspendModal = document.getElementById('suspendModal');
                suspendModal.addEventListener('show.bs.modal', function(event) {
                    document.getElementById('suspendUserId').value = event.relatedTarget.getAttribute('data-id');
                });

                const deleteModal = document.getElementById('deleteModal');
                deleteModal.addEventListener('show.bs.modal', function(event) {
                    document.getElementById('deleteUserId').value = event.relatedTarget.getAttribute('data-id');
                });
            });
        </script>






    </div>
    <?php require './footer.php' ?>
    <!-- Footer -->

    <?php require './script.php' ?>
</body>

</html>