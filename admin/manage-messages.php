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
                    <h6 class="m-0 font-weight-bold text-primary">Manage Message</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <?php
                            $query = "SELECT * FROM contact_db ORDER BY created_at DESC";
                            $stmt = $db->prepare($query);

                            // No bind_param needed since there are no placeholders
                            $stmt->execute();
                            $result = $stmt->get_result();
                            ?>

                            <thead>
                                <tr>
                                    <th>FirstName</th>
                                    <th>lastName</th>
                                    <th>Email</th>
                                    <th>Phone Number</th>
                                    <th>Subjec</th>
                                    <th>message</th>
                                    <th>sent At</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php if ($result->num_rows > 0): ?>
                                    <?php while ($row = $result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $row['firstName'] ?? 'NUll'; ?></td>
                                            <td><?php echo $row['lastName'] ?? ''; ?></td>
                                            <td><?php echo $row['email'] ?? ''; ?></td>
                                            <td><?php echo $row['phoneNumber'] ?? ''; ?></td>
                                            <td><?php echo $row['subject'] ?? ''; ?></td>
                                            <td class="text-break" style="max-width: 300px; word-break: break-word; white-space: pre-line;">
                                                <?php echo html_entity_decode($row['message'] ?? ''); ?>
                                            </td>
                                            <td><?php echo $row['created_at']; ?></td>

                                            <td>
                                                <!-- Delete -->
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal"
                                                    data-id="<?php echo $row['userid']; ?>">Delete</button>
                                            </td>

                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center alert alert-danger" role="alert" style="font-size: 20px; font-weight: bold; padding: 10px;">opp! no messages found yet</td>
                                    </tr>
                                <?php endif; ?>

                                <?php $stmt->close(); ?>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>

        <!-- delete user modal -->
        <div class="modal fade" id="deleteModal" tabindex="-1">
            <div class="modal-dialog">
                <form action="delete-message.php" method="POST" class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Delete Message</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        Are you sure you want to delete this Message?
                        <input type="hidden" name="userid" id="deleteUserId">
                    </div>
                    <div class="modal-footer">
                        <button type="submit" name="delete_message" class="btn btn-danger">Yes, Delete</button>
                    </div>
                </form>
            </div>
        </div>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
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