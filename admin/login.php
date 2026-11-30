<?php
session_start();
require '../includes/db.php';
if (isset($_SESSION['flash'])) {
    echo "<p class='flash'>" . htmlspecialchars($_SESSION['flash']) . "</p>";
    unset($_SESSION['flash']);
} 

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->execute([$email]);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin'] = [
            'id' => $admin['id'],
            'email' => $admin['email']
        ];
        header('Location: index.php');
        exit;
    }

    $errors[] = "Invalid credentials.";
}
?>

<head>
  <link rel="stylesheet" href="../assets/css/style.css">
  <script src="../assets/js/scripts.js" defer></script>
</head>

<h2><center>Admin Login</center></h2>
<?php foreach ($errors as $error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endforeach; ?>

<form method="POST">
    <label>Email: <input type="email" name="email" required></label><br>
    <label>Password: <input type="password" name="password" required></label><br>
    <center><button type="submit">Login</button></center>
</form>