<?php
require 'session.php';
require 'includes/config.php';

$naam = trim($_POST['naam'] ?? '');
$categorie = trim($_POST['categorie'] ?? '');
$prijs = $_POST['prijs'] ?? '';
$calorieen = $_POST['calorieen'] ?? '';
$errors = [];
$succes = false;
$foutmelding = '';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: eten_toevoeg.php');
    exit;
}
if ($naam === '') $errors[] = 'Naam is verplicht.';
if ($categorie === '') $errors[] = 'Categorie is verplicht.';
if (filter_var($prijs, FILTER_VALIDATE_INT) === false || (int)$prijs < 0) $errors[] = 'Prijs moet een positief heel getal of nul zijn.';
if (filter_var($calorieen, FILTER_VALIDATE_INT) === false || (int)$calorieen < 0) $errors[] = 'Calorieen moeten een positief heel getal of nul zijn.';

if (!$errors) {
    try {
        $query = 'INSERT INTO eten (naam, categorie, prijs, calorieen) VALUES (:naam, :categorie, :prijs, :calorieen)';
        $stmt = $conn->prepare($query);
        $stmt->execute(['naam'=>$naam, 'categorie'=>$categorie, 'prijs'=>(int)$prijs, 'calorieen'=>(int)$calorieen]);
        $succes = $stmt->rowCount() > 0;
        if (!$succes) $foutmelding = 'Toevoegen is niet gelukt.';
    } catch (PDOException $e) {
        $foutmelding = 'Toevoegen is niet gelukt.';
    }
} else {
    $foutmelding = implode(' ', $errors);
}
include 'views/eten_toevoeg_verwerk_view.php';
