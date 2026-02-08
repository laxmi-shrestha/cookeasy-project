<?php
session_start();

if (!isset($_SESSION['Username']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}
?>

<h1>Admin Dashboard</h1>
<p>Welcome Admin, <?php echo $_SESSION['Username']; ?></p>

<ul>
    <li>Manage Users</li>
    <li>Add / Edit Recipes</li>
    <li>Delete Recipes</li>
</ul>

<a href="../logout.php">Logout</a>
