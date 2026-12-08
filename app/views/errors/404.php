<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Erreur 404</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>

<div class="container text-center mt-5">

    <h1 class="display-1">404</h1>

    <h2>Page introuvable</h2>

    <p class="text-muted">
        Désolé, la page que vous recherchez n'existe pas.
    </p>

    <?php if (!empty($url)): ?>
        <p>
            Adresse demandée :
            <?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <a href="/" class="btn btn-primary">
        Retour à l'accueil
    </a>

</div>

</body>
</html>