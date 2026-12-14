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
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #f3f4f6);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }

        .container {
            background: white;
            width: 420px;
            max-width: 100%;
            padding: 35px;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.10);
        }

        h2 {
            text-align: center;
            color: #198754;
            margin-bottom: 25px;
            font-size: 27px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
            color: #374151;
        }

        input {
            width: 100%;
            padding: 13px 14px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
            transition: 0.2s;
        }

        input:focus {
            border-color: #198754;
            box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.2s;
        }

        button:hover {
            background: #146c43;
        }

        button:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        .error {
            background: #ffe5e5;
            color: #b00020;
            padding: 12px;
            border-radius: 8px;
            font-size: 14px;
        }

        .description {
            color: #555;
            font-size: 14px;
            line-height: 1.5;
            text-align: center;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 22px;
            color: #198754;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
        }

        a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                padding: 24px;
            }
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

        <p class="description">
            Choisissez un nouveau mot de passe d'au moins 8 caractères.
        </p>

        <form action="/reset-password" method="POST" id="resetForm">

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

            <button type="submit" id="resetButton">
                Réinitialiser le mot de passe
            </button>

        </form>

        <?php else: ?>

            <p class="description">
                Votre lien est invalide ou a expiré.
                Vous pouvez demander un nouveau lien de réinitialisation.
            </p>

            <a href="/forgot-password">Demander un nouveau lien</a>

        <?php endif; ?>

        <a href="/login">Retour à la connexion</a>

    </div>

    <?php if (!empty($token)): ?>

<script>
document.getElementById('resetForm').addEventListener('submit', function () {
    const button = document.getElementById('resetButton');

    button.disabled = true;
    button.textContent = 'Réinitialisation en cours...';
});
</script>

<?php endif; ?>

</body> 
</html>