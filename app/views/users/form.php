<?php
$e = fn($v) => htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');

$user = $user ?? null;
$action = $action ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $user ? 'Modifier un utilisateur' : 'Créer un utilisateur' ?></title>
<style>
    * {
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f1f5f9;
        margin: 0;
        padding: 40px 20px;
        color: #1e293b;
    }

    h1 {
        text-align: center;
        color: #1e40af;
        margin-bottom: 25px;
    }

    form {
        max-width: 550px;
        margin: 0 auto;
        background: white;
        padding: 35px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
    }

    label {
        display: block;
        font-weight: bold;
        margin-bottom: 8px;
        color: #334155;
    }

    input,
    select {
        width: 100%;
        padding: 12px;
        margin-bottom: 20px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        font-size: 15px;
        outline: none;
        transition: border 0.2s, box-shadow 0.2s;
    }

    input:focus,
    select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    button {
        width: 100%;
        padding: 13px;
        background: #2563eb;
        color: white;
        border: none;
        border-radius: 7px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: background 0.2s;
    }

    button:hover {
        background: #1d4ed8;
    }

    form a {
        display: block;
        text-align: center;
        margin-top: 18px;
        color: #64748b;
        text-decoration: none;
    }

    form a:hover {
        color: #2563eb;
    }

    @media (max-width: 600px) {
        body {
            padding: 20px 12px;
        }

        form {
            padding: 22px;
        }
    }
</style>
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>

<h1><?= $user ? 'Modifier un utilisateur' : 'Créer un utilisateur' ?></h1>

<form method="POST" action="<?= $e($action) ?>">

    <input type="hidden" name="csrf_token"
           value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

    <label>Nom</label>
    <input type="text" name="nom" required
           value="<?= $e($user['nom'] ?? '') ?>">

    <br><br>

    <label>Prénom</label>
    <input type="text" name="prenom" required
           value="<?= $e($user['prenom'] ?? '') ?>">

    <br><br>

    <label>Email</label>
    <input type="email" name="email" required
           value="<?= $e($user['email'] ?? '') ?>">

    <br><br>

    <?php if (!$user): ?>
        <label>Mot de passe</label>
        <input type="password" name="password" minlength="8" required>
        <br><br>
    <?php endif; ?>

    <?php if (!$user): ?>
        <label>Rôle</label>
        <select name="role" required>
            <option value="UTILISATEUR">Utilisateur</option>
            <option value="GESTIONNAIRE">Gestionnaire</option>
            <option value="ADMINISTRATEUR">Administrateur</option>
        </select>
        <br><br>
    <?php endif; ?>

    <button type="submit">
        <?= $user ? 'Enregistrer les modifications' : 'Créer le compte' ?>
    </button>

    <a href="/admin/utilisateurs">Annuler</a>

</form>

<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>