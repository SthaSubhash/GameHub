<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user']['id'];

// ✅ Step 1: Get cart games for the current user
$stmt = $pdo->prepare("
    SELECT g.id, g.Title
    FROM cart c
    JOIN games g ON c.game_id = g.id
    WHERE c.user_id = ?
");
$stmt->execute([$userId]);
$games = $stmt->fetchAll();

// ✅ Step 2: If cart is empty, redirect back
if (count($games) === 0) {
    header('Location: cart.php');
    exit;
}

// ✅ Step 3: Prepare insert & delete statements
$insertStmt = $pdo->prepare("INSERT INTO purchases (receipt_id, user_id, game_id, purchased_at) VALUES (?, ?, ?, NOW())");
$deleteStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND game_id = ?");

// ✅ Step 4: Process each game
foreach ($games as $game) {
    if (!isset($game['id'])) continue; // Skip if missing

    $receiptId = uniqid('order_');
    $insertStmt->execute([$receiptId, $userId, $game['id']]);
    $deleteStmt->execute([$userId, $game['id']]);
}

// ✅ Step 5: Redirect to thank you page
header('Location: thank_you.php');
exit;
