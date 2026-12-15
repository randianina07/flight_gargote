<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détail catégorie</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">

    <h1 class="mb-4">Détail de la catégorie</h1>

    <div class="card">
        <div class="card-body">

            <p>
                <strong>Identifiant :</strong>
                <?= (int) $categorie['id'] ?>
            </p>

            <p>
                <strong>Nom :</strong>
                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Description :</strong>
                <?= nl2br(htmlspecialchars($categorie['description'] ?? '', ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <p>
                <strong>Nombre de produits :</strong>
                <?= (int) $categorie['nombre_produits'] ?>
            </p>

            <p>
                <strong>Créée le :</strong>
                <?= htmlspecialchars($categorie['created_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <a href="/categories" class="btn btn-secondary">Retour</a>

            <?php if (($_SESSION['user']['role'] ?? '') === 'GESTIONNAIRE'): ?>
                <a
                    href="/categories/<?= (int) $categorie['id'] ?>/modifier"
                    class="btn btn-warning"
                >
                    Modifier
                </a>
            <?php endif; ?>

        </div>
    </div>

</div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>