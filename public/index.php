<?php
// public/index.php

session_start();
// nur lokal Fehleranzeigen einschalten
if ( ($_SERVER['HTTP_HOST'] ?? '') === 'iso-chat.local' ) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
}

// === [1] Basis-Pfad automatisch ermitteln ========
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$basePath   = rtrim(dirname($scriptName), '/\\');
if ($basePath === '.' || $basePath === '') {
    $basePath = '';
}

// === [2] Autoloader & DB ===============================
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/config/db.php';

// === [3] Twig initialisieren =============================
use Twig\TwigFilter;  // ← ganz oben nach den require_once

$loader = new \Twig\Loader\FilesystemLoader(__DIR__ . '/../views');
$twig   = new \Twig\Environment($loader, [
    'debug' => true,
    'cache' => false,
]);



$twig->addExtension(new \Twig\Extension\DebugExtension());

// **a) Global base_path registrieren**
$twig->addGlobal('base_path', $basePath);

// **b) Global current_page registrieren (für Back-Button-Logik)**
$page = $_GET['page'] ?? 'home';
$twig->addGlobal('current_page', $page);

// **c) Linkify-Filter registrieren**
$linkify = new TwigFilter('linkify', function(string $text) {
    // HTML escapen
    $escaped = htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    // URLs erkennen
    $pattern = '#\bhttps?://[^\s<]+#i';
    // ersetze sie durch anklickbare <a>…</a>
    return preg_replace_callback($pattern, function($m) {
        $url = $m[0];
        // bei Bedarf hier Pornodomains blockieren…
        return sprintf(
            '<a href="%1$s" target="_blank" rel="noopener noreferrer">%1$s</a>',
            $url
        );
    }, $escaped);
}, ['is_safe' => ['html']]);

$twig->addFilter($linkify);

// === [4] User-Infos aus Session/Cookie =====================
$username = $_SESSION['username'] ?? $_COOKIE['username'] ?? 'Gast';
$userid   = $_SESSION['userid']   ?? $_COOKIE['userid']   ?? 1;

// === [5] DB-Verbindung aufbauen ============================
$pdo = getDBConnection();

