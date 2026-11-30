<?php
require '../includes/db.php';
session_start();
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM genres WHERE id = ?");
$stmt->execute([$id]);
$_SESSION['flash'] = "The given genre has been deleted.";
header("Location: genre.php");
