<?php
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Mon profil - Gargote</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px 15px;
            color: #1e293b;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        h1 {
            text-align: center;
            color: #1e40af;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.07);
        }

        h2 {
            margin-top: 0;
            color: #334155;
        }

        label {
            display: block;
            font-weight: bold;
            margin: 15px 0 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #2563eb;
        }

        button {
            margin-top: 20px;
            padding: 12px 20px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 7px;
            cursor: pointer;
            font-weight: bold;
        }

        button:hover {
            background: #1d4ed8;
        }

        .success {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .info {
            color: #64748b;
            margin-bottom: 10px;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
            color: #2563eb;
            text-decoration: none;
        }

        .top-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            gap: 10px;
        }

        .back {
            margin-bottom: 0;
        }

        .logout {
            display: inline-block;
            padding: 10px 16px;
            background: #dc2626;
            color: white;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .logout:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container">

    <div class="top-actions">
 
        <a href="<?= $e(AuthMiddleware::homeUrl()) ?>" class="back">
            ← Retour
        </a>
 
        <?php include __DIR__ . '/../partials/logout.php'; ?>
 
    </div>

    <h1>Mon profil</h1>

    <?php if (!empty($message)): ?>
        <div class="success">
            <?= $e($message) ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?= $e($error) ?>
        </div>
    <?php endif; ?>

    <!-- Informations du compte -->
    <div class="card">

        <h2>Informations personnelles</h2>

        <p class="info">
            Rôle : <strong><?= $e($user['role']) ?></strong>
        </p>

        <p class="info">
            Compte créé le :
            <strong><?= $e($user['created_at']) ?></strong>
        </p>

        <form action="/profile/update" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="nom">Nom</label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= $e($user['nom']) ?>"
                required
                maxlength="150"
            >

            <label for="prenom">Prénom</label>

            <input
                type="text"
                id="prenom"
                name="prenom"
                value="<?= $e($user['prenom']) ?>"
                required
                maxlength="150"
            >

            <button type="submit">
                Enregistrer les modifications
            </button>

        </form>

    </div>

    <!-- Vérification de l'adresse e-mail -->
    <div class="card">

        <?php if (empty($user['email_verified_at']) || !empty($user['pending_email'])): ?>
            <h2>Vérification de l'adresse e-mail</h2>

            <form action="/resend-verification" method="POST">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= $e($csrfToken) ?>"
                >

                <button type="submit">
                    Renvoyer le lien de vérification
                </button>

            </form>

        <?php endif; ?>

        <h3>Changer mon adresse e-mail</h3>

        <?php if (!empty($user['pending_email'])): ?>
            <p>
                Nouvelle adresse en attente :
                <strong><?= $e($user['pending_email']) ?></strong>
            </p>
        <?php endif; ?>

        <form action="/change-email" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="new_email">Nouvelle adresse e-mail</label>

            <input
                type="email"
                id="new_email"
                name="email"
                required
            >

            <button type="submit">
                Demander le changement
            </button>

        </form>

    </div>

    <!-- Changement du mot de passe -->
    <div class="card">

        <h2>Changer mon mot de passe</h2>

        <form action="/profile/password" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <label for="current_password">
                Mot de passe actuel
            </label>

            <input
                type="password"
                id="current_password"
                name="current_password"
                required
                autocomplete="current-password"
            >

            <label for="new_password">
                Nouveau mot de passe
            </label>

            <input
                type="password"
                id="new_password"
                name="new_password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <label for="confirm_password">
                Confirmer le nouveau mot de passe
            </label>

            <input
                type="password"
                id="confirm_password"
                name="confirm_password"
                minlength="8"
                required
                autocomplete="new-password"
            >

            <button type="submit">
                Changer le mot de passe
            </button>

        </form>

    </div>

</div>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>