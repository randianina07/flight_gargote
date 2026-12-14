<?php
$role = $_SESSION['user']['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Produits</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>

<body>

    <div class="container mt-5">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Produits</h1>

            <?php if ($role === 'GESTIONNAIRE'): ?>
                <a href="/produits/nouveau" class="btn btn-primary">
                    Ajouter un produit
                </a>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-info">
                <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <form method="GET" action="/produits" class="mb-4">
            <div class="row g-2">

                <div class="col-md-6">
                    <input type="search" name="recherche" class="form-control" placeholder="Rechercher un produit..."
                        value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">
                </div>

                <div class="col-md-4">
                    <select name="categorie_id" class="form-select">
                        <option value="">Toutes les catégories</option>

                        <?php foreach ($categories as $categorie): ?>
                            <option value="<?= (int) $categorie['id'] ?>" <?= (int) ($categorieId ?? 0) === (int) $categorie['id']
                                   ? 'selected'
                                   : '' ?>>
                                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-outline-primary w-100">
                        Rechercher
                    </button>
                </div>

            </div>
        </form>

        <?php if (empty($produits)): ?>
            <div class="alert alert-warning">
                Aucun produit trouvé.
            </div>
        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Catégorie</th>
                            <th>Prix</th>
                            <th>Stock</th>
                            <th>Disponibilité</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($produits as $produit): ?>
                            <tr>
                                <td><?= (int) $produit['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($produit['categorie_nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= number_format((float) $produit['prix'], 0, ',', ' ') ?> Ar
                                </td>

                                <td>
                                    <?php
                                    $quantite = (int) ($produit['stock'] ?? 0);
                                    $seuil = (int) ($produit['seuil_stock'] ?? 5);
                                    ?>

                                    <?php if ($quantite <= $seuil): ?>
                                        <span class="badge bg-danger">
                                            <?= $quantite ?>
                                            (Stock faible)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            <?= $quantite ?>
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?php if ((int) $produit['actif'] === 1): ?>
                                        <span class="badge bg-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Indisponible</span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a href="/produits/<?= (int) $produit['id'] ?>" class="btn btn-sm btn-info">
                                        Détails
                                    </a>

                                    <?php if ($role === 'GESTIONNAIRE'): ?>
                                        <a href="/produits/<?= (int) $produit['id'] ?>/modifier" class="btn btn-sm btn-warning">
                                            Modifier
                                        </a>

                                        <form method="POST" action="/produits/<?= (int) $produit['id'] ?>/supprimer"
                                            class="d-inline" onsubmit="return confirm('Désactiver ce produit ?');">
                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Désactiver
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        <?php endif; ?>

        <?php if ($nombrePages > 1): ?>
            <nav>
                <ul class="pagination">

                    <?php for ($i = 1; $i <= $nombrePages; $i++): ?>
                        <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                            <a class="page-link"
                                href="/produits?recherche=<?= urlencode($recherche) ?>&categorie_id=<?= (int) ($categorieId ?? 0) ?>&page=<?= $i ?>">
                                <?= $i ?>
                            </a>
                        </li>
                    <?php endfor; ?>

                </ul>
            </nav>
        <?php endif; ?>

        <p class="text-muted">
            Total : <?= (int) $total ?> produit(s)
        </p>

        <a href="/dashboard" class="btn btn-secondary">Retour</a>
        <a href="/produits/supprimes" class="btn btn-outline-secondary">
            Voir les produits supprimés
        </a>

    </div>

</body>

</html>