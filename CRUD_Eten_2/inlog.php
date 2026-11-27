
<?php
session_start();

if (isset($_SESSION['username'])) {
    header('Location: eten.php');
    exit;
}

include 'views/inlog_view.php';
