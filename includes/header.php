<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $title  ?? "Home"; ?> |  project</title>
    <link rel="stylesheet" href="/cookeasy/static/style.css">

    
</head>
<body>

    <div class="menu">
        <a href="/cookeasy/">Home</a> |
        <a href="/cookeasy/about.php">About us</a> |
        <a href="/cookeasy/menu.php">Menu</a> |
        <a href="/cookeasy/gallery.php">Gallery</a> |
        <a href="/cookeasy/review.php">Review</a> |
        <?php
        if(isset($_SESSION['role']) && $_SESSION['role']==2){
            echo"<a href='/cookeasy/dashboard'>Dashboard</a>";
            echo"|";
            echo"<a href='/cookeasy/logout.php'>logout</a>";
        } else{
            
        
        ?>
        <a href="/cookeasy/register.php">Register</a> |
        <a href="/cookeasy/login.php">Login</a>
        <?php } ?>
    </div>
    