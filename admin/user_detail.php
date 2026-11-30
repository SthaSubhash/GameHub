<?php
require '../includes/db.php';
include 'includes/admin_header.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head><br><br>
<center>
    <div class="game-card">
      <h2>
        <center>User Details</center>
      </h2>
      <p><strong>ID:</strong> <?= $user['id'] ?></p>
      <p><strong>Username:</strong> <?= htmlspecialchars($user['UserName']) ?></p>
      <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
      <p><strong>Created At:</strong> <?= $user['created_at'] ?></p>
    </div>
</center>