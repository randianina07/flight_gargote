<?php
$role = $_SESSION['user']['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des clients</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <link rel="stylesheet" href="/css/clients.css">
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">
        <?php if (!empty($_SESSION['message'])): ?>

            <div class="alert alert-success alert-dismissible fade show">
                <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <?php unset($_SESSION['message']); ?>

        <?php endif; ?>

        <?php if (!empty($_SESSION['erreur'])): ?>

            <div class="alert alert-danger alert-dismissible fade show">
                <?= htmlspecialchars($_SESSION['erreur'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>

            <?php unset($_SESSION['erreur']); ?>

        <?php endif; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Liste des clients</h1>

            <?php if (AuthMiddleware::hasPermission('dashboard.consulter')): ?>
                <a href="/dashboard" class="btn btn-secondary">
                    Tableau de bord
                </a>
            <?php endif; ?>
            <?php include __DIR__ . '/../partials/logout.php'; ?>
        </div>

        <form method="GET" action="/clients" class="mb-4">
            <div class="input-group">
                <input type="text" name="recherche" class="form-control" placeholder="Rechercher un client..."
                    value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>">

                <button type="submit" class="btn btn-primary">
                    Rechercher
                </button>

                <a href="/clients" class="btn btn-outline-secondary">
                    Réinitialiser
                </a>
            </div>
        </form>

        <?php if (in_array($role, ['UTILISATEUR', 'GESTIONNAIRE'], true)): ?>
            <div class="mb-3">
                <a href="/clients/nouveau" class="btn btn-success">
                    Ajouter un client
                </a>
            </div>
        <?php endif; ?>

        <?php if (empty($clients)): ?>

            <div class="alert alert-info">
                Aucun client trouvé.
            </div>

        <?php else: ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Prénom</th>
                            <th>Téléphone</th>
                            <th>Email</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($clients as $client): ?>
                            <tr>
                                <td><?= (int) $client['id'] ?></td>

                                <td>
                                    <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['prenom'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['telephone'], ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($client['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                                </td>

                                <td>
                                    <a href="/clients/<?= (int) $client['id'] ?>" class="btn btn-sm btn-info">
                                        Détails
                                    </a>

                                    <?php if ($role === 'GESTIONNAIRE'): ?>

                                        <a href="/clients/<?= (int) $client['id'] ?>/modifier" class="btn btn-sm btn-warning">
                                            Modifier
                                        </a>

                                        <form method="POST" action="/clients/<?= (int) $client['id'] ?>/supprimer"
                                            style="display: inline;"
                                            onsubmit="return confirm('Voulez-vous vraiment supprimer ce client ? Cette action est irréversible.');">
                                            <input type="hidden" name="csrf_token"
                                                value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>">

                                            <button type="submit" class="btn btn-sm btn-danger">
                                                Supprimer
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
            <?php $paramsPagination = $_GET; ?>
            <nav aria-label="Pagination des clients" class="mt-4">
                <ul class="pagination justify-content-center flex-wrap">
                    <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?<?= htmlspecialchars(http_build_query(array_merge($paramsPagination, ['page' => max(1, $page - 1)])), ENT_QUOTES, 'UTF-8') ?>">Précédent</a>
                    </li>
                    <?php for ($i = 1; $i <= $nombrePages; $i++): ?>
                        <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                            <a class="page-link" href="?<?= htmlspecialchars(http_build_query(array_merge($paramsPagination, ['page' => $i])), ENT_QUOTES, 'UTF-8') ?>" <?= $page === $i ? 'aria-current="page"' : '' ?>><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= $page >= $nombrePages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?<?= htmlspecialchars(http_build_query(array_merge($paramsPagination, ['page' => min($nombrePages, $page + 1)])), ENT_QUOTES, 'UTF-8') ?>">Suivant</a>
                    </li>
                </ul>
                <p class="text-center text-muted small">Page <?= (int)$page ?> sur <?= (int)$nombrePages ?></p>
            </nav>
        <?php endif; ?>

        <p class="text-muted">
            Nombre total de clients : <?= (int) $total ?>
        </p>

    </div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
<!-- </html> test -->