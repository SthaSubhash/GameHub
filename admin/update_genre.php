<?php
require '../includes/db.php';
include 'includes/admin_header.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM genres WHERE id = ?");
$stmt->execute([$id]);
$genre = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gname = $_POST['gname'];

    $stmt = $pdo->prepare("UPDATE genres SET name=? WHERE id=?");
    $stmt->execute([$gname, $id]);

    $_SESSION['flash'] = "The given genre has been updated.";
    header("Location: genre.php");
    exit;
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2><center>Update Genre</center></h2>
<form method="POST">
    <label>Genre Name: <input name="gname" value="<?= htmlspecialchars($genre['name']) ?>"></label><br><br>
    <button type="submit">Update</button>
</form>
