<?php
require '../includes/db.php';
session_start();
$id = $_GET['id'];
$stmt = $pdo->prepare("DELETE FROM games WHERE id = ?");
$stmt->execute([$id]);
header("Location: gamelists.php");
