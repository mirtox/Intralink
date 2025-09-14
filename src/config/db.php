<?php
function getDBConnection() {
    // Erkennen, ob wir lokal (XAMPP) oder auf dem Live-Server sind
    $host = $_SERVER['HTTP_HOST'] ?? '';
    $isLocal = in_array($host, ['localhost', 'iso-chat.local', 'fussball.local']);

    if ($isLocal) {
        // **Entwicklungs-Datenbank**
        $dbHost = 'Intralink_Chat_mysql_db_test';
        $dbName = 'Intralink_Chat_Olten';
        $dbUser = 'user';
        $dbPass = 'secret';

    } else {
        // **Live-Datenbank**
        $dbHost = 'localhost';             // ggf. anderer Hostname
        $dbName = 'dragonwebsql3';
        $dbUser = 'dragonwebsql3';
        $dbPass = '?HLx7$Amq3&a9fY!';
    }

    $dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $dbUser, $dbPass, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return $pdo;
    } catch (PDOException $e) {
        // Im Zweifel lieber die echte Fehlermeldung sehen, damit Du siehst,
        // was auf dem Live-Server falsch konfiguriert ist:
        http_response_code(500);
        die(json_encode([
            'status'  => 'error',
            'message' => $e->getMessage()
        ]));
    }
}
