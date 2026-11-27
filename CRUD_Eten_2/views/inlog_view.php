
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Inloggen - Eten</title>
</head>
<body>
<h1>Inloggen</h1>
<p>Vul je gegevens in om in te loggen.</p>

<form action="inlog_verwerk.php" method="POST">

    <label for="username">Gebruikersnaam:</label>
    <input type="text" id="username"
           name="username" required>

    <label for="password">Wachtwoord:</label>
    <input type="password" id="password"
           name="password" required>

    <button type="submit">Inloggen</button>

</form>
</body>
</html>
