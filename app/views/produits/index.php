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
    <link rel="stylesheet" href="/css/clients.css">
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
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

        <form method="GET" action="/produits" class="card card-body mb-4" data-live-search>
            <div class="row g-2 align-items-end">
                <div class="col-md-3"><label class="form-label">Recherche</label><input type="search" name="recherche" class="form-control" placeholder="Nom ou description…" value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"></div>
                <div class="col-md-2"><label class="form-label">Catégorie</label><select name="categorie_id" class="form-select"><option value="">Toutes</option><?php foreach($categories as $categorie): ?><option value="<?= (int)$categorie['id'] ?>" <?= (int)($categorieId??0)===(int)$categorie['id']?'selected':'' ?>><?= htmlspecialchars($categorie['nom'],ENT_QUOTES,'UTF-8') ?></option><?php endforeach ?></select></div>
                <div class="col-md-2"><label class="form-label">Disponibilité</label><select name="statut" class="form-select"><option value="">Toutes</option><option value="1" <?= ($statut??'')==='1'?'selected':'' ?>>Actif</option><option value="0" <?= ($statut??'')==='0'?'selected':'' ?>>Inactif</option></select></div>
                <div class="col-md-2"><label class="form-label">Trier par</label><select name="tri" class="form-select"><option value="nom" <?= ($tri??'')==='nom'?'selected':'' ?>>Nom</option><option value="prix" <?= ($tri??'')==='prix'?'selected':'' ?>>Prix</option><option value="stock" <?= ($tri??'')==='stock'?'selected':'' ?>>Stock</option><option value="date" <?= ($tri??'')==='date'?'selected':'' ?>>Date</option></select></div>
                <div class="col-md-1"><label class="form-label">Ordre</label><select name="ordre" class="form-select"><option value="ASC" <?= ($ordre??'')==='ASC'?'selected':'' ?>>↑</option><option value="DESC" <?= ($ordre??'')==='DESC'?'selected':'' ?>>↓</option></select></div>
                <div class="col-md-2"><label class="form-label">Du / au</label><input type="date" name="date_du" class="form-control mb-1" value="<?= htmlspecialchars($dateDu??'') ?>"><input type="date" name="date_au" class="form-control" value="<?= htmlspecialchars($dateAu??'') ?>"></div>
                <div class="col-12"><button type="submit" class="btn btn-primary">Appliquer</button> <a href="/produits" class="btn btn-outline-secondary">Réinitialiser</a></div>
            </div>
        </form>

        <?php if (empty($produits)): ?>
            <div class="empty-state"><h3>📦 Aucun produit correspondant</h3><p>Modifiez votre recherche ou réinitialisez les filtres.</p></div>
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

        <?php if (($total ?? 0) > 0): ?>
            <nav>
                <ul class="pagination">

                    <?php for ($i = 1; $i <= $nombrePages; $i++): ?>
                        <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                            <a class="page-link"
                                href="/produits?<?= htmlspecialchars(http_build_query(array_merge($_GET, ['page' => $i])), ENT_QUOTES, 'UTF-8') ?>">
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
    <a href="<?= htmlspecialchars(AuthMiddleware::homeUrl(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Retour</a>

    </div>

<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>

</html>