// === [6] Benutzerdaten (falls eingeloggt) ===================
function getUserData($userid, PDO $pdo): array {
    if (!$userid) return [];
    $stmt = $pdo->prepare("SELECT users.*, ProgrammierSprachen.Sprachen AS Sprachen_name, Region.Region AS Region_name, class.classname AS class_name FROM users LEFT JOIN ProgrammierSprachen ON users.ProgSprache = ProgrammierSprachen.id LEFT JOIN Region ON users.Region_id = Region.id LEFT JOIN class 
            ON users.classid = class.clkey WHERE users.ukey = ?");
    $stmt->execute([$userid]);
    return $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
}

// === [7] Chat-Nachrichten laden =============================
function getChatMessages(PDO $pdo): array {
    $stmt = $pdo->query("
        SELECT 
            m.mekey      AS id,
            m.userid,
            u.username,
            m.content,
            m.media,
            DATE_FORMAT(m.sendendate, '%d.%m.%Y') AS sendendate,
            TIME_FORMAT(m.sendentime, '%H:%i:%s')   AS sendentime,
            (SELECT COUNT(*) FROM message_like ml WHERE ml.messageid = m.mekey) AS like_count
        FROM message m
        JOIN users u ON m.userid = u.ukey
        ORDER BY m.sendendate DESC, m.sendentime DESC
    ");
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);
    // Fehlende Medien-Dateien herausfiltern
    foreach ($messages as &$msg) {
        if (!empty($msg['media'])) {
            $file = __DIR__ . '/../public/' . $msg['media'];
            if (!file_exists($file)) {
                $msg['media'] = null;
            }
        }
    }
    unset($msg);
    return $messages;
}

// === [8] alle Bewerbungen laden =============================
function getAllApplications(PDO $pdo): array {
    $stmt = $pdo->prepare("
        SELECT 
            p.user_id,
            p.employer_ID,
            p.Angenommen,
            p.Abgelehnt,
            p.Bewerbungen,
            d.ResponseDate,
            d.ApplicationDate,
            u.username,
            e.firma,
            r.Recht
        FROM Praktika p
        LEFT JOIN employers e ON e.id = p.employer_ID
        LEFT JOIN users u ON u.ukey = p.user_id
        LEFT JOIN RechtSG r ON r.id = u.Rechte_sg
        LEFT JOIN PraktikaAblehnung a ON a.PA_id = p.Abgelehnt
        LEFT JOIN Datum d ON d.id = p.Bewerbungsdatum
    ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC); 
}

// === [9] alle Ankündigungen laden ==========================

function getAllAnnouncements(PDO $pdo): array {
    $stmt = $pdo->prepare("
        SELECT
            ankey,
            content,
            created_at
        FROM announcement
        ORDER BY created_at DESC
    ");

    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}



// === [10] Template-Daten zusammenstellen ===================
$user_data  = $userid ? getUserData($userid, $pdo) : [];
$user_recht = $user_data['Rechte_alg'] ?? 0;
$all_applications = getAllApplications($pdo);
$application_employers = getEmployers($pdo);
$messages   = getChatMessages($pdo);
$announcements = getAllAnnouncements($pdo);
//$page       = $_GET['page'] ?? 'home';
$cookieOk   = ($_COOKIE['cookieConsent'] ?? '') === 'accepted';
$showModal  = $cookieOk ? ($_GET['show_modal'] ?? '') : '';
$internalBtn = $_GET['internal_btn'] ?? '';
$adminBtn = $_POST['adminBtn'] ?? $_GET['adminBtn'] ?? '';

$templateVars = [
    'username'        => $username,
    'user_data'       => $user_data,
    'user_jobs'       => $all_applications,
    'employers'       => $application_employers,
    'messages'        => $messages,
    'current_user_id' => $userid,
    'announcements'   => $announcements,          // falls Du Ankündigungen laden willst
    'show_modal'      => $showModal,
    'internal_btn'    => $internalBtn,
    'id'              => $_GET['id'] ?? null,
    'user_recht'     => $user_recht
    // 'base_path' brauchen wir hier **nicht** mehr, weil wir es als Global registriert haben
];

// === [11] Routing (Page-Parameter) ===========================
$templateVars['branchen'] = getBranchen($pdo); // Branchen aus der DB holen
$templateVars['employers'] = getEmployers($pdo); // Funktion zum Laden der Arbeitgeberübersicht
$templateVars['jobportale'] = getJobportale($pdo); // Funktion zum Laden der Jobportaleübersicht
   

// === [12] Routing (Page-Parameter) ===========================
switch ($page) {
    case 'home':
        echo $twig->render('home.html.twig', $templateVars);
        break;

    case 'profile':
        echo $twig->render('profile.html.twig', $templateVars);
        break;

    case 'registrieren':
        echo $twig->render('regestrieren.html.twig', $templateVars);
        break;

    case 'settings':
        echo $twig->render('settings.html.twig', $templateVars);
        break;

    // NEU: Stundenplan
    case 'schedule':
        echo $twig->render('schedule.html.twig', $templateVars);
        break;

    // NEU: Hausaufgaben
    case 'homework':
        echo $twig->render('homework.html.twig', $templateVars);
        break;

    // NEU: Weitere Optionen
    case 'more_options':
        echo $twig->render('more_options.html.twig', $templateVars);
        break;

    case 'login':
        echo $twig->render('anmelden.html.twig', array_merge($templateVars, [
            'error' => $_GET['error'] ?? ''
        ]));
        break;

    case 'datenschutz':
        echo $twig->render('datenschutz.html.twig', $templateVars);
        break;

    case 'logout':
        session_destroy();
        setcookie("userid",   "", time() - 3600, "/");
        setcookie("username", "", time() - 3600, "/");
        header("Location: {$basePath}/index.php?page=home&show_modal=login");
        exit;
       
    case 'bewerbungen':
        
        if($internalBtn == "btn_add_employer"){
            saveEmployer($pdo); // Funktion zum Speichern des Arbeitgebers
            $templateVarts['internal_btn'] = 'btn_arbeitgeber_ubersicht';
            logInFile("Arbeitgeber gespeichert: User ID" . ($templateVars['current_user_id'] ?? 'unknown user') . " - " . ($_GET['firma'] ?? 'unknown firma'));
        }

        if($internalBtn == "btn_add_jobportal"){
            saveJobportal($pdo); // Funktion zum Speichern des Arbeitgebers
            $templateVarts['internal_btn'] = 'btn_jobportal_ubersicht'; 
            logInFile("Jobportal gespeichert: User ID " . ($templateVars['current_user_id'] ?? 'unknown user') . " - " . ($_GET['name'] ?? 'unknown name'));
        }
        
        if($internalBtn == "btn_new_employer"){
            $templateVars['branchen'] = getBranchen($pdo); // Branchen aus der DB holen
        }

        if($internalBtn == "btn_new_bewerbung"){
            saveBewerbung($pdo); // Bewerbung hinzufügen
            $templateVars['internal_btn'] = 'btn_job_application';
        }
        
        $templateVars['branchen'] = getBranchen($pdo); // Branchen aus der DB holen
        $templateVars['employers'] = getEmployers($pdo); // Funktion zum Laden der Arbeitgeberübersicht
        

       
        $templateVars['jobportale'] = getJobportale($pdo); // Funktion zum Laden der Jobportaleübersicht
        
        
        echo $twig->render('bewerbungen.html.twig', $templateVars);
        break;
    
    case 'admin':

        $success = $_GET['success'] ?? null;
        $error = $_GET['error'] ?? null;

        $templateVars['success'] = $success;
        $templateVars['error'] = $error;
        
        if ($adminBtn == "btn-gruppe"){
            echo $twig->render('gruppe.html.twig', $templateVars);
        } else if ($adminBtn == "btn-block") {
            echo $twig->render('block.html.twig', $templateVars);
        } else if ($adminBtn == "btn-filter") {
            echo $twig->render('filter.html.twig', $templateVars);
        } else if($adminBtn == "btn-edit-employer"){
            $templateVars['employers'] = getEmployers($pdo); // Funktion zum Laden der Arbeitgeberübersicht
            echo $twig->render('edit-employer.html.twig', $templateVars);
        } else if ($adminBtn == "btn-edit-job") {
            echo $twig->render('edit-job.html.twig', $templateVars);
        } else {
            echo $twig->render('admin.html.twig', $templateVars);
        } 

        break;
        
    case 'editspecemployer':
      
        if ($internalBtn == "btn_update_employer"){
            updateEmployer($pdo);
            logInFile("Arbeitgeber aktualisiert: User ID " . ($templateVars['current_user_id'] ?? 'unknown user') . " - Employer ID " . ($_GET['id'] ?? 'unknown id'));
            $templateVars['employers'] = getEmployers($pdo); // Funktion zum Laden der Arbeitgeberübersicht
            echo $twig->render('edit-employer.html.twig', $templateVars);
        } else if ($internalBtn == "btn_delete_employer") {
            deleteEmployer($pdo, $_GET['id']);
            logInFile("Arbeitgeber gelöscht: User ID " . ($templateVars['current_user_id'] ?? 'unknown user') . " - Employer ID " . ($_GET['id'] ?? 'unknown id'));
            $templateVars['employers'] = getEmployers($pdo); // Funktion zum Laden der Arbeitgeberübersicht
            echo $twig->render('edit-employer.html.twig', $templateVars);   
        } else {    
            echo $twig->render('editspecemployer.html.twig', $templateVars);
        }

        break;

    case 'editspecportal':
      
        if ($internalBtn == "btn_update_portal"){
            updatePortal($pdo);
            logInFile("Jobportal aktualisiert: User ID " . ($templateVars['current_user_id'] ?? 'unknown user') . " - Portal ID " . ($_GET['id'] ?? 'unknown id'));
            $templateVars['jobportale'] = getJobportale($pdo); // Funktion zum Laden der Arbeitgeberübersicht
            echo $twig->render('edit-job.html.twig', $templateVars);
        } else if ($internalBtn == "btn_delete_portal") {
            deletePortal($pdo, $_GET['id']);
            logInFile("Jobportal gelöscht: User ID " . ($templateVars['current_user_id'] ?? 'unknown user') . " - Portal ID " . ($_GET['id'] ?? 'unknown id'));
            $templateVars['jobportale'] = getJobportale($pdo); // Funktion zum Laden der Arbeitgeberübersicht
            echo $twig->render('edit-job.html.twig', $templateVars);
        } else {
            //$templateVars['id_portal'] = $_GET['id'] ?? null;
            echo $twig->render('editspecportal.html.twig', $templateVars);
        } 
        break;

    default:
        // Unbekannte Seite → Home
        echo $twig->render('home.html.twig', $templateVars);
        break;
}

function getEmployers(PDO $pdo): array {
    $stmt = $pdo->prepare("SELECT * FROM employers WHERE sichtbarkeit = 1");
    $stmt->execute();
    $employers = $stmt->fetchAll(PDO::FETCH_ASSOC) ?? [];
    //var_dump($employers );
    return $employers;
}

function updateEmployer(PDO $pdo){
      
    // Volles Statement
    $obj_data = [  
        'id'           => $_GET['id'],
        'firma'        => $_GET['firma'] ?? '',
        'branche'      => $_GET['branche'] ?? '',
        'adresse'      => $_GET['adresse'] ?? '',
        'plz'          => $_GET['plz'] ?? '',
        'ort'          => $_GET['ort'] ?? '',
        'emailallg'    => $_GET['emailallg'] ?? '',
        'emailhr'      => $_GET['emailhr'] ?? '',
        'emaillit'     => $_GET['emaillit'] ?? '',
        'telefon'      => $_GET['telefon'] ?? '',
        'website'      => $_GET['website'] ?? '',
        'sichtbarkeit' => $_GET['sichtbarkeit'] ?? ''
    ]; 

    $stmt = $pdo->prepare("
    UPDATE employers 
    SET 
        firma = :firma,
        branche = :branche,
        adresse = :adresse,
        plz = :plz,
        ort = :ort,
        emailallg = :emailallg,
        emailhr = :emailhr,
        emaillit = :emaillit,
        telefon = :telefon,
        website = :website,
        sichtbarkeit = :sichtbarkeit
    WHERE id = :id
    ");

    $stmt->execute($obj_data);

}

function deletePortal(PDO $pdo, $id){
    $stmt = $pdo->prepare("DELETE FROM jobportale WHERE id = ?");
    $stmt->execute([$id]);  
}

function deleteEmployer($pdo, $id){
    $stmt = $pdo->prepare("DELETE FROM employers WHERE id = ?");
    $stmt->execute([$id]);
}

function updatePortal(PDO $pdo){
      
    // Volles Statement
    $obj_data = [  
        'id'           => $_GET['id'],
        'name'         => $_GET['name'] ?? '',
        'website'      => $_GET['website'] ?? ''
    ]; 

    $stmt = $pdo->prepare("
    UPDATE jobportale 
    SET 
        name = :name,
        website = :website
    WHERE id = :id
    ");

    $stmt->execute($obj_data);

}
function  getJobportale($pdo){
    $stmt = $pdo->prepare("SELECT * FROM jobportale");
    $stmt->execute();
    $jobportale = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    return $jobportale ?? [];
}

function saveJobportal(PDO $pdo) {

    $obj_data = [  
        'name'        => $_GET['name'] ?? '',
        'website'     => $_GET['website'] ?? ''
    ];

    $stmt = $pdo->prepare("
        INSERT INTO jobportale (name, website)
        VALUES (:name, :website)");
    $stmt->execute($obj_data);

}
function saveEmployer(PDO $pdo) {

    // Volles Statement
    $obj_data = [  
        'firma'        => $_GET['firma'] ?? '',
        'branche'      => $_GET['branche'] ?? '',
        'adresse'      => $_GET['adresse'] ?? '',
        'plz'          => $_GET['plz'] ?? '',
        'ort'          => $_GET['ort'] ?? '',
        'emailallg'    => $_GET['emailallg'] ?? '',
        'emailhr'      => $_GET['emailhr'] ?? '',
        'emaillit'     => $_GET['emaillit'] ?? '',
        'telefon'      => $_GET['telefon'] ?? '',
        'website'      => $_GET['website'] ?? '',
        'sichtbarkeit' => $_GET['sichtbarkeit'] ?? '',
        'user_id'      => $_GET['user_id'] ?? ''
    ];


   

    // Volles Statement 
    $stmt = $pdo->prepare("
        INSERT INTO employers (firma, branche, adresse, plz, ort, emailallg, emailhr, emaillit, telefon, website, sichtbarkeit, user_id)
        VALUES (:firma, :branche, :adresse, :plz, :ort, :emailallg, :emailhr, :emaillit, :telefon, :website, :sichtbarkeit, :user_id)");
   
    $stmt->execute($obj_data);

}

function saveBewerbung(PDO $pdo)
{
    $employer_id = !empty($_GET['employer']) ? (int)$_GET['employer'] : null;
    $user_id = !empty($_GET['userid']) ? (int)$_GET['userid'] : null;

    $date_data = [
        'current'     => date('Y-m-d'),
        'application' => !empty($_GET['application']) ? $_GET['application'] : null,
        'response'    => !empty($_GET['response']) ? $_GET['response'] : null
    ];

    $stmt1 = $pdo->prepare("
        INSERT INTO Datum
            (CurrentDate, ApplicationDate, ResponseDate)
        VALUES
            (:current, :application, :response)
    ");

    $stmt1->execute($date_data);

    $stmt2 = $pdo->prepare("SELECT id FROM Datum ORDER BY id DESC LIMIT 1");
    $stmt2->execute();
    $row = $stmt2->fetch(PDO::FETCH_ASSOC);
    $applicationDateId = $row ? $row['id'] : null;

    $application_data = [
        'arbeitgeber' => $employer_id,
        'user'        => $user_id,
        'angenommen'  => (int)($_GET['angenommen'] ?? 0),
        'abgelehnt'   => (int)($_GET['abgelehnt'] ?? 0),
        'bewerbungen' => 1,
        'bewerbungsdatum' => $applicationDateId
    ];

    $stmt = $pdo->prepare("
        INSERT INTO Praktika
            (employer_ID, user_id, Angenommen, Abgelehnt, Bewerbungen, Bewerbungsdatum)
        VALUES
            (:arbeitgeber, :user, :angenommen, :abgelehnt, :bewerbungen, :bewerbungsdatum)
    ");

    $stmt->execute($application_data);
}

function getBranchen(PDO $pdo): array {
    
    $stmt = $pdo->prepare("SELECT Branche FROM Branche");
    $stmt->execute();

    $branchen = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];

    return array_column($branchen, 'Branche');
}

function logInFile($message) {
    $logFile = __DIR__ . '/log/app.log';
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[$timestamp] $message\n", FILE_APPEND);
}
