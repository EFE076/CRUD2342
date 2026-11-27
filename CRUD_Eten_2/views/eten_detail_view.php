<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Eten details</h1>
<?php if (isset($_SESSION['username'])): ?>
    <p>Ingelogd als <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> | <a href="uitloggen.php">Uitloggen</a></p>
<?php else: ?>
    <p>Niet ingelogd | <a href="inlog.php">Inloggen</a></p>
<?php endif; ?>
<?php
if ($aantalRijen > 0) { ?>

    <ul>
        <?php foreach ($resultaten as $rij) { ?>
            <li>
                <strong>naam:</strong> <?= htmlspecialchars((string)$rij['naam'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>categorie:</strong> <?= htmlspecialchars((string)$rij['categorie'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>prijs:</strong> <?= htmlspecialchars((string)$rij['prijs'], ENT_QUOTES, 'UTF-8') ?><br>
                <strong>calorieen:</strong> <?= htmlspecialchars((string)$rij['calorieen'], ENT_QUOTES, 'UTF-8') ?><br>
                <?php if (isset($_SESSION['username'])): ?>
                <a href="eten_bewerk.php?id=<?= (int)$rij['ID'] ?>">Bewerken</a>
                <a href="eten_verwijder.php?id=<?= (int)$rij['ID'] ?>">Verwijderen</a>
                <?php endif; ?>
            </li>
            <hr>
        <?php } ?>
    </ul>
    <a href="eten.php">← Terug naar overzicht</a>
<?php } else { ?>
    <p>Geen resultaten gevonden</p>
    <a href="eten.php">← Terug naar overzicht</a>
<?php } ?>
</body>
</html>