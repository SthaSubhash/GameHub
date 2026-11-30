<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['admin']);
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>

<nav>
    <a href="gamelists.php">Games List</a>
    <a href="insert_game.php">Insert Game</a>
    <a href="genre.php">Genre</a>
    <a href="sales_analytics.php">Sales Analytics</a>
    <a href="users.php">Users</a>
    <a href="logout.php" onclick="return confirm('Are you sure?')">Logout</a>
</nav>
