<?php
$e = fn($value) => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mot de passe oublié - Gargote</title>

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
            margin-top: 20px;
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

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 5px;
        }

        a {
            display: block;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Mot de passe oublié ?</h2>

    <p>
        Saisissez votre adresse e-mail pour recevoir un lien
        de réinitialisation.
    </p>

    <?php if (!empty($message)): ?>
        <p class="message"><?= $e($message) ?></p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error"><?= $e($error) ?></p>
    <?php endif; ?>

    <form action="/forgot-password" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= $e($csrfToken) ?>"
        >

        <label for="email">Adresse e-mail</label>

        <input
            type="email"
            id="email"
            name="email"
            required
            autocomplete="email"
        >

        <button type="submit">
            Envoyer le lien
        </button>

    </form>

    <a href="/login">Retour à la connexion</a>

</div>

</body>
</html>