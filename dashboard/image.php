<?php require './head.php' ?>

<body>
    <style>
        .upload-container {
            background: #fff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 300px;
        }

        .upload-container h2 {
            margin-bottom: 20px;
        }

        input[type="file"] {
            display: block;
            margin: 0 auto 15px auto;
        }

        #preview {
            max-width: 100%;
            border: 2px dashed #ccc;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
        }

        button {
            padding: 10px 20px;
            background: #3498db;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: 0.3s ease;
        }

        button:hover {
            background: #2980b9;
        }
    </style>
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
                                <li><?= ($error) ?></li>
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
                <div class="upload-container">
                    <h2>Upload Image</h2>
                    <form action="upload.php" method="POST" enctype="multipart/form-data">
                        <input type="file" name="image" id="imageInput" required>
                        <input type="hidden" name="userId" value="<?= $row['userid'];  ?>">
                        <img id="preview" src="#" alt="Image Preview">
                        <button type="submit" name="submit">Upload</button>
                    </form>
                </div>

                <script>
                    document.getElementById("imageInput").addEventListener("change", function() {
                        const file = this.files[0];
                        if (file) {
                            const preview = document.getElementById("preview");
                            preview.src = URL.createObjectURL(file);
                            preview.style.display = "block";
                        }
                    });
                </script>
            </div>



            <?php include './footer.php' ?>
        </div>
    </div>

    <!-- Overlay for small screens -->
    <div id="overlay" class="hidden"></div>

    <script src="./script.js"></script>

</body>

</html>