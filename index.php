<?php
// Verhindere die Schleife, indem du prüfst, ob du bereits im public-Ordner bist.
if ($_SERVER['REQUEST_URI'] !== '/public/index.php') {
    header('Location: /public/index.php');
    exit;
}
?>
