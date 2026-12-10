
<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login - TechNews</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a class="navbar-brand" href="home1.php">TechNews</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">

            <div class="navbar-nav ms-auto">

                <a class="nav-link" href="home1.php">Home</a>

                <a class="nav-link"
                   href="category1.php?category=Tech">Tech</a>

                <a class="nav-link"
                   href="category1.php?category=Gadgets">Gadgets</a>

                <a class="nav-link"
                   href="category1.php?category=AI">AI</a>

                <a class="nav-link" href="search1.html">Search</a>

                <a class="nav-link active" href="login1.php">Login</a>

            </div>

        </div>

    </div>
</nav>

<!-- Login Form -->
<div class="container mt-5 mb-5">

    <div class="row justify-content-center">

        <div class="col-md-5">

            <div class="card shadow-sm">

                <div class="card-header bg-dark text-white text-center">
                    <h3 class="mb-0">Login</h3>
                </div>

                <div class="card-body p-4">

                    <form action="login1.php" method="POST">

                        <!-- Username -->
                        <div class="mb-3">

                            <label class="form-label">Username</label>

                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Enter your username"
                                   required>

                        </div>

                        <!-- Password -->
                        <div class="mb-3">

                            <label class="form-label">Password</label>

                            <input type="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Enter your password"
                                   required>

                        </div>

                        <!-- Login Button -->
                        <div class="d-grid">

                            <button type="submit" class="btn btn-dark">
                                Login
                            </button>

                        </div>

                    </form>

                    <!-- Forgot Password -->
                    <p class="text-center mt-3 mb-0">

                        <a href="#" class="text-decoration-none">
                            Forgot Password?
                        </a>

                    </p>

                </div>

            </div>

        </div>

    </div>

</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3">

    Copyright 2026 TechNews

</footer>

<!-- Bootstrap JavaScript -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```