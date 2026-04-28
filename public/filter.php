<?php
session_start();

require_once __DIR__ . '/../src/config/db.php';

$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

// DB
$pdo = getDBConnection();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-filter");
    exit;
}

$word = trim($_POST['badword'] ?? '');

// kein input
if ($word === '') {
    header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-filter&error=empty");
    exit;
}

// optional: alles lowercase
$word = strtolower($word);

// prüfen ob schon vorhanden
$stmt = $pdo->prepare("SELECT Id FROM filter WHERE word = ?");
$stmt->execute([$word]);

if ($stmt->fetch()) {
    header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-filter&error=exists");
    exit;
}

// speichern
$stmt = $pdo->prepare("INSERT INTO filter (word) VALUES (?)");
$stmt->execute([$word]);

header("Location: {$basePath}/index.php?page=admin&adminBtn=btn-filter&success=added");
exit;