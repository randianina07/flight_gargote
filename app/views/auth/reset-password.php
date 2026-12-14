<?php
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Nouveau mot de passe - Gargote</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            width: 380px;
            max-width: 90%;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px #ccc;
        }

        h2 { text-align: center; }

        label {
            display: block;
            margin-top: 18px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Nouveau mot de passe</h2>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $e($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($token)): ?>

        <form action="/reset-password" method="POST">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= $e($csrfToken) ?>"
            >

            <input
                type="hidden"
                name="token"
                value="<?= $e($token) ?>"
            >

            <label for="password">Nouveau mot de passe</label>

            <input
                type="password"
                id="password"
                name="password"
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
                Réinitialiser le mot de passe
            </button>

        </form>

    <?php else: ?>

        <p>
            Demandez un nouveau lien de réinitialisation.
        </p>

        <a href="/forgot-password">Demander un nouveau lien</a>

    <?php endif; ?>

</div>

</body>
</html>