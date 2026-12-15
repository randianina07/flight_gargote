<!DOCTYPE html>

<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gargote</title>

<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: linear-gradient(135deg, #fff1dc, #f3f6fa);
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
        color: #294b66;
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
        border-color: #294b66;
        box-shadow: 0 0 0 3px rgba(25, 135, 84, 0.12);
    }

    button {
        width: 100%;
        padding: 13px;
        margin-top: 22px;
        background: #294b66;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.2s;
    }

    button:hover {
        background: #20364b;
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
        color: #20364b;
        background: #fff1dc;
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
        color: #294b66;
        text-decoration: none;
        font-weight: bold;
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

<h2>Créer un compte</h2>

<?php if (!empty($error)): ?>
    <p class="error">
        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<?php if (!empty($success)): ?>
    <p class="success">
        <?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?>
    </p>
<?php endif; ?>

<form method="POST" action="/register" id="registerForm">

    <input
        type="hidden"
        name="csrf_token"
        value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
    >

    <label for="nom">Nom</label>
    <input
        type="text"
        id="nom"
        name="nom"
        value="<?= htmlspecialchars($old['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        required
    >

    <label for="prenom">Prénom</label>
    <input
        type="text"
        id="prenom"
        name="prenom"
        value="<?= htmlspecialchars($old['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        required
    >

    <label for="email">Adresse e-mail</label>
    <input
        type="email"
        id="email"
        name="email"
        value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
        placeholder="exemple@gmail.com"
        required
    >

    <label for="password">Mot de passe</label>
    <input
        type="password"
        id="password"
        name="password"
        minlength="8"
        required
        autocomplete="new-password"
    >

    <label for="confirm_password">Confirmer le mot de passe</label>
    <input
        type="password"
        id="confirm_password"
        name="confirm_password"
        minlength="8"
        required
        autocomplete="new-password"
    >

    <button type="submit" id="registerButton">
        S'inscrire
    </button>

</form>

<div class="links">
    Déjà inscrit ?
    <a href="/login">Se connecter</a>
</div>

</div>

<script>
document.getElementById('registerForm').addEventListener('submit', function () {
    const button = document.getElementById('registerButton');

    button.disabled = true;
    button.textContent = 'Inscription en cours...';
});
</script>

</body>
</html>