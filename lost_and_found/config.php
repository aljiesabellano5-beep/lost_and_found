<?php
// Database settings - change these if your MySQL setup is different
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'lost_and_found';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (Exception $ex) {
    die('Could not connect to the database. Please import database.sql and check config.php.');
}

session_start();

// Safely print text on the page
function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

// Save a one-time message to show on the next page
function flash($message) {
    $_SESSION['msg'] = $message;
}

function redirect($url) {
    header("Location: $url");
    exit;
}
