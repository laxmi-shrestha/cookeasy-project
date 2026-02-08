<?php
session_start();

if (!isset($_SESSION['Username']) || $_SESSION['role'] !== 'user') {
    header("Location: login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>navbar</title>
    <link rel="stylesheet" href="/cookeasy/index.css">
    
</head>
<body>
        <header>
            <nav class="navbar">
                <div class="logo">Cook Easy</div>
                <ul>
                    <li>
                 
                        <a href="/cookeasy/home.php">Home</a>
                        <a href="/cookeasy/menu.php">Menu  </a>
                        <a href="/cookeasy/about.php" >About us</a>
                        <a href="/cookeasy/gallery.php">Gallery</a>
                        <a href="/cookeasy/contact.php" >Contact us</a>
                        <a href="/cookeasy/review.php">Review</a>

                    </li>
                </ul>
                    
            </nav>
        </header>
    
    
</body>
</html>

