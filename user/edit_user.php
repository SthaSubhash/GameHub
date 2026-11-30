<?php
require '../includes/db.php';
include 'header.php';

$id = $_SESSION['user']['id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $uname = $_POST['uname'];

  $stmt = $pdo->prepare("UPDATE users SET UserName=? WHERE id=?");
  $stmt->execute([$uname, $id]);

  // Update session so it reflects new username
  $_SESSION['user']['UserName'] = $uname;

  // ✅ Set the flash message
  $_SESSION['flash'] = [
    'type' => 'success',
    'message' => 'Username successfully updated.'
  ];

  header("Location: user_detail.php");
  exit;
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>

<h2>
  <center>Update User</center>
</h2>
<form method="POST">
  <label>Username: <input name="uname" value="<?= htmlspecialchars($user['UserName']) ?>"></label><br><br>
  <button type="submit">Update</button>
</form>

<?php include 'footer.php'; ?>