<?php
session_start(); // Session starten

// === Alle Session-Daten löschen ===
session_unset();
session_destroy();

// === Cookies löschen ===
setcookie("userid", "", time() - 3600, "/");
setcookie("username", "", time() - 3600, "/");

// === Weiterleitung zur Home-Seite als Gast ===
// Dynamisch je nach Umgebung
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($_SERVER['HTTP_HOST'] === 'g1.cfserver.ch') {
    $basePath = ''; // Auf dem Server im Root
}

header("Location: {$basePath}/index.php?page=home");
exit;
