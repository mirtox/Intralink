<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../vendor/autoload.php';

// === Basis-Pfad definieren (lokal vs. live)
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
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
$mfaactive = ($_POST['new_mfa'] == "1") ? 1 : 0;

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

$updateFields = [];
$params = [];

if (!empty($newRegion)) {

    $stmtRegion = $pdo->prepare("SELECT id FROM Region WHERE LOWER(Region) = LOWER(?)");
    $stmtRegion->execute([$newRegion]);
    $region = $stmtRegion->fetch(PDO::FETCH_ASSOC);

    if ($region) {
        $regionId = $region['id'];
    } else {
        $insertRegion = $pdo->prepare("INSERT INTO Region (Region) VALUES (?)");
        $insertRegion->execute([$newRegion]);
        $regionId = $pdo->lastInsertId();
    }

    $updateFields[] = "Region_id = ?";
    $params[] = (int)$regionId;   
}

if (!empty($newAdress)) {
    $updateFields[] = "Adresse = ?";
    $params[] = $newAdress;
}

if (!empty($newPlang)) {

    // prüfen ob Sprache existiert
    $stmtLang = $pdo->prepare(
        "SELECT id FROM ProgrammierSprachen WHERE LOWER(Sprachen) = LOWER(?)"
    );
    $stmtLang->execute([$newPlang]);
    $language = $stmtLang->fetch(PDO::FETCH_ASSOC);

    if ($language) {
        $languageId = $language['id'];
    } else {
        // neu anlegen
        $insertLang = $pdo->prepare(
            "INSERT INTO ProgrammierSprachen (Sprachen) VALUES (?)"
        );
        $insertLang->execute([$newPlang]);
        $languageId = $pdo->lastInsertId();
    }
    $updateFields[] = "ProgSprache = ?";
    $params[] = $languageId;
}


    $updateFields[] = "MFA = ?";
    $params[] = $mfaactive;


if (!empty($updateFields)) {
    $params[] = $userid;
    $sql = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE ukey = ?"; // Replace 'id' with the correct column name
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
}

header("Location: {$basePath}/index.php?page=settings&success=1");

exit;
