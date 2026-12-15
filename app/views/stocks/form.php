<?php

$stock = $stock ?? [];
$erreur = $erreur ?? null;

function e($valeur): string
{
    return htmlspecialchars(
        (string) ($valeur ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$produitId = (int) ($stock['produit_id'] ?? 0);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer le stock - Gargote</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/clients.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-4">

    <h2 class="mb-4">
        Gestion du stock : <?= e($stock['produit_nom'] ?? '') ?>
    </h2>

    <?php if ($erreur): ?>
        <div class="alert alert-danger">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-header">
            <h5 class="mb-0">État actuel du stock</h5>
        </div>

        <div class="card-body">

            <p>
                <strong>Produit :</strong>
                <?= e($stock['produit_nom'] ?? '') ?>
            </p>

            <p>
                <strong>Catégorie :</strong>
                <?= e($stock['categorie_nom'] ?? '') ?>
            </p>

            <p>
                <strong>Quantité disponible :</strong>
                <?= (int) ($stock['quantite'] ?? 0) ?>
            </p>

            <p>
                <strong>Seuil d'alerte :</strong>
                <?= (int) ($stock['seuil_alerte'] ?? 0) ?>
            </p>

        </div>
    </div>

    <!-- Modifier le seuil -->
    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">Modifier le seuil d'alerte</h5>
        </div>

        <div class="card-body">

            <form
                method="POST"
                action="/stocks/<?= $produitId ?>/seuil"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="mb-3">
                    <label class="form-label">
                        Seuil d'alerte
                    </label>

                    <input
                        type="number"
                        name="seuil_alerte"
                        class="form-control"
                        min="0"
                        required
                        value="<?= (int) ($stock['seuil_alerte'] ?? 5) ?>"
                    >

                    <small class="text-muted">
                        Une alerte sera affichée lorsque le stock
                        sera inférieur ou égal à ce seuil.
                    </small>
                </div>

                <button type="submit" class="btn btn-primary">
                    Enregistrer le seuil
                </button>

            </form>

        </div>
    </div>

    <!-- Entrée ou sortie -->
    <div class="card shadow-sm">

        <div class="card-header">
            <h5 class="mb-0">Enregistrer un mouvement de stock</h5>
        </div>

        <div class="card-body">

            <form
                method="POST"
                action="/stocks/<?= $produitId ?>/mouvement"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= e(csrfToken()) ?>"
                >

                <div class="mb-3">

                    <label class="form-label">
                        Type de mouvement
                    </label>

                    <select
                        name="type_mouvement"
                        class="form-select"
                        required
                    >
                        <option value="ENTREE">
                            Entrée de stock
                        </option>

                        <option value="SORTIE">
                            Sortie de stock
                        </option>
                    </select>

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Quantité
                    </label>

                    <input
                        type="number"
                        name="quantite"
                        class="form-control"
                        min="1"
                        required
                    >

                </div>

                <div class="mb-3">

                    <label class="form-label">
                        Motif
                    </label>

                    <textarea
                        name="motif"
                        class="form-control"
                        rows="3"
                        maxlength="255"
                        placeholder="Exemple : Achat de marchandises"
                    ></textarea>

                </div>

                <button type="submit" class="btn btn-success">
                    Enregistrer le mouvement
                </button>

            </form>

        </div>
    </div>

    <a href="/stocks" class="btn btn-secondary mt-3">
        Retour à la liste des stocks
    </a>

</div>

<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>