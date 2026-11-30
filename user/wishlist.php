<?php
include '../includes/db.php';
include 'header.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$stmt = $pdo->prepare("
    SELECT g.* FROM games g
    JOIN wishlist w ON g.id = w.game_id
    WHERE w.user_id = ?
");
$stmt->execute([$userId]);
$wishlistGames = $stmt->fetchAll();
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
    <h2>Your Wishlist</h2><br>
    <?php if (count($wishlistGames) === 0): ?>
        <i>Your wishlist is empty.</i>
    <?php else: ?>
        <div id="wishlist-flash" class="flash" style="display: none;"></div>
        <div class="wishlist-container">
            <table class="wishlist-table" border="1">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Developer</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($wishlistGames as $game): ?>
                        <tr>
                            <td><img src="../assets/images/<?= $game['image'] ?>" alt="<?= $game['Title'] ?>" height="60"></td>
                            <td><?= htmlspecialchars($game['Title']) ?></td>
                            <td><?= htmlspecialchars($game['developer']) ?></td>
                            <td style="display: flex;">
                                <form>
                                    <button class="wishlist-remove-btn" data-gameid="<?= $game['id'] ?>" onclick="return confirm('Are you sure?')">Remove ❌</button>
                                </form>
                                <form method="POST" action="cart_action.php">
                                    <input type="hidden" name="game_id" value="<?= $game['id'] ?>">
                                    <button type="submit" name="action" value="add">🛒</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
</div>
<?php endif; ?>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const removeButtons = document.querySelectorAll('.wishlist-remove-btn'); // use a class

        removeButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const gameId = this.dataset.gameid;

                fetch('wishlist_action.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded'
                        },
                        body: `game_id=${gameId}&action=remove`
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.success) {
                            // Show flash message
                            const flash = document.getElementById('wishlist-flash');
                            flash.textContent = data.message;
                            flash.style.backgroundColor = '#f8d7da';
                            flash.style.color = '#721c24';
                            flash.style.borderLeft = '5px solid #dc3545';
                            flash.style.padding = '10px';
                            flash.style.marginTop = '15px';
                            flash.style.display = 'block';

                            setTimeout(() => flash.style.display = 'none', 3000);

                            // Optionally remove the row from table
                            const row = this.closest('tr');
                            const tbody = row.parentElement;
                            row.remove();

                            // After removing, check if tbody has no more rows
                            if (tbody.children.length === 0) {
                                // Remove the whole table
                                const table = document.querySelector('.wishlist-table');
                                if (table) table.remove();

                                // Show "empty" message
                                const container = document.querySelector('.wishlist-container');
                                const emptyMsg = document.createElement('p');
                                emptyMsg.textContent = 'Your wishlist is empty.';
                                emptyMsg.style.fontStyle = 'italic';
                                container.appendChild(emptyMsg);
                            }
                        }
                    });
            });
        });
    });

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