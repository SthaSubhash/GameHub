<?php
require '../includes/db.php';
include 'includes/admin_header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $title = $_POST['title'];
  $dev = $_POST['developer'];
  $desc = $_POST['description'];
  $price = $_POST['price'];
  $sysreq = $_POST['requirements'];
  $image = $_FILES['image']['name'];
  move_uploaded_file($_FILES['image']['tmp_name'], "assets/images/" . $image);

  $stmt = $pdo->prepare("INSERT INTO games (Title, developer, description, image, `system_requirements`, price) VALUES (?, ?, ?, ?, ?, ?)");
  $stmt->execute([$title, $dev, $desc, $image, $sysreq, $price]);

  $gameId = $pdo->lastInsertId();
  $selectedGenres = $_POST['genres'];

  $stmt = $pdo->prepare("INSERT INTO game_genres (game_id, genre_id) VALUES (?, ?)");
  foreach ($selectedGenres as $genreId) {
    $stmt->execute([$gameId, $genreId]);
  }

  header("Location: gamelists.php");
  exit;
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>

<?php
$genres = $pdo->query("SELECT * FROM genres")->fetchAll();
?>
<br>
<h2>
  <center>Insert Game</center>
</h2>
<div style="margin-left: 200px; width: 70%;">
<form method="POST" enctype="multipart/form-data">
  <label>Title: <input name="title" required></label><br><br>
  <label>Developer: <input name="developer" required></label><br><br>
  <label>Description: <textarea name="description"></textarea></label><br><br>
  <label>Select Genres:</label><br>
  <div class="genre-checkboxes">
    <?php foreach ($genres as $genre): ?>
      <label style="margin-right: 10px;">
        <input type="checkbox" name="genres[]" value="<?= $genre['id'] ?>">
        <?= htmlspecialchars($genre['name']) ?>
      </label>
    <?php endforeach; ?>
  </div><br><br>
  <label>System Requirements: <textarea name="requirements" placeholder="Operating System:&#10;CPU:&#10;GPU:&#10;RAM:&#10;Storage:" rows="6" required>
  Operating System: 
  CPU: Intel / AMD Ryzen
  GPU: NVIDIA / Radeon RX
  RAM: GB
  Storage: GB
  </textarea></label>
  </label><br><br>
  <label>Price: <input type="number" step="0.01" name="price"></label><br><br>
  <label>Image: <input type="file" name="image" required></label><br><br>
  <button type="submit">Insert</button>
</form>
</div>