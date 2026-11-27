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
<h1>Eten toevoegen</h1>
<p>Ingelogd als <?= htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') ?> | <a href="uitloggen.php">Uitloggen</a></p>

<form method="post" action="eten_toevoeg_verwerk.php">

    naam: <input type="text" name="naam" required><br>

    categorie: <input type="text" name="categorie" required><br>

    prijs: <input type="number" name="prijs" required><br>

    calorieen: <input type="number" name="calorieen" required><br>

    <input type="submit" name="knop" value="VERSTUUR"/>
</form>
</body>
</html>


