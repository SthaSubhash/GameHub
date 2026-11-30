<?php
function getRecommendedGames(PDO $pdo, int $userId, int $limit = 6): array {
    // Get all genres
    $genres = $pdo->query("SELECT id, name FROM genres")->fetchAll(PDO::FETCH_KEY_PAIR);

    // Get all games and their genres
    $stmt = $pdo->query("
        SELECT g.id AS game_id, gg.genre_id
        FROM games g
        JOIN game_genres gg ON g.id = gg.game_id
    ");
    $gameGenreMap = [];
    foreach ($stmt as $row) {
        $gameId = $row['game_id'];
        $genreId = $row['genre_id'];
        if (!isset($gameGenreMap[$gameId])) {
            $gameGenreMap[$gameId] = array_fill_keys(array_keys($genres), 0);
        }
        $gameGenreMap[$gameId][$genreId] = 1;
    }

    // Build user vector from wishlist and cart
    $userVector = array_fill_keys(array_keys($genres), 0);
    $userGamesStmt = $pdo->prepare("
        SELECT game_id FROM wishlist WHERE user_id = ?
        UNION
        SELECT game_id FROM cart WHERE user_id = ?
    ");
    $userGamesStmt->execute([$userId, $userId]);
    $userGameIds = $userGamesStmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($userGameIds as $gameId) {
        if (isset($gameGenreMap[$gameId])) {
            foreach ($gameGenreMap[$gameId] as $genreId => $value) {
                $userVector[$genreId] += $value;
            }
        }
    }

    // Normalize user vector
    $length = sqrt(array_sum(array_map(fn($v) => $v * $v, $userVector)));
    if ($length > 0) {
        foreach ($userVector as $key => $val) {
            $userVector[$key] = $val / $length;
        }
    }

    // Compute cosine similarity
    $similarities = [];
    foreach ($gameGenreMap as $gameId => $vector) {
        if (in_array($gameId, $userGameIds)) continue;

        $dotProduct = 0;
        $magnitudeGame = 0;

        foreach ($vector as $genreId => $val) {
            $dotProduct += $val * $userVector[$genreId];
            $magnitudeGame += $val * $val;
        }

        $magnitudeGame = sqrt($magnitudeGame);
        $cosine = ($magnitudeGame > 0) ? ($dotProduct / $magnitudeGame) : 0;

        $similarities[$gameId] = $cosine;
    }

    arsort($similarities);
    $topGameIds = array_slice(array_keys($similarities), 0, $limit);

    if (!empty($topGameIds)) {
        $placeholders = implode(',', array_fill(0, count($topGameIds), '?'));
        $stmt = $pdo->prepare("SELECT * FROM games WHERE id IN ($placeholders)");
        $stmt->execute($topGameIds);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    return $pdo->query("SELECT * FROM games ORDER BY RAND() LIMIT $limit")->fetchAll(PDO::FETCH_ASSOC);
}
?>