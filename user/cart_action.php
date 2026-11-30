<?php 
session_start();
require '../includes/db.php';

// Detect if it's an AJAX request
$isAjax = !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
          strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

if ($isAjax) {
    // Prevent any accidental HTML or whitespace from breaking JSON
    ob_clean();
    header('Content-Type: application/json');
} else {
    header('Content-Type: text/html');
}

if (!isset($_SESSION['user'])) {
    if ($isAjax) {
        echo json_encode(['success' => false, 'message' => 'Please log in first.']);
        exit;
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Please log in to continue.'];
        header('Location: ../login.php');
        exit;
    }
}

$userId = $_SESSION['user']['id'];
$gameId = isset($_POST['game_id']) ? (int)$_POST['game_id'] : 0;
$action = $_POST['action'] ?? 'add'; // 'add' or 'remove'

// ADD TO CART
if ($action === 'add') {
    $stmt = $pdo->prepare("SELECT id FROM cart WHERE user_id = ? AND game_id = ?");
    $stmt->execute([$userId, $gameId]);

    if (!$stmt->fetch()) {
        $insert = $pdo->prepare("INSERT INTO cart (user_id, game_id, created_at, updated_at) VALUES (?, ?, NOW(), NOW())");
        $insert->execute([$userId, $gameId]);

        if ($isAjax) {
            echo json_encode(['success' => true, 'message' => 'Game added to Cart.']);
        } else {
            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Game added to Cart.'];
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        }
    } else {
        if ($isAjax) {
            echo json_encode(['success' => false, 'message' => 'Game already in Cart.']);
        } else {
            $_SESSION['flash'] = ['type' => 'info', 'message' => 'Game already in Cart.'];
            header('Location: ' . $_SERVER['HTTP_REFERER']);
        }
    }
    exit;
}

// REMOVE FROM CART
if ($action === 'remove') {
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ? AND game_id = ?");
    $stmt->execute([$userId, $gameId]);

    if ($isAjax) {
        echo json_encode(['success' => true, 'message' => 'Game removed from Cart.']);
    } else {
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Game removed from cart.'];
        header('Location: ' . $_SERVER['HTTP_REFERER']);
    }
    exit;
}