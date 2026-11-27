<?php
require 'session.php';
require 'includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: eten.php');
    exit;
}
$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$naam = trim($_POST['naam'] ?? '');
$categorie = trim($_POST['categorie'] ?? '');
$prijs = $_POST['prijs'] ?? '';
$calorieen = $_POST['calorieen'] ?? '';
$errors = [];
if (!$id) $errors[] = 'Ongeldig ID.';
if ($naam === '') $errors[] = 'Naam is verplicht.';
if ($categorie === '') $errors[] = 'Categorie is verplicht.';
if (filter_var($prijs, FILTER_VALIDATE_INT) === false || (int)$prijs < 0) $errors[] = 'Prijs moet een positief heel getal of nul zijn.';
if (filter_var($calorieen, FILTER_VALIDATE_INT) === false || (int)$calorieen < 0) $errors[] = 'Calorieen moeten een positief heel getal of nul zijn.';

if ($errors) {
    $resultaat = implode(' ', $errors);
} else {
    try {
        $query = 'UPDATE eten SET naam = :naam, categorie = :categorie, prijs = :prijs, calorieen = :calorieen WHERE ID = :id';
        $stmt = $conn->prepare($query);
        $stmt->execute(['naam'=>$naam, 'categorie'=>$categorie, 'prijs'=>(int)$prijs, 'calorieen'=>(int)$calorieen, 'id'=>$id]);
        $resultaat = $stmt->rowCount() > 0 ? 'Eten is aangepast!' : 'Geen wijzigingen opgeslagen (mogelijk waren de gegevens al hetzelfde).';
    } catch (PDOException $e) {
        $resultaat = 'Aanpassen is niet gelukt.';
    }
}
include 'views/eten_bewerk_verwerk_view.php';
