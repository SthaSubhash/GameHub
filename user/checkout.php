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
    SELECT g.id, g.Title, g.price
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

// ✅ Step 3: Prepare insert & delete statements (now includes price!)
$insertStmt = $pdo->prepare("
    INSERT INTO purchases (receipt_id, user_id, game_id, price, purchased_at) 
    VALUES (?, ?, ?, ?, NOW())
");
$deleteStmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND game_id = ?");

// ✅ Step 4: Process each game
$receiptId = uniqid('order_'); // Generate once for the whole transaction

foreach ($games as $game) {
    if (!isset($game['id'])) continue;

    $insertStmt->execute([
        $receiptId,
        $userId,
        $game['id'],
        $game['price']  // 💰 Save the price at the time of purchase
    ]);

    $deleteStmt->execute([$userId, $game['id']]);
}

// ✅ Step 5: Redirect to thank you page
header('Location: thank_you.php');
exit;