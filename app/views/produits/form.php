<?php
$modification = !empty($produit['id']);

$valeur = function (string $champ) use ($produit): string {
    return htmlspecialchars(
        (string) ($produit[$champ] ?? ''),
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
    <title><?= $modification ? 'Modifier' : 'Ajouter' ?> un produit</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">

    <h1 class="mb-4">
        <?= $modification ? 'Modifier un produit' : 'Ajouter un produit' ?>
    </h1>

    <?php if (!empty($erreur)): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= $modification
            ? '/produits/' . (int) $produit['id'] . '/modifier'
            : '/produits' ?>"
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
                maxlength="150"
                value="<?= $valeur('nom') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="categorie_id" class="form-label">Catégorie *</label>
            <select
                id="categorie_id"
                name="categorie_id"
                class="form-select"
                required
            >
                <option value="">Sélectionner une catégorie</option>

                <?php foreach ($categories as $categorie): ?>
                    <option
                        value="<?= (int) $categorie['id'] ?>"
                        <?= (int) ($produit['categorie_id'] ?? 0) === (int) $categorie['id']
                            ? 'selected'
                            : '' ?>
                    >
                        <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea
                id="description"
                name="description"
                class="form-control"
                rows="3"
            ><?= $valeur('description') ?></textarea>
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix (Ar) *</label>
            <input
                type="number"
                id="prix"
                name="prix"
                class="form-control"
                min="0"
                step="0.01"
                value="<?= $valeur('prix') ?>"
                required
            >
        </div>

        <div class="mb-3">
            <label for="actif" class="form-label">Disponibilité</label>
            <select id="actif" name="actif" class="form-select">
                <option
                    value="1"
                    <?= (string) ($produit['actif'] ?? '1') === '1'
                        ? 'selected'
                        : '' ?>
                >
                    Disponible
                </option>

                <option
                    value="0"
                    <?= (string) ($produit['actif'] ?? '1') === '0'
                        ? 'selected'
                        : '' ?>
                >
                    Indisponible
                </option>
            </select>
        </div>

        <div class="alert alert-info">
            Le stock initial est automatiquement créé à 0.
            Vous pourrez gérer la quantité et le seuil d'alerte
            depuis le module Stock.
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $modification ? 'Enregistrer les modifications' : 'Créer le produit' ?>
        </button>

        <a href="/produits" class="btn btn-secondary">Annuler</a>

    </form>

</div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>