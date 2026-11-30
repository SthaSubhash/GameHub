<?php
include '../includes/db.php';
include 'header.php';

$query = $_GET['q'] ?? '';
$results = [];

if ($query) {
    $stmt = $pdo->prepare("SELECT * FROM games WHERE Title LIKE ? OR developer LIKE ?");
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm]);
    $results = $stmt->fetchAll();
}
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head><br>
<center>
    <h2>Search Results for "<?= htmlspecialchars($query) ?>"</h2><br>
    <div class="game-grid">
        <?php foreach ($results as $game): ?>
            <div class="game-card">
                <a href="game_detail.php?id=<?= $game['id'] ?>">
                    <img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>">
                    <h3><?= substr($game['Title'], 0, 25) ?><?= strlen($game['Title']) > 25 ? '...' : '' ?></h3>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
</center>

<?php include 'footer.php'; ?>