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
                        <?= (int) ($produit['categorie_id'] ?? 0) === (int) $categorie['id'] ? 'selected' : '' ?>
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

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="stock" class="form-label">Stock *</label>
                <input
                    type="number"
                    id="stock"
                    name="stock"
                    class="form-control"
                    min="0"
                    step="1"
                    value="<?= $valeur('stock') ?>"
                    required
                >
            </div>

            <div class="col-md-6 mb-3">
                <label for="seuil_stock" class="form-label">Seuil d'alerte *</label>
                <input
                    type="number"
                    id="seuil_stock"
                    name="seuil_stock"
                    class="form-control"
                    min="0"
                    step="1"
                    value="<?= $valeur('seuil_stock') ?>"
                    required
                >
            </div>
        </div>

        <div class="mb-3">
            <label for="disponible" class="form-label">Disponibilité</label>
            <select id="disponible" name="disponible" class="form-select">
                <option value="1" <?= (string) ($produit['disponible'] ?? '1') === '1' ? 'selected' : '' ?>>
                    Disponible
                </option>

                <option value="0" <?= (string) ($produit['disponible'] ?? '1') === '0' ? 'selected' : '' ?>>
                    Indisponible
                </option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">
            <?= $modification ? 'Enregistrer les modifications' : 'Créer le produit' ?>
        </button>

        <a href="/produits" class="btn btn-secondary">Annuler</a>

    </form>

</div>

</body>
</html>