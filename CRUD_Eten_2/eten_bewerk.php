<?php
require 'session.php';
require 'includes/config.php';

$ID = $_GET['id'] ?? null;

$aantalRijen = 0;
$resultaten = [];

if ($ID) {
    try {
        $query = "SELECT * FROM eten WHERE ID = :ID";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':ID', $ID);
        $stmt->execute();

        $resultaten = $stmt->fetchAll();
        $aantalRijen = count($resultaten);

    } catch (PDOException $e) {
        $aantalRijen = 0;
    }
}

include 'views/eten_bewerk_view.php';