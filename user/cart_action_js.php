<?php
session_start();
require '../includes/db.php';

header('Content-Type: application/json');

// Must be logged in
if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in to add games to cart.']);
    exit;
}

$userId = $_SESSION['user']['id'];
$gameId = isset($_POST['game_id']) ? (int)$_POST['game_id'] : 0;

// Basic validation
if (!$gameId) {
    echo json_encode(['success' => false, 'message' => 'Invalid game ID.']);
    exit;
}

// Check if already in cart
$check = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND game_id = ?");
$check->execute([$userId, $gameId]);

if ($check->fetch()) {
    echo json_encode(['success' => false, 'message' => 'Game already in Cart.']);
} else {
    // Insert into cart
    $insert = $pdo->prepare("INSERT INTO cart (user_id, game_id, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
    $insert->execute([$userId, $gameId]);
    echo json_encode(['success' => true, 'message' => 'Game added to Cart.']);
}