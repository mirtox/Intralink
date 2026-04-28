<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';

function censorText(string $text, array $badWords): string {
    usort($badWords, fn($a, $b) => mb_strlen($b) - mb_strlen($a));

    foreach ($badWords as $word) {
        if ($word === '') continue;

        $escaped = preg_quote($word, '/');
        $replacement = str_repeat('*', mb_strlen($word));

        $text = preg_replace("/$escaped/i", $replacement, $text);
    }

    return $text;
}

// Antwort wird als JSON gesendet
header("Content-Type: application/json");

// Datenbank-Verbindung aufbauen
$pdo = getDBConnection();

// Nur POST-Anfragen akzeptieren
if ($_SERVER["REQUEST_METHOD"] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Ungültige Anfrage"]);
    exit;
}

// Ist der Benutzer eingeloggt?
if (!isset($_SESSION['userid'])) {
    echo json_encode(["success" => false, "message" => "Nicht eingeloggt"]);
    exit;
}

// Eingaben auslesen
$userId  = $_SESSION['userid'];
$chatId  = $_POST['chatid'] ?? null;
$content = trim($_POST['message'] ?? '');

// Eingabe filtern
$stmt = $pdo->query("SELECT word FROM filter");
$badWords = $stmt->fetchAll(PDO::FETCH_COLUMN) ?? [];

$content = censorText($content, $badWords);

// Pflichtfelder prüfen
if (empty($chatId) || empty($content)) {
    echo json_encode(["success" => false, "message" => "Nachricht und Chat-ID erforderlich"]);
    exit;
}

// Medien-Handling (optional)
$mediaPath = null;
if (isset($_FILES['media']) && $_FILES['media']['error'] === UPLOAD_ERR_OK) {
    // Debug-Logs
    error_log("🗂️ \$_FILES['media']: " . print_r($_FILES['media'], true));
    error_log("📑 Upload-Error-Code: " . $_FILES['media']['error']);

    $mediaFile  = $_FILES['media'];
    $fileExt    = strtolower(pathinfo($mediaFile['name'], PATHINFO_EXTENSION));
    $allowedImg = ['jpg', 'jpeg', 'png', 'gif'];
    $allowedVid = ['mp4', 'webm'];

    // Unterordner bestimmen
    if (in_array($fileExt, $allowedImg)) {
        $sub = 'images';
    } elseif (in_array($fileExt, $allowedVid)) {
        $sub = 'videos';
    } else {
        error_log("🚫 Nicht erlaubte Extension: $fileExt");
        echo json_encode(["success" => false, "message" => "Dateityp nicht erlaubt."]);
        exit;
    }

    // Upload-Verzeichnis im public-Ordner
    $uploadDir = __DIR__ . "/uploads/{$sub}/";
    error_log("📂 Upload-Verzeichnis: $uploadDir");
    error_log("🔄 Temp-Datei vorhanden? " . (file_exists($mediaFile['tmp_name']) ? 'ja' : 'nein'));

    // Ordner anlegen, falls nicht existiert
    if (!is_dir($uploadDir)) {
        if (!mkdir($uploadDir, 0777, true)) {
            error_log("❌ Ordner konnte nicht erstellt werden: $uploadDir");
            echo json_encode(["success" => false, "message" => "Serverfehler beim Erstellen des Upload-Verzeichnisses."]);
            exit;
        }
        error_log("✳️ Ordner erstellt: $uploadDir");
    }

    // Dateinamen generieren
    $filename = 'media_' . time() . '_' . rand(1000, 9999) . '.' . $fileExt;
    $fullPath = $uploadDir . $filename;
    error_log("➡️ Versuche, Datei zu verschieben: {$mediaFile['tmp_name']} → $fullPath");

    // Datei verschieben
    if (move_uploaded_file($mediaFile['tmp_name'], $fullPath)) {
        error_log("✅ Datei verschoben nach: $fullPath");
        $mediaPath = "uploads/{$sub}/{$filename}";
    } else {
        $err = error_get_last();
        error_log("❌ move_uploaded_file fehlgeschlagen: " . print_r($err, true));
        echo json_encode(["success" => false, "message" => "Upload der Datei fehlgeschlagen."]);
        exit;
    }
}

// Nachricht inkl. Medienpfad in die Datenbank einfügen
try {
    $stmt = $pdo->prepare(
        "INSERT INTO message (userid, chatid, sendendate, sendentime, content, media) VALUES (?, ?, CURDATE(), CURTIME(), ?, ?)"
    );
    $stmt->execute([$userId, $chatId, $content, $mediaPath]);

    echo json_encode(["success" => true, "message" => "Nachricht erfolgreich gesendet."]);
} catch (PDOException $e) {
    error_log("PDOException in send_message.php: " . $e->getMessage());
    echo json_encode(["success" => false, "message" => "Fehler beim Speichern: " . $e->getMessage()]);
}

exit;
