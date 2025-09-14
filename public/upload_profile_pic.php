<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';

// Benutzer muss eingeloggt sein
if (!isset($_SESSION['userid'])) {
    header("Location: /index.php?page=login");
    exit;
}

$pdo = getDBConnection();
$userid = $_SESSION['userid'];

// Wenn eine Datei hochgeladen wurde
if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {

    // Verzeichnis für Profilbilder definieren (relativ zu diesem Skript)
    $uploadDir = __DIR__ . '/../public/img/profiles/';

    // Verzeichnis anlegen, falls es noch nicht existiert
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Datei-Informationen vorbereiten
    $originalFilename = basename($_FILES['profile_pic']['name']);
    $extension = strtolower(pathinfo($originalFilename, PATHINFO_EXTENSION));

    // Erlaubte Bildtypen prüfen
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($extension, $allowedExtensions)) {
        echo "Nur JPG, JPEG, PNG oder GIF sind erlaubt.";
        exit;
    }

    // Neuer eindeutiger Dateiname
    $newFilename = "user_" . $userid . "_" . time() . "." . $extension;
    $targetFile = $uploadDir . $newFilename;

    // Datei verschieben (hochladen)
    if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $targetFile)) {
        // Pfad für Web-Zugriff (ohne /public)
        $profilePicPath = "img/profiles/" . $newFilename;

        // In DB speichern
        $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE ukey = ?");
        $stmt->execute([$profilePicPath, $userid]);
    } else {
        echo "Fehler beim Hochladen des Profilbilds.";
        exit;
    }
}

// Zurück zum Profil
header("Location: /index.php?page=profile&success=1");
exit;
?>
