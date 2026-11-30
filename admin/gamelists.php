<?php
require '../includes/db.php';
include 'includes/admin_header.php';

$stmt = $pdo->query("SELECT * FROM games");
$games = $stmt->fetchAll();
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2><center>Games List</center></h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Image</th>
        <th>Title</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($games as $game): ?>
        <tr>
            <td><?= $game['id'] ?></td>
            <td><img src="../assets/images/<?= $game['image'] ?>" width="60"></td>
            <td><?= htmlspecialchars($game['Title']) ?></td>
            <td><?= substr(htmlspecialchars($game['description']), 0, 25) ?>...</td>
            <td>
                <a href="update_game.php?id=<?= $game['id'] ?>">Update</a> |
                <a href="delete_game.php?id=<?= $game['id'] ?>" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
    <?php endforeach; ?>
</table>
