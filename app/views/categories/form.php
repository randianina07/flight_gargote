<?php
$modification = !empty($categorie['id']);

$valeur = function (string $champ) use ($categorie): string {
    return htmlspecialchars(
        $categorie[$champ] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );
};
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $modification ? 'Modifier' : 'Ajouter' ?> une catégorie</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">

    <h1 class="mb-4">
        <?= $modification ? 'Modifier une catégorie' : 'Ajouter une catégorie' ?>
    </h1>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= $modification
            ? '/categories/' . (int) $categorie['id'] . '/modifier'
            : '/categories' ?>"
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
                maxlength="100"
                value="<?= $valeur('nom') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-control"
                rows="4"
            ><?= $valeur('description') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $modification ? 'Enregistrer' : 'Créer' ?>
        </button>

        <a href="/categories" class="btn btn-secondary">Annuler</a>
    </form>

</div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>