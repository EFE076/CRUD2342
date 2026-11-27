<?php
session_start();
require 'includes/config.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: inlog.php');
    exit;
}
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$resultaat = 'Gebruikersnaam of wachtwoord is onjuist.';
if ($username !== '' && $password !== '') {
    $query = 'SELECT * FROM users WHERE username = :username';
    $stmt = $conn->prepare($query);
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    // Bestaand SHA1-testaccount uit de les; voor productie password_hash/password_verify gebruiken.
    if ($user && hash_equals((string)$user['password'], sha1($password))) {
        session_regenerate_id(true);
        $_SESSION['username'] = $user['username'];
        header('Location: eten.php');
        exit;
    }
}
include 'views/inlog_verwerk_view.php';
