<?php
session_start();
require '../includes/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in.']);
    exit;
}

$userId = $_SESSION['user']['id'];
$gameId = isset($_POST['game_id']) ? (int)$_POST['game_id'] : 0;
$action = $_POST['action'] ?? '';

$stmt = $pdo->prepare("SELECT id FROM games WHERE id = ?");
$stmt->execute([$gameId]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Invalid game.']);
    exit;
}

if ($action === 'add') {
    $stmt = $pdo->prepare("INSERT IGNORE INTO wishlist (user_id, game_id, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
    $stmt->execute([$userId, $gameId]);
    echo json_encode(['success' => true, 'action' => 'added', 'message' => 'Game added to Wishlist.']);
} elseif ($action === 'remove') {
    $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND game_id = ?");
    $stmt->execute([$userId, $gameId]);
    echo json_encode(['success' => true, 'action' => 'removed', 'message' => 'Game removed from Wishlist.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid action.']);
}