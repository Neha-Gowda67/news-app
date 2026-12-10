


<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add/Edit Article - TechNews</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navigation Bar -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="edit1.php">
            TechNews Admin
        </a>

        <div>
            <a class="text-white text-decoration-none me-3"
               href="edit1.php">Articles</a>

            <a class="text-white text-decoration-none me-3"
               href="home1.php">Users</a>

            <a class="text-white text-decoration-none"
               href="login1.php">Logout</a>
        </div>

    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4 mb-5">

    <div class="row justify-content-center">
        <div class="col-md-9 col-lg-8">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">
                    <h3 class="mb-0">Add/Edit Article</h3>
                </div>

                <div class="card-body p-4">

                    <!-- Article Form -->
                    <form action="edit1.php" method="POST"
                          enctype="multipart/form-data">

                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label">Title</label>

                            <input type="text"
                                   class="form-control"
                                   name="title"
                                   placeholder="Enter article title"
                                   required>
                        </div>

                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label">Category</label>

                            <select class="form-select"
                                    name="category" required>

                                <option value="">Select category</option>
                                <option value="Technology">Technology</option>
                                <option value="Gadgets">Gadgets</option>
                                <option value="AI">AI</option>

                            </select>
                        </div>

                        <!-- Content -->
                        <div class="mb-3">
                            <label class="form-label">Content</label>

                            <textarea class="form-control"
                                      name="content"
                                      rows="6"
                                      placeholder="Enter full article content"
                                      required></textarea>
                        </div>

                        <!-- Upload Image -->
                        <div class="mb-3">
                            <label class="form-label">Upload Image</label>

                            <input type="file"
                                   class="form-control"
                                   name="image"
                                   accept="image/*">
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label class="form-label">Status</label>

                            <select class="form-select" name="status">
                                <option value="Draft">Draft</option>
                                <option value="Published">Published</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <button type="submit" class="btn btn-success">
                            Save Article
                        </button>

                        <a href="home1.php"
                           class="btn btn-secondary ms-2">
                            Cancel
                        </a>

                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3">
    Copyright 2026 TechNews
</footer>

</body>
</html>
```