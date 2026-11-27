<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Eten verwijderen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Eten verwijderen</h1>
<p>Ingelogd als <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> | <a href="uitloggen.php">Uitloggen</a></p>
<?php
if ($aantalRijen > 0) { ?>

    <ul>
        <?php foreach ($resultaten as $rij) { ?>
            <li>
                <strong>naam:</strong> <?= htmlspecialchars((string)$rij['naam'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>categorie:</strong> <?= htmlspecialchars((string)$rij['categorie'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>prijs:</strong> <?= htmlspecialchars((string)$rij['prijs'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>calorieen:</strong> <?= htmlspecialchars((string)$rij['calorieen'], ENT_QUOTES, 'UTF-8') ?><br>
            </li>
            <hr>
        <?php } ?>
    </ul>

    <p>Weet je het zeker?</p>
    <form method="POST" action="eten_verwijder_verwerk.php">
        <input type="hidden" name="id" value="<?= (int)$rij['ID'] ?>">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
        <button type="submit">Ja, verwijderen</button>
        <a href="eten.php">Nee, terug</a>
    </form>
    <br><br>

    <a href="eten.php">← Terug naar overzicht</a>
<?php } else { ?>
    <p>Geen resultaten gevonden</p>
    <a href="eten.php">← Terug naar overzicht</a>
<?php } ?>
</body>
</html>