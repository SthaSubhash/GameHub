<?php
require '../includes/db.php';
include 'includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $gname = $_POST['gname'];

  $stmt = $pdo->prepare("INSERT INTO genres (name) VALUES (?)");
  $stmt->execute([$gname]);

  $_SESSION['flash'] = "The given genre has been created.";
  header("Location: genre.php");
  exit;
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2>
  <center>Insert Genre</center>
</h2>
<form method="POST" enctype="multipart/form-data">
  <label>Genre Name: <input name="gname" required></label><br><br>
  <button type="submit">Insert</button>
</form>