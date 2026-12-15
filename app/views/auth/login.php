<!DOCTYPE html>

<html lang="fr"> <head>     <meta charset="UTF-8">     <meta name="viewport" content="width=device-width, initial-scale=1.0">     <title>Connexion - Gargote</title>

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
        font-size: 28px;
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
        padding: 12px;
        color: #b00020;
        background: #ffe5e5;
        border-radius: 8px;
        font-size: 14px;
    }

    .success {
        padding: 12px;
        color: #166534;
        background: #dcfce7;
        border-radius: 8px;
        font-size: 14px;
    }

    .links {
        text-align: center;
        margin-top: 20px;
        color: #555;
        font-size: 14px;
    }

    a {
        color: #198754;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }

    /* Zone de renvoi de vérification */
    .verification-box {
        width: 420px;
        max-width: 100%;
        margin-top: 20px;
        padding: 25px;
        background: #fff;
        border: 1px solid #f0c36d;
        border-radius: 16px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.06);
    }

    .verification-box h3 {
        color: #9a6700;
        margin-top: 0;
        font-size: 18px;
    }

    .verification-box p {
        color: #555;
        font-size: 14px;
        line-height: 1.5;
    }

    .verification-box button {
        background: #d97706;
    }

    .verification-box button:hover {
        background: #b45309;
    }

    @media (max-width: 480px) {
        .container,
        .verification-box {
            padding: 24px;
        }
    }
</style>

</head>

<body>

<div class="container">

<h2>Connexion</h2>

<?php if (!empty($success)): ?>
    <p class="success">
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

    <label for="email">Adresse e-mail</label>

    <input
        type="email"
        id="email"
        name="email"
        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        placeholder="exemple@gmail.com"
        required
        autocomplete="email"
    >

    <label for="password">Mot de passe</label>

    <input
        type="password"
        id="password"
        name="password"
        placeholder="Votre mot de passe"
        required
        autocomplete="current-password"
    >

    <button type="submit" id="loginButton">
        Se connecter
    </button>

</form>

<div class="links">
    <p>
        <a href="/forgot-password">Mot de passe oublié ?</a>
    </p>

    <p>
        Pas encore de compte ?
        <a href="/register">Créer un compte</a>
    </p>
</div>

</div>

<?php if (!empty($emailNotVerified)): ?>

<div class="verification-box" id="resendVerification">

    <h3>Adresse e-mail non vérifiée</h3>

    <p>
        Votre adresse e-mail n'est pas encore confirmée.
        Vous pouvez demander un nouveau lien de vérification.
    </p>

    <form action="/resend-verification" method="POST">

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label for="verificationEmail">Adresse e-mail</label>

        <input
            type="email"
            name="email"
            id="verificationEmail"
            value="<?= htmlspecialchars($emailNotVerified, ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <button type="submit">
            Renvoyer le lien de vérification
        </button>

    </form>

</div>

<?php endif; ?>

<script>
    document.getElementById('loginForm').addEventListener('submit', function () {
        const button = document.getElementById('loginButton');

        button.disabled = true;
        button.textContent = 'Connexion en cours...';
    });
</script>

</body>
</html>