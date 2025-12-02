<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';

header('Content-Type: application/json'); // JSON-Antwort an den Client

$pdo = getDBConnection(); // Verbindung zur Datenbank

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo json_encode([
        "success" => false,
        "error" => "Ungültige Anfrage"
    ]);
    exit;
}

// Eingaben abrufen und bereinigen
$username = trim($_POST["username"] ?? '');
$password = $_POST["password"] ?? '';
$email    = trim($_POST["email"] ?? '');
$class    = trim($_POST["class"] ?? '');
$region   = trim($_POST["region"] ?? '');
$adress   = trim($_POST["adress"] ?? '');
$mfa      = trim($_POST["mfa"] ?? ''); // optional

// Eingabevalidierung
if (empty($username) || empty($password) || empty($email) || empty($class) || empty($region) || empty($adress)) {
    echo json_encode([
        "success" => false,
        "error" => "Bitte fülle alle Pflichtfelder aus."
    ]);
    exit;
}

// Prüfen, ob Benutzername oder E-Mail schon existiert
$check = $pdo->prepare("SELECT COUNT(*) FROM users WHERE username = ? OR email = ?");
$check->execute([$username, $email]);
if ($check->fetchColumn() > 0) {
    echo json_encode([
        "success" => false,
        "error" => "Benutzername oder E-Mail ist bereits vergeben."
    ]);
    exit;
}

// Passwort sicher hashen
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Klasse ggf. hinzufügen (wenn sie nicht existiert)
$classid = null;
if (!empty($class)) {
    $classCheck = $pdo->prepare("SELECT clkey FROM class WHERE classname = ?");
    $classCheck->execute([$class]);
    $classid = $classCheck->fetchColumn();

    if (!$classid) {
        $insertClass = $pdo->prepare("INSERT INTO class (classname) VALUES (?)");
        $insertClass->execute([$class]);
        $classid = $pdo->lastInsertId();
    }
}

// Benutzer einfügen
$stmt = $pdo->prepare("
    INSERT INTO users (username, password, email, classid, mfatoken)
    VALUES (?, ?, ?, ?, ?)
");

$success = $stmt->execute([
    $username,
    $hashedPassword,
    $email,
    $classid,
    $mfa ?: null // Falls leer, dann NULL
]);

if ($success) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => "Fehler bei der Registrierung."]);
}
?>
