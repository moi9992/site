<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion Admin - sarah'tattouille</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/admin_style.css">
</head>
<body>
    <div class="login-container">
        <h1>🔐 Administration</h1>
        <?php if (isset($error)): ?>
            <div class="error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="post">
            <label for="password">Mot de passe</label>
            <input type="password" id="password" name="password" required autofocus>
            <button type="submit" class="btn" style="margin-top: 1rem; width: 100%;">Se connecter</button>
        </form>
    </div>
</body>
</html>
