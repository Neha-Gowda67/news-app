
<?php
session_start();

// Get search keyword
$search = isset($_GET['q']) ? trim($_GET['q']) : 'AI';

// News articles
$articles = [
    [
        'title' => 'OpenAI explores new AI solutions with multimodal features',
        'date' => '14 Oct 2026',
        'image' => 'https://images.unsplash.com/photo-1677442136019-21780ecad995?w=300&h=200&fit=crop',
        'category' => 'AI'
    ],
    [
        'title' => 'Meta announces new AR glasses for developers',
        'date' => '13 Oct 2026',
        'image' => 'https://images.unsplash.com/photo-1535223289827-42f1e9919769?w=300&h=200&fit=crop',
        'category' => 'Technology'
    ],
    [
        'title' => "Samsung's next-gen foldables leak ahead of launch",
        'date' => '16 Oct 2026',
        'image' => 'https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?w=300&h=200&fit=crop',
        'category' => 'Gadgets'
    ],
    [
        'title' => 'Apple unveils new iPhone lineup with major AI features',
        'date' => '16 Oct 2026',
        'image' => 'https://images.unsplash.com/photo-1592750475338-74b7b21085ab?w=300&h=200&fit=crop',
        'category' => 'Technology'
    ]
];

// Filter articles using search keyword
$results = [];

if ($search !== '') {
    foreach ($articles as $article) {
        if (
            stripos($article['title'], $search) !== false ||
            stripos($article['category'], $search) !== false
        ) {
            $results[] = $article;
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Search Results - TechNews</title>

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

                <a class="nav-link" href="search1.php">Search</a>

                <a class="nav-link" href="login1.php">Login</a>

            </div>

        </div>
    </div>
</nav>

<!-- Main Content -->
<div class="container mt-4 mb-5">

    <!-- Search Box -->
    <form action="search1.php" method="GET" class="mb-4">

        <div class="input-group">

            <input type="text"
                   class="form-control"
                   name="q"
                   value="<?php echo htmlspecialchars($search); ?>"
                   placeholder="Search news..."
                   required>

            <button type="submit" class="btn btn-primary">
                Search
            </button>

        </div>

    </form>

    <!-- Search Results Heading -->
    <h2>
        Search Results for "<?php echo htmlspecialchars($search); ?>"
    </h2>

    <p class="text-muted">
        Found <?php echo count($results); ?> results
    </p>

    <hr>

    <!-- Display Search Results -->
    <?php if (count($results) > 0): ?>

        <?php foreach ($results as $article): ?>

            <div class="row align-items-center mb-4">

                <div class="col-4 col-md-2">

                    <img src="<?php echo htmlspecialchars($article['image']); ?>"
                         alt="News image"
                         class="img-fluid rounded">

                </div>

                <div class="col-7 col-md-9">

                    <h5>
                        <a href="article1.php"
                           class="text-dark text-decoration-none">

                            <?php echo htmlspecialchars($article['title']); ?>

                        </a>
                    </h5>

                    <p class="text-muted mb-0">
                        <?php echo htmlspecialchars($article['date']); ?>
                    </p>

                </div>

                <div class="col-1 text-end">

                    <a href="article1.php"
                       class="text-primary text-decoration-none fs-4">
                        →
                    </a>

                </div>

            </div>

            <hr>

        <?php endforeach; ?>

    <?php else: ?>

        <div class="alert alert-warning">
            No news articles found. Please try another keyword.
        </div>

    <?php endif; ?>

    <!-- Back to Home -->
    <a href="home1.php" class="btn btn-outline-dark mt-3">
        Back to Home
    </a>

</div>

<!-- Footer -->
<footer class="bg-dark text-white text-center p-3">
    Copyright 2026 TechNews
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
```