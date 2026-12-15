<?php
$commandes = $commandes ?? [];
$gestionnaire = $gestionnaire ?? false;

function e($valeur): string
{
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = $_SESSION['message'] ?? null;
unset($_SESSION['message']);
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des commandes - Gargote</title>

    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/clients.css">
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Gestion des commandes</h2>
            <p class="text-muted mb-0">
                Liste des commandes enregistrées.
            </p>
        </div>

        <a href="/commandes/nouveau" class="btn btn-primary">
            + Nouvelle commande
        </a>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-info alert-dismissible fade show">
            <?= e($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <form method="GET" action="/commandes" class="card card-body mb-4" data-live-search><div class="row g-2 align-items-end">
        <div class="col-md-3"><label class="form-label">Recherche</label><input type="search" name="recherche" class="form-control" placeholder="Numéro ou client" value="<?= e($recherche??'') ?>"></div>
        <div class="col-md-2"><label class="form-label">Statut</label><select name="statut" class="form-select"><option value="">Tous</option><?php foreach(($statuts??[]) as $st): ?><option value="<?= e($st['code']) ?>" <?= ($statut??'')===$st['code']?'selected':'' ?>><?= e($st['libelle']) ?></option><?php endforeach ?></select></div>
        <div class="col-md-2"><label class="form-label">Date du</label><input type="date" name="date_du" class="form-control" value="<?= e($dateDu??'') ?>"></div>
        <div class="col-md-2"><label class="form-label">Date au</label><input type="date" name="date_au" class="form-control" value="<?= e($dateAu??'') ?>"></div>
        <div class="col-md-2"><label class="form-label">Tri</label><select name="tri" class="form-select"><option value="date" <?= ($tri??'')==='date'?'selected':'' ?>>Date</option><option value="numero" <?= ($tri??'')==='numero'?'selected':'' ?>>Numéro</option><option value="total" <?= ($tri??'')==='total'?'selected':'' ?>>Total</option><option value="statut" <?= ($tri??'')==='statut'?'selected':'' ?>>Statut</option></select></div>
        <div class="col-md-1"><label class="form-label">Ordre</label><select name="ordre" class="form-select"><option value="DESC" <?= ($ordre??'DESC')==='DESC'?'selected':'' ?>>↓</option><option value="ASC" <?= ($ordre??'')==='ASC'?'selected':'' ?>>↑</option></select></div>
        <div class="col-12"><button class="btn btn-primary">Appliquer</button> <a href="/commandes" class="btn btn-outline-secondary">Réinitialiser</a></div>
    </div></form>

    <?php if (empty($commandes)): ?>

        <div class="empty-state"><h3>🧾 Aucune commande trouvée</h3><p>Modifiez les filtres ou créez une nouvelle commande.</p><a href="/commandes/nouveau" class="btn btn-primary">Créer une commande</a></div>

    <?php else: ?>

        <div class="card shadow-sm">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead class="table-light">
                            <tr>
                                <th>Numéro</th>
                                <th>Date</th>
                                <th>Client</th>

                                <?php if ($gestionnaire): ?>
                                    <th>Créée par</th>
                                <?php endif; ?>

                                <th>Total</th>
                                <th>Statut</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($commandes as $commande): ?>

                                <?php
                                $statut = $commande['statut_code'] ?? '';

                                $couleurs = [
                                    'EN_ATTENTE' => 'warning',
                                    'EN_PREPARATION' => 'primary',
                                    'TERMINEE' => 'success',
                                    'ANNULEE' => 'danger'
                                ];

                                $couleur = $couleurs[$statut] ?? 'secondary';
                                ?>

                                <tr>
                                    <td>
                                        <strong><?= e($commande['numero']) ?></strong>
                                    </td>

                                    <td>
                                        <?= e($commande['date_commande']) ?>
                                    </td>

                                    <td>
                                        <?php if (!empty($commande['client_id'])): ?>
                                            <?= e($commande['client_prenom']) ?>
                                            <?= e($commande['client_nom']) ?>
                                        <?php else: ?>
                                            <span class="text-muted">Client non renseigné</span>
                                        <?php endif; ?>
                                    </td>

                                    <?php if ($gestionnaire): ?>
                                        <td>
                                            <?= e($commande['utilisateur_prenom']) ?>
                                            <?= e($commande['utilisateur_nom']) ?>
                                        </td>
                                    <?php endif; ?>

                                    <td>
                                        <strong>
                                            <?= number_format((float) $commande['total'], 2, ',', ' ') ?>
                                            Ar
                                        </strong>
                                    </td>

                                    <td>
                                        <span class="badge bg-<?= e($couleur) ?>">
                                            <?= e($commande['statut_libelle']) ?>
                                        </span>
                                    </td>

                                    <td class="text-center">
                                        <a
                                            href="/commandes/<?= (int) $commande['id'] ?>"
                                            class="btn btn-sm btn-outline-primary"
                                        >
                                            Détails
                                        </a>

                                        <?php if (
                                            ($commande['statut_code'] ?? '') === 'EN_ATTENTE'
                                        ): ?>
                                            <a
                                                href="/commandes/<?= (int) $commande['id'] ?>/modifier"
                                                class="btn btn-sm btn-outline-warning"
                                            >
                                                Modifier
                                            </a>
                                        <?php endif; ?>
                                    </td>
                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>
                </div>

            </div>
        </div>

    <?php endif; ?>

    <?php if (($total ?? 0) > 0): ?><nav aria-label="Pagination"><ul class="pagination mt-3"><?php for($i=1;$i<=$nombrePages;$i++): ?><li class="page-item <?= $page===$i?'active':'' ?>"><a class="page-link" href="/commandes?<?= e(http_build_query(array_merge($_GET,['page'=>$i]))) ?>"><?= $i ?></a></li><?php endfor ?></ul></nav><?php endif ?>
    <p class="text-muted">Total : <?= (int)($total??0) ?> commande(s).</p>
    <a href="<?= htmlspecialchars(AuthMiddleware::homeUrl(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Retour</a>

</div>
    

<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>