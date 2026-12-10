
<?php
session_start();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Technology - TechNews</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<!-- Navigation Menu -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">

        <a href="home1.php" class="navbar-brand">TechNews</a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <div class="navbar-nav ms-auto">

                <a href="home1.php" class="nav-link">Home</a>
                <a href="category1.php?category=Tech" class="nav-link">Tech</a>
                <a href="category1.php?category=Gadgets" class="nav-link">Gadgets</a>
                <a href="category1.php?category=AI" class="nav-link">AI</a>
                <a href="search1.html" class="nav-link">Search</a>
                <a href="login1.php" class="nav-link">Login</a>

            </div>
        </div>

    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4 mb-5">

    <h2>Technology</h2>

    <p>Latest technology news, gadgets and more.</p>

    <hr>

    <!-- Apple News -->
    <div class="row align-items-center mb-3">

        <div class="col-md-2">
            <img src="https://images.unsplash.com/photo-1592750475338-74b7b21085ab?auto=format&fit=crop&w=300&h=200&q=80"
                 alt="Smartphone" class="img-fluid rounded">
        </div>

        <div class="col-md-9">
            <h4>Apple unveils new iPhone lineup with major AI features</h4>
            <p>16 Oct 2026</p>
        </div>

        <div class="col-md-1">
            <a href="article1.php" class="text-dark fs-3">→</a>
        </div>

    </div>

    <hr>

    <!-- Samsung News -->
    <div class="row align-items-center mb-3">

        <div class="col-md-2">
            <img src="https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=300&h=200&q=80"
                 alt="Samsung smartphone" class="img-fluid rounded">
        </div>

        <div class="col-md-9">
            <h4>Samsung's foldables leak ahead of new launch</h4>
            <p