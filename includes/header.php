<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user']);
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head>

<nav>
    <div class="logo"><a href="index.php">🎮 GameHub</a></div>
    <a href="index.php">Home</a>
    <a href="user/browse.php">Browse</a>
    <a href="user/wishlist.php">Wishlist</a>
    <?php
    $cartCount = 0;
    if (isset($_SESSION['user'])) {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM cart WHERE user_id = ?");
        $stmt->execute([$_SESSION['user']['id']]);
        $cartCount = $stmt->fetchColumn();
    }
    ?>
    <a href="user/cart.php" class="cart-link">
        🛒<span class="cart-count">(<?= $cartCount ?>)</span>
    </a>
    <a href="user/my_games.php">My Games</a>

    <form action="user/search.php" method="GET">
        <input type="text" name="q" placeholder="Search...">
    </form>

    <button id="darkModeToggle" class="button" style="font-size: x-large;">🌙</button>
    <?php if (isset($_SESSION['user'])): ?>
        <a href="user/user_detail.php">Welcome, <?= htmlspecialchars($_SESSION['user']['UserName']) ?> </a> &nbsp;| <a href="logout.php" onclick="return confirm('Are you sure?')">Logout</a>
    <?php else: ?>
        <a href="login.php">Login </a> | <a href="register.php">Register</a>
    <?php endif; ?>
</nav>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggle = document.getElementById('darkModeToggle');
        const body = document.body;

        // Function to update button text/icon
        function updateToggleLabel(isDark) {
            toggle.innerText = isDark ? '☀️' : '🌙';
        }

        // Check if dark mode was enabled
        const isDark = localStorage.getItem('darkMode') === 'enabled';
        if (isDark) {
            body.classList.add('dark-mode');
        }

        updateToggleLabel(isDark); // Set correct label on load

        toggle.addEventListener('click', () => {
            const currentlyDark = body.classList.toggle('dark-mode');
            localStorage.setItem('darkMode', currentlyDark ? 'enabled' : 'disabled');
            updateToggleLabel(currentlyDark);
        });
    });
</script>