<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail du produit</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Détail du produit</h1>

    <div class="card">
        <div class="card-body">

            <p>
                <strong>Identifiant :</strong>
                <?= (int) $produit['id'] ?>
            </p>

            <p>
                <strong>Nom :</strong>
                <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Catégorie :</strong>
                <?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Description :</strong>
                <?= nl2br(htmlspecialchars($produit['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <p>
                <strong>Prix :</strong>
                <?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar
            </p>

            <p>
                <strong>Stock :</strong>
                <?= (int) $produit['stock'] ?>
            </p>

            <p>
                <strong>Seuil d'alerte :</strong>
                <?= (int) $produit['seuil_stock'] ?>
            </p>

            <p>
                <strong>Disponibilité :</strong>
                <?= (int) $produit['disponible'] === 1 ? 'Disponible' : 'Indisponible' ?>
            </p>

            <p>
                <strong>Créé le :</strong>
                <?= htmlspecialchars($produit['created_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <a href="/produits" class="btn btn-secondary">Retour</a>

            <?php if (($_SESSION['user']['role'] ?? '') === 'GESTIONNAIRE'): ?>
                <a
                    href="/produits/<?= (int) $produit['id'] ?>/modifier"
                    class="btn btn-warning"
                >
                    Modifier
                </a>
            <?php endif; ?>

        </div>
    </div>

</div>

</body>
</html>