<?php
session_start();

require 'db.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$passwordMd5 = md5($password);

$stmt = $pdo->prepare('SELECT username FROM users WHERE username = ? AND password = ? LIMIT 1');
$stmt->execute([$username, $passwordMd5]);
$user = $stmt->fetch();

if ($user) {
    $_SESSION['admin'] = $user['username'];
    header('Location: index.php');
    exit;
}

header('Location: login.php?error=1');
exit;
