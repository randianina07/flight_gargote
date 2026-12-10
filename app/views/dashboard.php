<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gargote</title>
</head>

<body>

    <h1>Bienvenue dans Gargote !</h1>

    <h2>
        Bonjour,
        <?= htmlspecialchars(
            $user['prenom'] . ' ' . $user['nom'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </h2>

    <p>
        Email :
        <?= htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Rôle :
        <?= htmlspecialchars($user['role'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p><a href="/profile">Mon profil</a></p>

    <?php include __DIR__ . '/partials/logout.php'; ?>

</body>
</html>