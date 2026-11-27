<!doctype html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Verwerk</title>
</head>
<body>
<h1>Verwerk</h1>

<?php if ($succes): ?>
    <p>Eten is succesvol toegevoegd!</p>
<?php else: ?>
    <p>Toevoegen is niet gelukt:</p>
    <p><?= htmlspecialchars($foutmelding, ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>

<ul>
    <li><strong>naam:</strong> <?= htmlspecialchars($naam) ?></li>
    <li><strong>categorie:</strong> <?= htmlspecialchars($categorie) ?></li>
    <li><strong>prijs:</strong> <?= htmlspecialchars($prijs) ?></li>
    <li><strong>calorieen:</strong> <?= htmlspecialchars($calorieen) ?></li>
</ul>

<br>
<a href="eten.php">← Terug naar overzicht</a>
</body>
</html>