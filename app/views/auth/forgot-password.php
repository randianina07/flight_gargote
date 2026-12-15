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
        margin-bottom: 20px;
        font-size: 27px;
    }

    .description {
        color: #555;
        font-size: 14px;
        line-height: 1.6;
        text-align: center;
        margin-bottom: 25px;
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

    .message {
        background: #dcfce7;
        color: #166534;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
    }

    .error {
        background: #ffe5e5;
        color: #b00020;
        padding: 12px;
        border-radius: 8px;
        font-size: 14px;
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

<h2>Mot de passe oublié ?</h2>

<p class="description">
    Saisissez votre adresse e-mail pour recevoir un lien
    de réinitialisation de votre mot de passe.
</p>

<?php if (!empty($message)): ?>
    <p class="message"><?= $e($message) ?></p>
<?php endif; ?>

<?php if (!empty($error)): ?>
    <p class="error"><?= $e($error) ?></p>
<?php endif; ?>

<form action="/forgot-password" method="POST" id="forgotForm">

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
        placeholder="exemple@gmail.com"
        required
        autocomplete="email"
    >

    <button type="submit" id="forgotButton">
        Envoyer le lien
    </button>

</form>

<a href="/login">Retour à la connexion</a>

</div>

<script>
document.getElementById('forgotForm').addEventListener('submit', function () {
    const button = document.getElementById('forgotButton');

    button.disabled = true;
    button.textContent = 'Envoi en cours...';
});
</script>

</body>
</html>