<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';

// Datenbankverbindung aufbauen
$pdo = getDBConnection();

// Nur POST-Anfragen zulassen
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $messageId = $_POST['messageId'] ?? null;

    // Prüfen, ob eine Nachricht-ID übermittelt wurde
    if (!$messageId) {
        echo json_encode(["success" => false, "message" => "Nachricht-ID fehlt."]);
        exit;
    }

    // Debug: Nachricht-ID loggen
    error_log("Nachricht löschen – ID: " . $messageId);

    // Nachricht abrufen
    $stmt = $pdo->prepare("SELECT userid FROM message WHERE mekey = ?");
    $stmt->execute([$messageId]);
    $message = $stmt->fetch(PDO::FETCH_ASSOC);

    

    // Rechte abrufen
    $stmt = $pdo->prepare("SELECT Rechte_alg FROM users WHERE ukey = ?");
    $stmt->execute([$_SESSION['userid']]);
    $user = $stmt->fetch();

    $isAdmin = $user['Rechte_alg'] == 6;

    // Prüfen, ob die Nachricht existiert
    if (!$message) {
        echo json_encode(["success" => false, "message" => "Nachricht nicht gefunden."]);
        error_log("Nachricht nicht gefunden: ID " . $messageId);
        exit;
    }

    $isOwner = $message['userid'] == $_SESSION['userid'];

    // Prüfen, ob der eingeloggte Benutzer der Eigentümer ist
    if (!$isOwner && !$isAdmin) {
        echo json_encode(["success" => false, "message" => "Du darfst diese Nachricht nicht löschen."]);
        error_log("Keine Berechtigung zum Löschen: User-ID stimmt nicht.");
        exit;
    }

    // Nachricht löschen
    $stmt = $pdo->prepare("DELETE FROM message WHERE mekey = ?");
    $stmt->execute([$messageId]);

    // Erfolg oder Fehler zurückgeben
    if ($stmt->rowCount() > 0) {
        echo json_encode(["success" => true, "message" => "Nachricht erfolgreich gelöscht."]);
        error_log("Nachricht erfolgreich gelöscht: ID " . $messageId);
    } else {
        echo json_encode(["success" => false, "message" => "Fehler beim Löschen der Nachricht."]);
        error_log("Fehler beim Löschen: ID " . $messageId);
    }

    exit;
}
?>
