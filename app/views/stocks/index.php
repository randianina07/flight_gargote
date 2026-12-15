<?php

$stocks = $stocks ?? [];
$recherche = $recherche ?? '';

function e($valeur): string
{
    return htmlspecialchars(
        (string) ($valeur ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des stocks - Gargote</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/clients.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestion des stocks</h2>
            <p class="text-muted">Consultez les quantités disponibles et les alertes.</p>
        </div>

        <a href="/stocks/mouvements" class="btn btn-outline-primary">
            Historique des mouvements
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <form method="GET" action="/stocks" class="card card-body mb-3" data-live-search><div class="row g-2 align-items-end">
        <div class="col-md-4"><label class="form-label">Recherche</label><input type="search" name="recherche" class="form-control" placeholder="Produit ou catégorie" value="<?= e($recherche) ?>"></div>
        <div class="col-md-3"><label class="form-label">État du stock</label><select name="etat" class="form-select"><option value="">Tous</option><option value="RUPTURE" <?= ($etat??'')==='RUPTURE'?'selected':'' ?>>Rupture</option><option value="FAIBLE" <?= ($etat??'')==='FAIBLE'?'selected':'' ?>>Stock faible</option><option value="NORMAL" <?= ($etat??'')==='NORMAL'?'selected':'' ?>>Normal</option></select></div>
        <div class="col-md-3"><label class="form-label">Trier par</label><select name="tri" class="form-select"><option value="nom" <?= ($tri??'')==='nom'?'selected':'' ?>>Produit</option><option value="quantite" <?= ($tri??'')==='quantite'?'selected':'' ?>>Quantité</option><option value="categorie" <?= ($tri??'')==='categorie'?'selected':'' ?>>Catégorie</option><option value="date" <?= ($tri??'')==='date'?'selected':'' ?>>Mise à jour</option></select></div>
        <div class="col-md-2"><label class="form-label">Ordre</label><select name="ordre" class="form-select"><option value="ASC" <?= ($ordre??'')==='ASC'?'selected':'' ?>>Croissant</option><option value="DESC" <?= ($ordre??'')==='DESC'?'selected':'' ?>>Décroissant</option></select></div>
        <div class="col-12"><button class="btn btn-primary">Appliquer</button> <a href="/stocks" class="btn btn-outline-secondary">Réinitialiser</a></div>
    </div></form>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (empty($stocks)): ?>

                <div class="empty-state"><h3>📦 Aucun stock correspondant</h3><p class="mb-0">Modifiez vos critères ou réinitialisez les filtres.</p></div>

            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Produit</th>
                                <th>Catégorie</th>
                                <th>Quantité disponible</th>
                                <th>Seuil d'alerte</th>
                                <th>État</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($stocks as $stock): ?>

                            <tr>
                                <td><?= e($stock['produit_nom']) ?></td>

                                <td><?= e($stock['categorie_nom']) ?></td>

                                <td>
                                    <strong>
                                        <?= (int) $stock['quantite'] ?>
                                    </strong>
                                </td>

                                <td>
                                    <?= (int) $stock['seuil_alerte'] ?>
                                </td>

                                <td>
                                    <?php if ($stock['etat'] === 'RUPTURE'): ?>
                                        <span class="badge bg-danger">
                                            Rupture
                                        </span>

                                    <?php elseif ($stock['etat'] === 'FAIBLE'): ?>
                                        <span class="badge bg-warning text-dark">
                                            Stock faible
                                        </span>

                                    <?php else: ?>
                                        <span class="badge bg-success">
                                            Normal
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <a
                                        href="/stocks/<?= (int) $stock['produit_id'] ?>/modifier"
                                        class="btn btn-sm btn-primary"
                                    >
                                        Gérer
                                    </a>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>

    <?php if (($total ?? 0) > 0): ?><nav aria-label="Pagination"><ul class="pagination mt-3"><?php for($i=1;$i<=$nombrePages;$i++): ?><li class="page-item <?= $page===$i?'active':'' ?>"><a class="page-link" href="/stocks?<?= e(http_build_query(array_merge($_GET,['page'=>$i]))) ?>"><?= $i ?></a></li><?php endfor ?></ul></nav><?php endif ?>
    <p class="text-muted">Total : <?= (int)($total??0) ?> ligne(s) de stock.</p>
    <a href="/produits" class="btn btn-secondary mt-3">
        Retour aux produits
    </a>

</div>


<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>