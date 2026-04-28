<?php
session_start();

require_once __DIR__ . '/../../src/config/db.php';

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// DB
$pdo = getDBConnection();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: {$basePath}/../index.php?page=admin&adminBtn=btn-block");
    exit;
}

$username = trim($_POST['username'] ?? '');

// kein input
if ($username === '') {
    header("Location: {$basePath}/../index.php?page=admin&adminBtn=btn-block&error=empty");
    exit;
}

// user holen
$stmt = $pdo->prepare("SELECT ukey FROM users WHERE username = ?");
$stmt->execute([$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    header("Location: {$basePath}/../index.php?page=admin&adminBtn=btn-block&error=not_found");
    exit;
}



$action = $_POST['action'] ?? 'block';

if ($action === 'block') {
    $stmt = $pdo->prepare("UPDATE users SET `Block` = 1 WHERE ukey = ?");
    $stmt->execute([$user['ukey']]);

    header("Location: {$basePath}/../index.php?page=admin&adminBtn=btn-block&success=blocked");
    exit;

} elseif ($action === 'unblock') {
    $stmt = $pdo->prepare("UPDATE users SET `Block` = 0 WHERE ukey = ?");
    $stmt->execute([$user['ukey']]);

    header("Location: {$basePath}/../index.php?page=admin&adminBtn=btn-block&success=unblocked");
    exit;
}