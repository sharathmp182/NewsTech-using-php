<?php
// db.php - connects to MySQL, creates the database and tables by itself,
// and holds the small helper functions used by every page.

session_start();

// 1. Connect to MySQL (XAMPP default: user root, no password)
$conn = mysqli_connect("localhost", "root", "");
if (!$conn) {
    die("Cannot connect to MySQL. Please start MySQL in the XAMPP Control Panel.");
}

// 2. Create the database and select it
mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS newstech");
mysqli_select_db($conn, "newstech");

// 3. Create the tables (only the first time)
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

// 4. Add the first admin (username: admin, password: admin123)
$check = mysqli_query($conn, "SELECT id FROM admins");
if (mysqli_num_rows($check) == 0) {
    $hash = password_hash("admin123", PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO admins (username, password) VALUES ('admin', '$hash')");
}

// 5. Add the two first news (only when the news table is empty)
$check = mysqli_query($conn, "SELECT id FROM news");
if (mysqli_num_rows($check) == 0) {
    $title1 = "City Launches New Green Park";
    $text1 = "The city has opened a new green park for all residents.\n"
           . "It covers ten acres and has walking paths and play areas.\n"
           . "More than 500 trees were planted during the construction.\n"
           . "Local families visited the park in large numbers on opening day.\n"
           . "The mayor said more parks will be built across the city next year.";

    $title2 = "Schools Begin Free Coding Classes";
    $text2 = "Public schools have started free coding classes for students.\n"
           . "The classes are open to children from grade six to grade ten.\n"
           . "Trained teachers will guide students through simple projects.\n"
           . "Parents have welcomed the new program with great excitement.\n"
           . "Officials hope to teach over two thousand students this year.";

    $title1 = mysqli_real_escape_string($conn, $title1);
    $text1  = mysqli_real_escape_string($conn, $text1);
    $title2 = mysqli_real_escape_string($conn, $title2);
    $text2  = mysqli_real_escape_string($conn, $text2);

    mysqli_query($conn, "INSERT INTO news (title, content, image) VALUES ('$title1', '$text1', 'news1.png')");
    mysqli_query($conn, "INSERT INTO news (title, content, image) VALUES ('$title2', '$text2', 'news2.png')");
}

// ---------- Helper functions ----------

// Makes text safe to show on the page
function clean($text)
{
    return htmlspecialchars($text);
}

// Only admins may open a page that calls this
function admin_only()
{
    if (!isset($_SESSION['admin'])) {
        header("Location: login.php");
        exit;
    }
}

// Prints the top of the page (head + navbar)
function top($title)
{
    ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">NewsTech</a>
        <div>
            <?php if (isset($_SESSION['admin'])) { ?>
                <a href="admin.php" class="btn btn-warning btn-sm">Admin Panel</a>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            <?php } elseif (isset($_SESSION['username'])) { ?>
                <span class="text-white me-2">Hello, <?php echo clean($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn btn-outline-light btn-sm">Logout</a>
            <?php } else { ?>
                <a href="login.php" class="btn btn-outline-light btn-sm">Login</a>
                <a href="signup.php" class="btn btn-primary btn-sm">Sign Up</a>
            <?php } ?>
        </div>
    </div>
</nav>
    <?php
}

// Prints the bottom of the page (footer)
function bottom()
{
    ?>
<footer class="bg-dark text-white text-center py-3 mt-5">
    <small>&copy; 2026 NewsTech</small>
</footer>

</body>
</html>
    <?php
}
