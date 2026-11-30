<?php
require '../includes/db.php';
include 'header.php';

if (isset($_SESSION['flash'])): ?>
  <p class="flash-<?= $_SESSION['flash']['type'] ?>">
    <?= htmlspecialchars($_SESSION['flash']['message']) ?>
  </p>
  <?php unset($_SESSION['flash']); ?>
<?php endif;


$id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();
?>

<head>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="../assets/js/scripts.js" defer></script>
</head>
<br>
<?php if (!empty($flash) && !empty($flash['message'])): ?>
    <div id="php-flash" class="flash <?= $flash['type'] ?>">
        <?= htmlspecialchars($flash['message']) ?>
    </div>
<?php endif; ?>
<br>
<center>
    <div class="game-card">
        <h2>
            <center>User Details</center>
        </h2>
        <p><strong>ID:</strong> <?= $user['id'] ?></p>
        <p><strong>Username:</strong> <?= htmlspecialchars($user['UserName']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
        <p><strong>Created At:</strong> <?= $user['created_at'] ?></p>
        <a href="edit_user.php?id=<?= $user['id'] ?>" class="button">Edit</a><br>
        <a href="change_password.php" class="button">Change Password</a>
    </div>
</center>

<?php include 'footer.php'; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const flash = document.getElementById('php-flash');
        if (flash) {
            setTimeout(() => {
                flash.style.opacity = '0';
                setTimeout(() => flash.remove(), 500);
            }, 3000);
        }
    });
</script>