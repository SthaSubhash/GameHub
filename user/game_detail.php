<?php
include '../includes/db.php';
include 'header.php';

// Get game details
$gameId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$gameId]);
$game = $stmt->fetch();

if (!$game) {
    echo "Game not found.";
    exit;
}

// Fetch genre IDs for the current game
$genreStmt = $pdo->prepare("
    SELECT genre_id FROM game_genres WHERE game_id = ?
");
$genreStmt->execute([$game['id']]);
$currentGenres = $genreStmt->fetchAll(PDO::FETCH_COLUMN);
$similarGames = [];

if (!empty($currentGenres)) {
    $placeholders = implode(',', array_fill(0, count($currentGenres), '?'));
    $params = array_merge($currentGenres, [$game['id']]);

    $similarStmt = $pdo->prepare("
        SELECT g.*, COUNT(*) AS score
        FROM games g
        JOIN game_genres gg ON g.id = gg.game_id
        WHERE gg.genre_id IN ($placeholders) AND g.id != ?
        GROUP BY g.id
        ORDER BY score DESC
        LIMIT 6
    ");
    $similarStmt->execute($params);
    $similarGames = $similarStmt->fetchAll();

    $similarStmt->execute($params);
    $similarGames = $similarStmt->fetchAll();

    // Fallback if no similar games found
    if (empty($similarGames)) {
        $fallbackStmt = $pdo->query("SELECT * FROM games WHERE id != {$game['id']} ORDER BY RAND() LIMIT 6");
        $similarGames = $fallbackStmt->fetchAll();
    }
}

// Check wishlist status
$isWishlisted = false;
if (isset($_SESSION['user'])) {
    $stmt = $pdo->prepare("SELECT 1 FROM wishlist WHERE user_id = ? AND game_id = ?");
    $stmt->execute([$_SESSION['user']['id'], $gameId]);
    $isWishlisted = $stmt->fetchColumn();
}

$stmt = $pdo->prepare("SELECT * FROM games WHERE id = ?");
$stmt->execute([$gameId]);
$game = $stmt->fetch();

// $stmt = $pdo->prepare("
//     SELECT genres.name 
//     FROM genres
//     JOIN game_genres ON genres.id = game_genres.genre_id
//     WHERE game_genres.game_id = ?
// ");
// $stmt->execute([$gameId]);
// $genres = $stmt->fetchAll(PDO::FETCH_COLUMN);

// Fetch genres for the current game
$stmt = $pdo->prepare("
    SELECT genres.id, genres.name
    FROM genres
    JOIN game_genres ON genres.id = game_genres.genre_id
    WHERE game_genres.game_id = ?
");
$stmt->execute([$game['id']]);
$genres = $stmt->fetchAll();

if (!$game) {
    echo "Game not found.";
    exit;
}
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head>

<div id="flash-message" style="display:none;"></div>
<div class="game-detail-container">
    <!-- Left Card -->
    <div class="game-left-card">
        <h2><?= htmlspecialchars($game['Title']) ?></h2>
        <img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>" class="game-image">

        <strong>Description:</strong>
        <p class="description"><?= nl2br(htmlspecialchars($game['description'])) ?></p>

        <div class="genres">
            <strong>Genres:</strong>
            <?php foreach ($genres as $genre): ?>
                <a href="browse.php?genre=<?= $genre['id'] ?>" class="button">
                    <?= htmlspecialchars($genre['name']) ?>
                </a>
            <?php endforeach; ?>
        </div><br>

        <div class="requirements">
            <strong>System Requirements:</strong>
            <pre><?= htmlspecialchars($game['system_requirements']) ?></pre>
        </div>
    </div>

    <!-- Right Card -->
    <div class="game-right-card">
        <p>
        <h2>Purchase <?= htmlspecialchars($game['Title']) ?></h2>
        </p>
        <p><strong>Developer: <?= htmlspecialchars($game['developer']) ?></strong></p>
        <p><strong>Price:</strong> Rs. <?= number_format($game['price'], 2) ?></p>

        <!-- Add to Cart -->
        <?php if (isset($_SESSION['user'])): ?>
            <button id="cart-btn"
                class="button large-button"
                data-gameid="<?= $game['id'] ?>">
                🛒 Add to Cart
            </button>
        <?php else: ?>
            <p><a href="../login.php">Login to add games to cart</a></p>
        <?php endif; ?>

        <!-- Wishlist button -->
        <center>
            <?php if (isset($_SESSION['user'])): ?>
                <button id="wishlist-btn" class="button large-button"
                    data-gameid="<?= $gameId ?>"
                    data-action="<?= $isWishlisted ? 'remove' : 'add' ?>">
                    <?= $isWishlisted ? '🗑️ Remove from Wishlist' : '❤️ Add to Wishlist' ?>
                </button>
            <?php else: ?>
                <p><a href="../login.php" class="button">Login to wishlist games</a></p>
            <?php endif; ?>
        </center>
        <br>
        <hr>

        <!-- Share Button -->
        <button class="button share-btn" onclick="copyLink()">🔗 Share</button>

        <!-- Toast Message -->
        <div id="toast">Link copied!</div>
        <div id="cart-toast" style="display:none;"></div>
    </div>
</div>

<?php if (!empty($similarGames)): ?>
    <section class="you-might-also-like card-container">
        <h2>You Might Also Like</h2>
        <div class="scroll-wrapper">
            <div class="scroll-track">
                <div class="scroll-content">
                    <?php foreach ($similarGames as $simGame): ?>
                        <div class="game-card">
                            <a href="game_detail.php?id=<?= $simGame['id'] ?>">
                                <img src="../assets/images/<?= $simGame['image'] ?>" alt="<?= htmlspecialchars($simGame['Title']) ?>">
                                <h3><?= substr($simGame['Title'], 0, 25) ?><?= strlen($simGame['Title']) > 25 ? '...' : '' ?></h3>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btn = document.getElementById('wishlist-btn');
        const flash = document.getElementById('flash-message');

        if (btn) {
            btn.addEventListener('click', () => {
                const gameId = btn.dataset.gameid;
                const action = btn.dataset.action;

                fetch('wishlist_action.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `game_id=${gameId}&action=${action}`
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Update button
                            btn.textContent = data.action === 'added' ?
                                '🗑️ Remove from Wishlist' :
                                '❤️ Add to Wishlist';

                            btn.dataset.action = data.action === 'added' ? 'remove' : 'add';

                            // Flash message
                            flash.textContent = data.message;
                            flash.style.backgroundColor = data.action === 'added' ? '#d4edda' : '#f8d7da';
                            flash.style.color = data.action === 'added' ? '#155724' : '#721c24';
                            flash.style.borderLeft = `5px solid ${data.action === 'added' ? '#28a745' : '#dc3545'}`;
                            flash.style.padding = '10px';
                            flash.style.marginTop = '15px';
                            flash.style.display = 'block';

                            setTimeout(() => flash.style.display = 'none', 3000);
                        }
                    });
            });
        }
    });

    function copyLink() {
        const url = window.location.href;
        navigator.clipboard.writeText(url).then(() => {
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            toast.style.opacity = '1';
            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => toast.style.display = 'none', 500);
            }, 2000);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        const cartBtn = document.getElementById('cart-btn');
        const toast = document.getElementById('cart-toast');

        function showCartToast(message, success = true) {
            toast.textContent = message;
            toast.style.backgroundColor = success ? '#28a745' : '#dc3545';
            toast.style.color = '#fff';
            toast.style.position = 'fixed';
            toast.style.bottom = '30px';
            toast.style.right = '30px';
            toast.style.padding = '12px 20px';
            toast.style.borderRadius = '6px';
            toast.style.fontWeight = 'bold';
            toast.style.zIndex = '1000';
            toast.style.opacity = '1';
            toast.style.display = 'block';

            setTimeout(() => {
                toast.style.opacity = '0';
                setTimeout(() => {
                    toast.style.display = 'none';
                }, 500);
            }, 3000);
        }

        if (cartBtn) {
            cartBtn.addEventListener('click', function() {
                const gameId = this.dataset.gameid;

                fetch('cart_action_js.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `game_id=${gameId}`
                    })
                    .then(res => res.json())
                    .then(data => {
                        showCartToast(data.message, data.success);
                    })
                    .catch(() => {
                        showCartToast("Something went wrong!", false);
                    });
            });
        }
    });
</script>