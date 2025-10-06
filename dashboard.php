<?php
session_start();

if (!isset($_SESSION['mobile'])) {
    header("Location: login.php");
    exit();
}

$mobile = $_SESSION['mobile'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body {
            background-color: black;
            color: white;
            font-family: Arial;
            text-align: center;
        }
        a { color: lightblue; text-decoration: none; }
        a:hover { text-decoration: underline; }
        .movie-gallery img {
            height: 300px;
            margin: 10px;
            border: 2px solid #fff;
            border-radius: 8px;
        }
    </style>
</head>
<body>
    <h1>Welcome, <?php echo $mobile; ?>!</h1>
    <p>You are now logged in.</p>
    <a href="logout.php">Logout</a>

    <div class="movie-gallery">
        <img src="H9.jpg" alt="Movie Poster 1">
        <img src="10.jpg" alt="Movie Poster 2">
        <img src="M1.webp" alt="Movie Poster 3">
        <img src="30.jpg" alt="Movie Poster 4">
    </div>

    <footer>
        <p>2025 © MY MOVIES | All Rights Reserved.</p>
    </footer>
</body>
</html>
