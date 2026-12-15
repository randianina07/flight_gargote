<?php
$produits = $produits ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Produits supprimés</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
    

    <h2>Produits supprimés</h2>

    <a href="/produits" class="btn btn-secondary mb-3">
        Retour aux produits
    </a>

    <?php if (empty($produits)): ?>

        <div class="alert alert-info">
            Aucun produit supprimé.
        </div>

    <?php else: ?>

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($produits as $produit): ?>

                    <tr>
                        <td>
                            <?= htmlspecialchars($produit['nom']) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($produit['categorie_nom']) ?>
                        </td>

                        <td>
                            <?= number_format((float) $produit['prix'], 2, ',', ' ') ?>
                        </td>

                        <td>
                            <form
                                method="POST"
                                action="/produits/<?= (int) $produit['id'] ?>/reactiver"
                                onsubmit="return confirm('Voulez-vous vraiment réactiver ce produit ?');"
                            >
                                <input
                                    type="hidden"
                                    name="csrf_token"
                                    value="<?= htmlspecialchars(csrfToken()) ?>"
                                >

                                <button type="submit" class="btn btn-success btn-sm">
                                    Réactiver
                                </button>
                            </form>
                        </td>
                    </tr>

                <?php endforeach; ?>
            </tbody>

        </table>

    <?php endif; ?>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>