<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Gargote</title>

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
            margin-top: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 6px;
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

        button:disabled {
            opacity: 0.6;
            cursor: wait;
        }

        .error {
            padding: 10px;
            color: #b00020;
            background: #ffe5e5;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Connexion</h2>

    <?php if (!empty($success)): ?>
        <p style="background:#dcfce7;color:#166534;padding:10px;border-radius:5px">
            <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <p class="error">
            <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/login" id="loginForm">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Email</label>

        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
            autocomplete="email"
        >

        <label>Mot de passe</label>

        <input
            type="password"
            name="password"
            required
            autocomplete="current-password"
        >

        <button type="submit" id="loginButton">
            Se connecter
        </button>

    </form>

    <p style="text-align:center">
        <a href="/forgot-password">
            Mot de passe oublié ?
        </a>
    </p>

    <p style="text-align:center">
        Pas encore de compte ?
        <a href="/register">Créer un compte</a>
    </p>

</div>

<script>
document.getElementById('loginForm').addEventListener('submit', function () {
    const button = document.getElementById('loginButton');

    button.disabled = true;
    button.textContent = 'Connexion en cours...';
});
</script>

</body>
</html>