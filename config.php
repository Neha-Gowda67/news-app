
<?php
session_start();

$host = "localhost";
$db_user = "root";
$db_password = ""; // Change this if your MySQL root account has a password
$db_name = "technews";

try {
    $pdo = new PDO(
        "mysql:host=$host;charset=utf8mb4",
        $db_user,
        $db_password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name`");
    $pdo->exec("USE `$db_name`");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(100) NOT NULL UNIQUE,
            password VARCHAR(255) NOT NULL
        )
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS articles (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            category VARCHAR(50) NOT NULL,
            content TEXT NOT NULL,
            image VARCHAR(255) DEFAULT '',
            author VARCHAR(100) DEFAULT 'Admin',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");

    // Create a default admin account if it does not already exist.
    $check = $pdo->prepare("SELECT id FROM users WHERE username = ?");
    $check->execute(["admin"]);

    if (!$check->fetch()) {
        $hash = password_hash("admin123", PASSWORD_DEFAULT);
        $insert = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
        $insert->execute(["admin", $hash]);
    }

    // Add sample articles only when the articles table is empty.
    $count = (int)$pdo->query("SELECT COUNT(*) FROM articles")->fetchColumn();

    if ($count === 0) {
        $samples = [
            [
                "Samsung's foldables leak ahead of new launch",
                "Gadgets",
                "The latest leaks surrounding Samsung's upcoming flagship lineup suggest a major change in its foldable smartphone series. The new devices may include improved displays, better cameras and updated performance features.",
                "https://images.unsplash.com/photo-1610945265064-0e34e5519bbf?auto=format&fit=crop&w=800&q=80",
                "Rohith"
            ],
            [
                "Google rolls out Gemini 2.5",
                "AI",
                "Google continues to develop artificial intelligence tools with new features and improvements.",
                "https://images.unsplash.com/photo-1677442136019-21780ecad995?auto=format&fit=crop&w=800&q=80",
                "TechNews"
            ],
            [
                "Technology trends to watch",
                "Tech",
                "Explore the latest technology trends and innovations shaping the digital world.",
                "https://images.unsplash.com/photo-1519389950473-47ba0277781c?auto=format&fit=crop&w=800&q=80",
                "TechNews"
            ]
        ];

        $insert = $pdo->prepare(
            "INSERT INTO articles (title, category, content, image, author) VALUES (?, ?, ?, ?, ?)"
        );

        foreach ($samples as $sample) {
            $insert->execute($sample);
        }
    }

} catch (PDOException $e) {
    die("Database connection error: " . htmlspecialchars($e->getMessage()));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function require_admin() {
    if (empty($_SESSION["user_id"])) {
        header("Location: login1.php");
        exit;
    }
}
?>
