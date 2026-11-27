<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Eten aanpassen</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<h1>Eten aanpassen</h1>
<p>Ingelogd als <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> | <a href="uitloggen.php">Uitloggen</a></p>

<?php if ($aantalRijen > 0): ?>

    <?php $eten = $resultaten[0]; ?>

    <form method="POST" action="eten_bewerk_verwerk.php">

        <input type="hidden" name="id" value="<?= $eten['ID'] ?>">

        naam: <input type="text" name="naam" value="<?= htmlspecialchars($eten['naam']) ?>" required><br>

        categorie: <input type="text" name="categorie" value="<?= htmlspecialchars($eten['categorie']) ?>" required><br>

        prijs: <input type="number" name="prijs" value="<?= htmlspecialchars($eten['prijs']) ?>" required><br>

        calorieen: <input type="number" name="calorieen" value="<?= htmlspecialchars($eten['calorieen']) ?>" required><br>

        <input type="submit" name="knop" value="AANPASSEN"/>
    </form>
<?php else: ?>
    <p>Geen eten gevonden om te bewerken.</p>
<?php endif; ?>

<br>
<a href="eten.php">← Terug naar overzicht</a>

</body>
</html>