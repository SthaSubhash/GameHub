<?php
require '../includes/db.php';
include 'includes/admin_header.php';
if (isset($_SESSION['flash'])) {
    echo "<p class='flash'>" . htmlspecialchars($_SESSION['flash']) . "</p>";
    unset($_SESSION['flash']);
} 

$stmt = $pdo->query("SELECT * FROM genres");
$genres = $stmt->fetchAll();
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2><center>Genre List</center></h2>
<center><a href="create_genre.php" class="button large-button" style="width: fit-content;">Insert Genre</a></center>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Genre Name</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($genres as $genre): ?>
        <tr>
            <td><?= $genre['id'] ?></td>
            <td><?= htmlspecialchars($genre['name']) ?></td>
            <td>
                <a href="update_genre.php?id=<?= $genre['id'] ?>">Update</a> |
                <a href="delete_genre.php?id=<?= $genre['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
