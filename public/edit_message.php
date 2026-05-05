<?php
session_start();
require_once __DIR__ . '/../src/config/db.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_SESSION['userid'])) {
    echo json_encode(['success' => false, 'message' => 'Ungültige Anfrage']);
    exit;
}

$messageId = $_POST['messageId'] ?? null;
$newText   = trim($_POST['newText'] ?? '');

if (!$messageId || $newText === '') {
    echo json_encode(['success' => false, 'message' => 'Daten fehlen']);
    exit;
}

$pdo = getDBConnection();
// prüfen, ob der User Eigentümer ist
$stmt = $pdo->prepare("SELECT userid FROM message WHERE mekey = ?");
$stmt->execute([$messageId]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// Adminrechte laden
$stmt = $pdo->prepare("SELECT Rechte_alg FROM users WHERE ukey = ?");
$stmt->execute([$_SESSION['userid']]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

$isAdmin = $user && $user['Rechte_alg'] == 6;
$isOwner = $row && $row['userid'] == $_SESSION['userid'];

if (!$isOwner && !$isAdmin) {
    echo json_encode([
        'success' => false,
        'message' => 'Keine Berechtigung'
    ]);
    exit;
}

// Update ausführen
$upd = $pdo->prepare("UPDATE message SET content = ? WHERE mekey = ?");
$upd->execute([$newText, $messageId]);

if ($upd->rowCount()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Update fehlgeschlagen']);
}
