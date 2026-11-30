<?php
session_start();
require '../includes/db.php';
require 'header.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// Get user's purchased games
$stmt = $pdo->prepare("
    SELECT g.*, p.purchased_at, p.receipt_id
    FROM purchases p
    JOIN games g ON p.game_id = g.id
    WHERE p.user_id = ?
    ORDER BY p.purchased_at DESC
");
$stmt->execute([$userId]);
$games = $stmt->fetchAll();
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head>

<div class="container">
    <h2>🕹️ My Games</h2>
    <div class="browse-page">
        <?php if (count($games) === 0): ?>
            <p>You haven't purchased any games yet.</p>
        <?php else: ?>
            <div class="game-grid">
                <?php foreach ($games as $game): ?>
                    <div class="game-card">
                        <a href="game_detail.php?id=<?= $game['id'] ?>">
                            <img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>">
                            <h3><?= strlen($game['Title']) > 25 ? substr($game['Title'], 0, 25) . '...' : htmlspecialchars($game['Title']) ?></h3>
                            <p><strong>Purchased on:</strong> <?= date("F j, Y, g:i a", strtotime($game['purchased_at'])) ?></p>
                            <p><strong>Receipt ID:</strong> <?= htmlspecialchars($game['receipt_id']) ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'footer.php'; ?>