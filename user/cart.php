<?php
session_start();
require '../includes/db.php';
include 'header.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$stmt = $pdo->prepare("
    SELECT g.* FROM cart c
    JOIN games g ON c.game_id = g.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$games = $stmt->fetchAll();
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head><br>

<div class="container">
    <h2>Your Cart</h2><br>
    <?php if (!empty($flash)): ?>
        <div id="php-flash" class="flash <?= $flash['type'] ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>
    <?php if (count($games) === 0): ?>
        <p>Your cart is empty.</p>
    <?php else: ?>
        <!-- <div class="browse-page"> -->
        <div class="game-grid">
            <table class="cart-table" border="1">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($games as $game): ?>
                        <tr>
                            <td><img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>" height="60"></td>
                            <td><?= htmlspecialchars($game['Title']) ?></td>
                            <td>Rs. <?= number_format($game['price'], 2) ?></td>
                            <td>
                                <form method="POST" action="cart_action.php">
                                    <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                    <button type="submit" name="action" value="remove">Remove ❌</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <?php
            $total = array_sum(array_column($games, 'price'));
            ?>
            <div class="cart-summary">
                <h3>Total: Rs. <?= number_format($total, 2) ?></h3><br>
                <form method="POST" action="checkout.php" style="display: inline;">
                    <button class="checkout-btn">Proceed to Checkout</button>
                </form>
            </div>
        </div>
        <!-- </div> -->
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>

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