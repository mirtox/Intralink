<?php
session_start();                                             // Session starten

require_once __DIR__ . '/../src/config/db.php';             // DB-Konfiguration laden
$pdo    = getDBConnection();                                 // PDO-Instanz
$userId = $_SESSION['userid'] ?? null;                       // eingeloggter User

header('Content-Type: application/json; charset=utf-8');     // JSON-Response

// --- 1) Prüfen, ob User eingeloggt ist ----------------------
if (!$userId) {
    http_response_code(401);
    
    echo json_encode(['success'=> false, 'message'=> 'Bitte zuerst einloggen.']);
    exit;
}



// --- 2) Request-Daten einlesen ------------------------------
$input = $_POST;
$action    = $input['action']    ?? null;
$messageId = (int)($input['messageId'] ?? 0);
$content   = $_POST['content'] ?? null;

if (!$action || $messageId <= 0) {
    http_response_code(400);
    
    echo json_encode(['success'=> false, 'message'=> 'Ungültige Anfrage.']);
    exit;
}

// --- 3) Switch über die Aktion ------------------------------
switch ($action) {

  // --- Like / Dislike ----------------------------------------
  case 'like':
    // 3.1) prüfen, ob bereits geliked
    $stmt = $pdo->prepare(
      "SELECT 1 FROM message_like WHERE messageid = ? AND userid = ?"
    );
    $stmt->execute([$messageId, $userId]);

    if ($stmt->fetch()) {
      // 3.2) Like entfernen (Dislike)
      $pdo->prepare(
        "DELETE FROM message_like WHERE messageid = ? AND userid = ?"
      )->execute([$messageId, $userId]);

    } else {
      // 3.3) neuen Like setzen
      $pdo->prepare(
        "INSERT INTO message_like (messageid, userid) VALUES (?, ?)"
      )->execute([$messageId, $userId]);
    }

    // 3.4) aktualisierte Like-Anzahl holen
    $countStmt = $pdo->prepare(
      "SELECT COUNT(*) FROM message_like WHERE messageid = ?"
    );
    $countStmt->execute([$messageId]);
    $likeCount = (int)$countStmt->fetchColumn();

    // 3.5) Response zurückgeben
    
    echo json_encode(['success'=> true, 'likeCount'=> $likeCount]);
    exit;

  // --- Nachricht editieren ----------------------------------
case 'edit':

    $newContent = trim($input['content'] ?? '');

    if ($newContent === '') {
        http_response_code(422);
        echo json_encode([
            'success' => false,
            'message' => 'Text darf nicht leer sein.'
        ]);
        exit;
    }

    // Nachricht laden
    $stmt = $pdo->prepare("SELECT userid FROM message WHERE mekey = ?");
    $stmt->execute([$messageId]);
    $message = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$message) {
        echo json_encode([
            'success' => false,
            'message' => 'Nachricht nicht gefunden.'
        ]);
        exit;
    }

    // Userrechte laden
    $stmt = $pdo->prepare("SELECT Rechte_alg FROM users WHERE ukey = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $isAdmin = $user && $user['Rechte_alg'] == 6;
    $isOwner = $message['userid'] == $userId;

    // Prüfen ob bearbeiten erlaubt
    if (!$isOwner && !$isAdmin) {
        echo json_encode([
            'success' => false,
            'message' => 'Keine Berechtigung.'
        ]);
        exit;
    }

    // Update durchführen
    $update = $pdo->prepare(
        "UPDATE message SET content = ? WHERE mekey = ?"
    );

    $update->execute([$newContent, $messageId]);

    echo json_encode([
        'success' => true,
        'content' => $newContent
    ]);
    exit;

  // --- Nachricht löschen ------------------------------------
  case 'delete':

    $stmt = $pdo->prepare("SELECT userid FROM message WHERE mekey = ?");
    $stmt->execute([$messageId]);
    $message = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$message) {
        
        echo json_encode(['success' => false, 'message' => 'Nicht gefunden']);
        exit;
    }

    $stmt = $pdo->prepare("SELECT Rechte_alg FROM users WHERE ukey = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $isAdmin = $user && $user['Rechte_alg'] == 6;
    $isOwner = $message['userid'] == $userId;

    if (!$isOwner && !$isAdmin) {
        
        echo json_encode(['success' => false, 'message' => 'Keine Berechtigung']);
        exit;
    }

    $del = $pdo->prepare("DELETE FROM message WHERE mekey = ?");
    $del->execute([$messageId]);

    
    echo json_encode(['success' => true]);
    exit;

  // --- unbekannte Aktion ------------------------------------
  default:
    http_response_code(400);
    
    echo json_encode(['success'=> false, 'message'=> 'Aktion nicht erlaubt.']);
    exit;
}
