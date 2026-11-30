<?php include '../includes/db.php'; ?>
<?php include 'header.php'; ?>

<?php
$limit = 8;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Optional genre filter
$genreFilter = isset($_GET['genre']) ? (int)$_GET['genre'] : 0;
$games = [];

if ($genreFilter) {
    $stmt = $pdo->prepare("
        SELECT g.* FROM games g
        JOIN game_genres gg ON g.id = gg.game_id
        WHERE gg.genre_id = ?
        ORDER BY RAND()
        LIMIT $limit OFFSET $offset
    ");
    $stmt->execute([$genreFilter]);
} else {
    $stmt = $pdo->query("SELECT * FROM games ORDER BY updated_at DESC LIMIT $limit OFFSET $offset");
}
$games = $stmt->fetchAll();

if ($genreFilter) {
    $countStmt = $pdo->prepare("
            SELECT COUNT(*) FROM games g
            JOIN game_genres gg ON g.id = gg.game_id
            WHERE gg.genre_id = ?
        ");
    $countStmt->execute([$genreFilter]);
} else {
    $countStmt = $pdo->query("SELECT COUNT(*) FROM games");
}
$totalGames = $countStmt->fetchColumn();
$totalPages = ceil($totalGames / $limit);

// Fetch genres
$genres = $pdo->query("SELECT * FROM genres")->fetchAll();
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head>

<!-- <div class="filter-bar"> -->
<form method="GET">
    <label for="genre">Filter by Genre:</label>
    <select name="genre" id="genre" onchange="this.form.submit()">
        <option value="0">All</option>
        <?php foreach ($genres as $genre): ?>
            <option value="<?= $genre['id'] ?>" <?= $genreFilter == $genre['id'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($genre['name']) ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>
<!-- </div> -->
<div class="container">
    <div class="browse-page">
        <div class="game-grid">
            <?php foreach ($games as $game): ?>
                <div class="game-card">
                    <a href="game_detail.php?id=<?= $game['id'] ?>">
                        <img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>">
                        <h3><?= strlen($game['Title']) > 25 ? substr($game['Title'], 0, 25) . '...' : $game['Title'] ?></h3>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<!-- Pagination -->
<div class="pagination">
    <?php if ($page > 1): ?>
        <a href="?page=<?= $page - 1 ?>&genre=<?= $genreFilter ?>">Previous</a>
    <?php endif; ?>

    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
        <a href="?page=<?= $i ?>&genre=<?= $genreFilter ?>" <?= $i === $page ? 'style="font-weight:bold;"' : '' ?>>
            <?= $i ?>
        </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
        <a href="?page=<?= $page + 1 ?>&genre=<?= $genreFilter ?>">Next</a>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>