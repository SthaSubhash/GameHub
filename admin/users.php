<?php
require '../includes/db.php';
include 'includes/admin_header.php';

$users = $pdo->query("SELECT * FROM users")->fetchAll();
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2><center>Users</center></h2>
<table border="1">
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Action</th>
    </tr>
    <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id'] ?></td>
            <td><?= htmlspecialchars($user['UserName']) ?></td>
            <td><?= htmlspecialchars($user['email']) ?></td>
            <td><a href="user_detail.php?id=<?= $user['id'] ?>">View</a></td>
        </tr>
    <?php endforeach; ?>
</table>
