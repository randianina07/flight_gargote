<?php

$mouvements = $mouvements ?? [];
$recherche = $recherche ?? '';
$page = $page ?? 1;
$nombrePages = $nombrePages ?? 1;

function e($valeur): string
{
    return htmlspecialchars(
        (string) ($valeur ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Historique des stocks - Gargote</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/clients.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Historique des mouvements</h2>
            <p class="text-muted">
                Consultez toutes les entrées et sorties de stock.
            </p>
        </div>

        <a href="/stocks" class="btn btn-secondary">
            Retour aux stocks
        </a>

    </div>

    <form method="GET" action="/stocks/mouvements" class="mb-3">

        <div class="input-group">

            <input
                type="text"
                name="recherche"
                class="form-control"
                placeholder="Rechercher un produit..."
                value="<?= e($recherche) ?>"
            >

            <button type="submit" class="btn btn-primary">
                Rechercher
            </button>

        </div>

    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (empty($mouvements)): ?>

                <div class="alert alert-info">
                    Aucun mouvement enregistré.
                </div>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-bordered table-hover align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th>Date</th>
                                <th>Produit</th>
                                <th>Type</th>
                                <th>Quantité</th>
                                <th>Avant</th>
                                <th>Après</th>
                                <th>Utilisateur</th>
                                <th>Motif</th>
                            </tr>
                        </thead>

                        <tbody>

                        <?php foreach ($mouvements as $mouvement): ?>

                            <tr>

                                <td>
                                    <?= e($mouvement['date_mouvement']) ?>
                                </td>

                                <td>
                                    <?= e($mouvement['produit_nom']) ?>
                                </td>

                                <td>
                                    <?php if ($mouvement['type_mouvement'] === 'ENTREE'): ?>

                                        <span class="badge bg-success">
                                            Entrée
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-danger">
                                            Sortie
                                        </span>

                                    <?php endif; ?>
                                </td>

                                <td>
                                    <?= (int) $mouvement['quantite'] ?>
                                </td>

                                <td>
                                    <?= (int) $mouvement['quantite_avant'] ?>
                                </td>

                                <td>
                                    <?= (int) $mouvement['quantite_apres'] ?>
                                </td>

                                <td>
                                    <?= e(
                                        $mouvement['prenom_utilisateur']
                                        . ' '
                                        . $mouvement['utilisateur_nom']
                                    ) ?>
                                </td>

                                <td>
                                    <?= e($mouvement['motif'] ?? '-') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

                <!-- Pagination -->
                <?php if (($total ?? 0) > 0): ?>

                    <nav>
                        <ul class="pagination">

                            <?php for ($i = 1; $i <= $nombrePages; $i++): ?>

                                <li class="page-item <?= $i === $page ? 'active' : '' ?>">

                                    <a
                                        class="page-link"
                                        href="/stocks/mouvements?<?= htmlspecialchars(http_build_query(array_merge($_GET, ['page' => $i])), ENT_QUOTES, 'UTF-8') ?>"
                                    >
                                        <?= $i ?>
                                    </a>

                                </li>

                            <?php endfor; ?>

                        </ul>
                    </nav>

                <?php endif; ?>

            <?php endif; ?>

        </div>
    </div>

</div>

<script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>