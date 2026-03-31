<?php
session_start();

// === Konfiguration einbinden ===
require_once __DIR__ . '/../src/config/db.php';
require_once __DIR__ . '/../vendor/autoload.php';
require_once("GoogleAuthenticator.php");

// === Basis-Pfad definieren (lokal vs. live)
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($_SERVER['HTTP_HOST'] === 'g1.cfserver.ch') {
    $basePath = '';
}

// === Nur POST-Anfragen verarbeiten ===
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $mfaInput = $_POST['mfa'] ?? "";

    // === DB-Verbindung aufbauen
    $pdo = getDBConnection();

    // === Benutzer auslesen
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        if (password_verify($password, $user['password'])) {

            // === MFA prüfen, wenn aktiv (Umschreiben ob MFA aktiv oder nicht)
            if ($user['MFA'] == 1) {

                if (empty($mfaInput)) {
                    header("Location: {$basePath}/index.php?page=home&show_modal=login&error=mfa_required");
                    exit;
                }

                $ga = new PHPGangsta_GoogleAuthenticator();

                if (!$ga->verifyCode($user['mfatoken'], $mfaInput, 1)) {
                    header("Location: {$basePath}/index.php?page=home&show_modal=login&error=mfa_wrong");
                    exit;
                }
}

            // ✅ Login erfolgreich – Session und Cookies setzen
            $_SESSION['userid'] = $user['ukey'];
            $_SESSION['username'] = $user['username'];
            setcookie("userid", $user['ukey'], time() + 3600, "/");
            setcookie("username", $user['username'], time() + 3600, "/");

            error_log("✅ LOGIN ERFOLGREICH für Benutzer: {$username}");

            // ➡️ Weiterleitung zur Startseite
            header("Location: {$basePath}/index.php?page=home");
            exit;

        } else {
            // ❌ Falsches Passwort
            error_log("❌ Falsches Passwort für Benutzer: {$username}");
            header("Location: {$basePath}/index.php?page=home&show_modal=login&error=wrong_password");
            exit;
        }
    } else {
        // ❌ Benutzername nicht gefunden
        error_log("❌ Benutzer nicht gefunden: {$username}");
        header("Location: {$basePath}/index.php?page=home&show_modal=login&error=user_not_found");
        exit;
    }
}
?>
