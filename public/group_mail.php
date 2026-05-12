<?php
session_start();

require_once __DIR__ . '/../src/config/db.php';

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// DB
$pdo = getDBConnection();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-gruppe");
    exit;
}

$announcement = trim($_POST['announcement_content'] ?? '');

// kein input
if ($announcement === '') {
    header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-gruppe&error=empty");
    exit;
}

// speichern
$stmt = $pdo->prepare("INSERT INTO announcement (content) VALUES (?)");
$stmt->execute([$announcement]);

header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-gruppe&success=added");
exit;