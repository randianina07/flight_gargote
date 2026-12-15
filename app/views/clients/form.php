<?php
$modification = !empty($client['id']);
$titre = $modification ? 'Modifier un client' : 'Ajouter un client';

$valeur = function (string $champ) use ($client): string {
    return htmlspecialchars(
        $client[$champ] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
};
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $titre ?></title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">

    <h1 class="mb-4"><?= $titre ?></h1>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= $modification
            ? '/clients/' . (int) $client['id'] . '/modifier'
            : '/clients' ?>"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
        >

        <div class="mb-3">
            <label for="nom" class="form-label">Nom *</label>
            <input
                type="text"
                id="nom"
                name="nom"
                class="form-control"
                value="<?= $valeur('nom') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom *</label>
            <input
                type="text"
                id="prenom"
                name="prenom"
                class="form-control"
                value="<?= $valeur('prenom') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone *</label>
            <input
                type="tel"
                id="telephone"
                name="telephone"
                class="form-control"
                value="<?= $valeur('telephone') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                value="<?= $valeur('email') ?>"
            >
        </div>

        <div class="mb-3">
            <label for="adresse" class="form-label">Adresse *</label>
            <textarea
                id="adresse"
                name="adresse"
                class="form-control"
                rows="3"
                required
            ><?= $valeur('adresse') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $modification ? 'Enregistrer les modifications' : 'Créer le client' ?>
        </button>

        <a href="/clients" class="btn btn-secondary">
            Annuler
        </a>

    </form>

</div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
<!-- </html> test -->