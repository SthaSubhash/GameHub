<?php
require '../includes/db.php';
include 'includes/admin_header.php';

$allGenres = $pdo->query("SELECT * FROM genres")->fetchAll();

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$id]);
$game = $stmt->fetch();

$stmt = $pdo->prepare("SELECT genre_id FROM game_genres WHERE game_id = ?");
$stmt->execute([$id]);
$selectedGenres = $stmt->fetchAll(PDO::FETCH_COLUMN);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $dev = $_POST['developer'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $sysreq = $_POST['requirements'];

  $stmt = $pdo->prepare("UPDATE games SET Title=?, developer=?, description=?, price=?, `system_requirements`=? WHERE id=?");
  $stmt->execute([$title, $dev, $desc, $price, $sysreq, $id]);

  $selectedGenres = $_POST['genres'] ?? [];

  // Remove old genre links
  $stmt = $pdo->prepare("DELETE FROM game_genres WHERE game_id = ?");
  $stmt->execute([$id]);

  // Add new genre links
  $stmt = $pdo->prepare("INSERT INTO game_genres (game_id, genre_id) VALUES (?, ?)");
  foreach ($selectedGenres as $genreId) {
    $stmt->execute([$id, $genreId]);
  }

  header("Location: gamelists.php");
  exit;
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<h2>
  <center>Update Game</center>
</h2>

<div style="margin-left: 200px; width: 70%;">
  <form method="POST">
    <label>Title: <input name="title" value="<?= htmlspecialchars($game['Title']) ?>"></label><br><br>
    <label>Developer: <input name="developer" value="<?= htmlspecialchars($game['developer']) ?>"></label><br><br>
    <label>Description: <textarea name="description"><?= htmlspecialchars($game['description']) ?></textarea></label><br><br>
    <label>Select Genres:</label><br>
    <div class="genre-checkboxes">
      <?php foreach ($allGenres as $genre): ?>
        <label>
          <input type="checkbox" name="genres[]" value="<?= $genre['id'] ?>"
            <?= in_array($genre['id'], $selectedGenres) ? 'checked' : '' ?>>
          <?= htmlspecialchars($genre['name']) ?>
        </label>
      <?php endforeach; ?>
    </div><br><br>
    <?php
    $defaultReq = "Operating System: \nCPU: \nGPU: \nRAM: \nStorage: ";
    $requirements = !empty($game['system_requirements']) ? $game['system_requirements'] : $defaultReq;
    ?>
    <label for="requirements">System Requirements:</label><br>
    <textarea name="requirements" id="requirements" rows="6" required><?= htmlspecialchars($requirements) ?></textarea><br><br>
    <label>Price: <input type="number" step="0.01" name="price" value="<?= $game['price'] ?>"></label><br><br>
    <button type="submit">Update</button>
  </form>
</div>