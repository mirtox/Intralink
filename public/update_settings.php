<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

// === Basis-Pfad definieren (lokal vs. live)
$basePath = '/Iso-Chat/public';
if ($_SERVER['HTTP_HOST'] === 'g1.cfserver.ch') {
    $basePath = '';
}

if (!isset($_SESSION['userid'])) {
    header("Location: {$basePath}/index.php?page=login");
    exit;
}

// Initialize the database connection
$pdo = getDBConnection();

$userid       = $_SESSION['userid'];
$newPassword  = trim($_POST['new_password'] ?? "");
$newUsername  = trim($_POST['new_username'] ?? "");
$newEmail     = trim($_POST['new_email'] ?? "");
$newTelephone = trim($_POST['new_telephone'] ?? "");
$newStudy = trim($_POST['new_study'] ?? "");
$newRegion = trim($_POST['new_region'] ?? "");
$newAdress = trim($_POST['new_adress'] ?? "");
$newPlang = trim($_POST['new_plang'] ?? "");

// Fetch the user from the database
$stmt = $pdo->prepare("SELECT * FROM users WHERE ukey = ?"); // Replace 'id' with the correct column name, e.g., 'ukey'
$stmt->execute([$userid]);
$user = $stmt->fetch();

if (!$user) {
    header("Location: {$basePath}/index.php?page=error");
    exit;
}

// Update user data
$updateFields = [];
$params = [];

if (!empty($newUsername)) {
    $updateFields[] = "username = ?";
    $params[] = $newUsername;
}
if (!empty($newPassword)) {
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $updateFields[] = "password = ?";
    $params[] = $hashedPassword;
}
if (!empty($newEmail)) {
    $updateFields[] = "email = ?";
    $params[] = $newEmail;
}
if (!empty($newTelephone)) {
    $updateFields[] = "telephone = ?";
    $params[] = $newTelephone;
}

if (!empty($newStudy)) {
    $updateFields[] = "Studiengang = ?";
    $params[] = $newStudy;
}

if (!empty($newRegion)) {
    $updateFields[] = "Region = ?";
    $params[] = $newRegion;
}

if (!empty($newAdress)) {
    $updateFields[] = "Adresse = ?";
    $params[] = $newAdress;
}

if (!empty($newPlang)) {
    $updateFields[] = "Programmiersprache = ?";
    $params[] = $newPlang;
}

if (!empty($updateFields)) {
    $params[] = $userid;
    $sql = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE ukey = ?"; // Replace 'id' with the correct column name
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

header("Location: {$basePath}/index.php?page=settings&success=1");
exit;
