<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require 'includes/config.php';

$query = "SELECT * FROM eten";
$stmt = $conn->prepare($query);
$stmt ->execute();

$resultaten = $stmt->fetchAll();

$aantalRijen = count($resultaten);

include 'views/eten_view.php';
