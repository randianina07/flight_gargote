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

    <?php if (empty($commandes)): ?>

        <div class="alert alert-info">
            Aucune commande enregistrée pour le moment.
        </div>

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

    <a href="<?= htmlspecialchars(AuthMiddleware::homeUrl(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Retour</a>

</div>
    <script src="/js/bootstrap.bundle.min.js"></script>

</body>
</html>