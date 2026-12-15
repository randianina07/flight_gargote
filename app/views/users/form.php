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
    .user-form { 
        max-width: 650px; 
        margin: 0 auto; 
    }

    .user-form label { 
        display:block; 
        font-weight:600; 
        margin:12px 0 6px; 
        color:#526477; 
    }

    .user-form input, .user-form select {
        width:100%; 
        margin-bottom:10px; 
    }

    .user-form h1 { 
        color:#20364b; 
    }
    </style>
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>

<div class="card card-body user-form">
<h1 class="h3 mb-4"><?= $user ? 'Modifier un utilisateur' : 'Créer un utilisateur' ?></h1>

<form method="POST" action="<?= $e($action) ?>">

    <input type="hidden" name="csrf_token"
           value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

    <label>Nom</label>
    <input class="form-control" type="text" name="nom" required
           value="<?= $e($user['nom'] ?? '') ?>">

    <br><br>

    <label>Prénom</label>
    <input class="form-control" type="text" name="prenom" required
           value="<?= $e($user['prenom'] ?? '') ?>">

    <br><br>

    <label>Email</label>
    <input class="form-control" type="email" name="email" required
           value="<?= $e($user['email'] ?? '') ?>">

    <br><br>

    <?php if (!$user): ?>
        <label>Mot de passe</label>
        <input class="form-control" type="password" name="password" minlength="8" required>
        <br><br>
    <?php endif; ?>

    <?php if (!$user): ?>
        <label>Rôle</label>
        <select class="form-select" name="role" required>
            <option value="UTILISATEUR">Utilisateur</option>
            <option value="GESTIONNAIRE">Gestionnaire</option>
            <option value="ADMINISTRATEUR">Administrateur</option>
        </select>
        <br><br>
    <?php endif; ?>

    <button class="btn btn-primary" type="submit">
        <?= $user ? 'Enregistrer les modifications' : 'Créer le compte' ?>
    </button>

    <a href="/admin/utilisateurs">Annuler</a>

</form>
</div>

<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>