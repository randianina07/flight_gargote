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

    <form method="GET" action="/stocks" class="mb-3">
        <div class="input-group">
            <input
                type="text"
                name="recherche"
                class="form-control"
                placeholder="Rechercher un produit..."
                value="<?= e($recherche) ?>"
            >

            <button class="btn btn-primary" type="submit">
                Rechercher
            </button>

            <a href="/stocks" class="btn btn-secondary">
                Réinitialiser
            </a>
        </div>
    </form>

    <div class="card shadow-sm">
        <div class="card-body">

            <?php if (empty($stocks)): ?>

                <div class="alert alert-warning mb-0">
                    Aucun stock trouvé.
                </div>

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

    <a href="/produits" class="btn btn-secondary mt-3">
        Retour aux produits
    </a>

</div>

<script src="/js/bootstrap.bundle.min.js"></script>
</body>
</html>