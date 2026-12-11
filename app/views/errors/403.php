<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Accès interdit</title>
</head>

<body>

    <h1>403 - Accès interdit</h1>

    <p>
        Vous n'avez pas les autorisations nécessaires
        pour accéder à cette page.
    </p>

    <a href="<?= htmlspecialchars(AuthMiddleware::homeUrl(), ENT_QUOTES, 'UTF-8') ?>">Retour à l'accueil</a>

</body>
</html>