<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - Gargote</title>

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

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 12px;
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

        .error, .success {
            padding: 10px;
            border-radius: 5px;
        }

        .error {
            color: #b00020;
            background: #ffe5e5;
        }

        .success {
            color: #146c43;
            background: #d1e7dd;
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

    <form method="POST" action="/register">
        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>"
        >

        <label>Nom</label>
        <input
            type="text"
            name="nom"
            value="<?= htmlspecialchars($old['nom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Prénom</label>
        <input
            type="text"
            name="prenom"
            value="<?= htmlspecialchars($old['prenom'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Email</label>
        <input
            type="email"
            name="email"
            value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
            required
        >

        <label>Mot de passe</label>
        <input
            type="password"
            name="password"
            minlength="8"
            required
        >

        <label>Confirmer le mot de passe</label>
        <input
            type="password"
            name="confirm_password"
            minlength="8"
            required
        >

        <button type="submit" id="registerButton">
            S'inscrire
        </button>
    </form>

    <p style="text-align:center">
        Déjà inscrit ?
        <a href="/login">Se connecter</a>
    </p>

</div>

<script>
document.querySelector('form').addEventListener('submit', function () {
    const button = document.getElementById('registerButton');

    button.disabled = true;
    button.textContent = 'Inscription en cours...';
});
</script>
</body>
</html>