<?php
require '../includes/db.php';

$email = 'admin@example.com';
$plainPassword = 'admin123';

$hashedPassword = password_hash($plainPassword, PASSWORD_DEFAULT);

$stmt = $pdo->prepare("INSERT INTO admin (email, password) VALUES (?, ?)");
$stmt->execute([$email, $hashedPassword]);

echo "Admin created.";
?>