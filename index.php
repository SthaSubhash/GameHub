<?php include 'includes/db.php';
require_once 'includes/recommend.php'; ?>
<?php include 'includes/header.php';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>

<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="assets/js/scripts.js" defer></script>
</head>

<body>
    <?php if (!empty($flash)): ?>
        <div id="php-flash" class="flash <?= $flash['type'] ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>
    <div class="container">
        <section id="popular">
            <h2>Popular List</h2>
            <div class="horizontal-scroll">
                <?php
                $stmt = $pdo->query("SELECT * FROM games ORDER BY RAND() LIMIT 5");
                while ($game = $stmt->fetch()):
                ?>
                    <div class="game-card">
                        <img src="assets/images/<?= htmlspecialchars($game['image']) ?>" alt="<?= htmlspecialchars($game['Title']) ?>">
                        <h4><?= strlen($game['Title']) > 25 ? substr($game['Title'], 0, 25) . '...' : $game['Title'] ?></h4>
                        <a class="button" href="user/game_detail.php?id=<?= $game['id'] ?>">View</a>
                        <?php if (isset($_SESSION['user'])): ?>
                            <form method="POST" action="user/cart_action.php">
                                <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="cart-btn">🛒</button>
                            </form>
                        <?php else: ?>
                            <p><a href="login.php">Login</a></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="last-updated" style="margin-top: 40px;">
            <h2>New Releases</h2>
            <div class="games-grid">
                <?php
                $stmt = $pdo->query("SELECT * FROM games ORDER BY updated_at DESC LIMIT 5");
                while ($game = $stmt->fetch()):
                ?>
                    <div class="game-card">
                        <img src="assets/images/<?= htmlspecialchars($game['image']) ?>" alt="<?= htmlspecialchars($game['Title']) ?>">
                        <h4><?= strlen($game['Title']) > 25 ? substr($game['Title'], 0, 25) . '...' : $game['Title'] ?></h4>
                        <a class="button" href="user/game_detail.php?id=<?= $game['id'] ?>">View</a>
                        <?php if (isset($_SESSION['user'])): ?>
                            <form method="POST" action="user/cart_action.php">
                                <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                <input type="hidden" name="action" value="add">
                                <button type="submit" class="cart-btn">🛒</button>
                            </form>
                        <?php else: ?>
                            <p><a href="login.php">Login</a></p>
                        <?php endif; ?>
                    </div>
                <?php endwhile; ?>
            </div>
        </section>

        <section id="recommendations" class="card-container">
            <h2>Recommended For You</h2>
            <div class="marquee-wrapper">
                <div class="marquee-track">
                    <div class="marquee-content">
                        <?php
                        $recommendedGames = [];

                        if (isset($_SESSION['user'])) {
                            $recommendedGames = getRecommendedGames($pdo, $_SESSION['user']['id']);
                        } else {
                            // fallback for guests
                            $recommendedGames = $pdo->query("SELECT * FROM games ORDER BY RAND() LIMIT 6")->fetchAll();
                        }
                        foreach ($recommendedGames as $game): ?>
                            <div class="game-card">
                                <a href="user/game_detail.php?id=<?= $game['id'] ?>">
                                    <img src="assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>">
                                    <h3><?= substr($game['Title'], 0, 25) ?><?= strlen($game['Title']) > 25 ? '...' : '' ?></h3>
                                </a>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <form method="POST" action="user/cart_action.php">
                                        <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="cart-btn">🛒</button>
                                    </form>
                                <?php else: ?>
                                    <p><a href="login.php">Login</a></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>

                        <!-- Duplicate for infinite scroll -->
                        <?php foreach ($recommendedGames as $game): ?>
                            <div class="game-card">
                                <a href="user/game_detail.php?id=<?= $game['id'] ?>">
                                    <img src="assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>">
                                    <h3><?= substr($game['Title'], 0, 25) ?><?= strlen($game['Title']) > 25 ? '...' : '' ?></h3>
                                </a>
                                <?php if (isset($_SESSION['user'])): ?>
                                    <form method="POST" action="user/cart_action.php">
                                        <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                        <input type="hidden" name="action" value="add">
                                        <button type="submit" class="cart-btn">🛒</button>
                                    </form>
                                <?php else: ?>
                                    <p><a href="login.php">Login</a></p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </section>

    </div>
</body>

<?php include 'includes/footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const flash = document.getElementById('php-flash');
        if (flash) {
            setTimeout(() => {
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 500);
            }, 3000); // 3 seconds before fade-out
        }
    });
</script>