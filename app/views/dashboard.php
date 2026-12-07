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
            $_SESSION['user']['prenom'] . ' ' . $_SESSION['user']['nom'],
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </h2>

    <p>
        Email :
        <?= htmlspecialchars($_SESSION['user']['email'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <p>
        Rôle :
        <?= htmlspecialchars($_SESSION['user']['role'], ENT_QUOTES, 'UTF-8') ?>
    </p>

    <form method="POST" action="/logout">
        <button type="submit">Se déconnecter</button>
    </form>

</body>
</html>