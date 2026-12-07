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

    <form method="POST" action="/logout" id="logoutForm">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <button type="submit" id="logoutButton">
            Se déconnecter
        </button>

    </form>

    <script>
    document.getElementById('logoutForm').addEventListener('submit', function () {
        const button = document.getElementById('logoutButton');

        button.disabled = true;
        button.textContent = 'Déconnexion...';
    });
    </script>

</body>
</html>