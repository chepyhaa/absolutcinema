<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? 0) != 1) {
    header('Location: login.php');
    exit;
}

$movie_id = $_GET['id'] ?? 0;

if ($movie_id) {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->prepare("DELETE FROM Movies WHERE id_movie = ?")->execute([$movie_id]);
}

header('Location: index.php');
exit;
?>