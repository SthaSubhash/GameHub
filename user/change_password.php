<?php
session_start();
require '../includes/db.php';

if (!isset($_SESSION['user'])) {
    header('Location: ../login.php');
    exit;
}

$userId = $_SESSION['user']['id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current = $_POST['current_password'];
    $new = $_POST['new_password'];
    $confirm = $_POST['confirm_password'];

    if ($new !== $confirm) {
        $errors[] = "New passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $currentHash = $stmt->fetchColumn();

        if (!password_verify($current, $currentHash)) {
            $errors[] = "Current password is incorrect.";
        } elseif (password_verify($new, $currentHash)) {
            $errors[] = "New password must be different from the current one.";
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password = ?, updated_at = NOW() WHERE id = ?");
            $update->execute([$newHash, $userId]);

            $_SESSION['flash'] = ['type' => 'success', 'message' => 'Password updated successfully!'];
            header('Location: user_detail.php');
            exit;
        }
    }
}
?>

<?php include 'header.php'; ?>

<div class="form-container">
  <center><h2>Change Password</h2></center>

  <?php if (!empty($errors)): ?>
    <?php foreach ($errors as $err): ?>
      <p class="flash-error"><?= htmlspecialchars($err) ?></p>
    <?php endforeach; ?>
  <?php endif; ?>

  <form method="POST">
    <label>Current Password:<br>
      <input type="password" name="current_password" required>
    </label><br>
    <label>New Password:<br>
      <input type="password" name="new_password" required>
    </label><br>
    <label>Confirm New Password:<br>
      <input type="password" name="confirm_password" required>
    </label><br><br>
    <button type="submit" class="button">Update Password</button>
  </form>
</div>

<?php include 'footer.php'; ?>