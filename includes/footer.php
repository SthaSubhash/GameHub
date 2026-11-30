<footer class="site-footer">
    <div class="footer-content">
        <div class="footer-logo">
            <h3><a href="index.php">🎮 GameHub</a></h3>
            <p>&copy; <?= date('Y') ?> GameHub. All rights reserved.</p>
        </div>

        <div class="footer-links">
            <a href="index.php">Home</a>
            <a href="user/browse.php">Browse</a>
            <a href="user/wishlist.php">Wishlist</a>
            <a href="user/cart.php">Cart</a>            
            <a href="user/my_games.php">My Games</a>
            <!-- <button id="darkModeToggle" class="button">🌙 Toggle Dark Mode</button> -->
        </div>

        <div class="footer-socials">
            <a href="https://youtu.be/dQw4w9WgXcQ?si=VCTrCfiwtl5BzvDj">Twitter</a>
            <a href="https://youtu.be/dQw4w9WgXcQ?si=VCTrCfiwtl5BzvDj">Instagram</a>
            <a href="https://youtu.be/dQw4w9WgXcQ?si=VCTrCfiwtl5BzvDj">Discord</a>
        </div>
    </div>
</footer>

<script>
    // document.addEventListener('DOMContentLoaded', function() {
    //     const toggle = document.getElementById('darkModeToggle');
    //     const body = document.body;

    //     // Function to update button text/icon
    //     function updateToggleLabel(isDark) {
    //         toggle.innerText = isDark ? '☀️ Toggle Light Mode' : '🌙 Toggle Dark Mode';
    //     }

    //     // Check if dark mode was enabled
    //     const isDark = localStorage.getItem('darkMode') === 'enabled';
    //     if (isDark) {
    //         body.classList.add('dark-mode');
    //     }

    //     updateToggleLabel(isDark); // Set correct label on load

    //     toggle.addEventListener('click', () => {
    //         const currentlyDark = body.classList.toggle('dark-mode');
    //         localStorage.setItem('darkMode', currentlyDark ? 'enabled' : 'disabled');
    //         updateToggleLabel(currentlyDark);
    //     });
    // });
</script>