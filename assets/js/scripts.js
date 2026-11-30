// Truncate long text with ellipsis (if not using CSS text-overflow)
document.querySelectorAll(".game-card h4").forEach((el) => {
    const maxLen = 25;
    if (el.textContent.length > maxLen) {
        el.textContent = el.textContent.slice(0, maxLen) + "...";
    }
});

// Wishlist button action
document.querySelectorAll(".wishlist-btn").forEach(btn => {
    btn.addEventListener("click", () => {
        const gameId = btn.dataset.gameid;

        fetch(`/wishlist_action.php?game_id=${gameId}`)
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    btn.textContent = "Wishlisted";
                    btn.disabled = true;
                } else {
                    alert(data.message || "Failed to add to wishlist.");
                }
            });
    });
});

// Simple search bar (optional client-side fallback)
document.querySelector("#search-input")?.addEventListener("input", function () {
    const keyword = this.value.toLowerCase();
    document.querySelectorAll(".game-card").forEach(card => {
        const title = card.querySelector("h4").textContent.toLowerCase();
        card.style.display = title.includes(keyword) ? "block" : "none";
    });
});