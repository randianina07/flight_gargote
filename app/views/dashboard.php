<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Gargote</title>
</head>

<body>
<?php require __DIR__ . '/layouts/app-start.php'; ?>

    <section class="dashboard-welcome card mb-4">
    <div class="card-body p-4 p-md-5">
        <span class="badge text-bg-warning mb-3">ESPACE DE GESTION</span>
        <h1 class="mb-2">Bienvenue dans Gargote !</h1>
        <p class="text-muted mb-0">Bonjour <?= htmlspecialchars(trim(($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')), ENT_QUOTES, 'UTF-8') ?>. Retrouvez rapidement les principaux espaces de votre application.</p>
    </div>
</section>

<section class="row g-3 dashboard-shortcuts">
    <?php
    $raccourcis = [];
    if (in_array($user['role'] ?? '', ['UTILISATEUR', 'GESTIONNAIRE'], true)) $raccourcis[] = ['Clients', 'Consulter et gérer les fiches clients.', '/clients', '♙'];
    $raccourcis[] = ['Produits', 'Consulter le catalogue des produits.', '/produits', '▣'];
    $raccourcis[] = ['Catégories', 'Organiser les produits par catégorie.', '/categories', '▤'];
    if (in_array($user['role'] ?? '', ['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'], true)) $raccourcis[] = ['Commandes', 'Accéder aux commandes du restaurant.', '/commandes', '🛒'];
    if (in_array($user['role'] ?? '', ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) $raccourcis[] = ['Stocks', 'Suivre les quantités et les mouvements.', '/stocks', '▥'];
    if (($user['role'] ?? '') === 'ADMINISTRATEUR') $raccourcis[] = ['Utilisateurs', 'Gérer les comptes et les accès.', '/admin/utilisateurs', '♧'];
    ?>
    <?php foreach ($raccourcis as $raccourci): ?>
        <div class="col-12 col-md-6 col-xl-4">
            <a href="<?= htmlspecialchars($raccourci[2], ENT_QUOTES, 'UTF-8') ?>" class="dashboard-shortcut card h-100 text-decoration-none">
                <div class="card-body d-flex align-items-center gap-3">
                    <span class="shortcut-icon"><?= $raccourci[3] ?></span>
                    <span><strong><?= htmlspecialchars($raccourci[0], ENT_QUOTES, 'UTF-8') ?></strong><small><?= htmlspecialchars($raccourci[1], ENT_QUOTES, 'UTF-8') ?></small></span>
                    <span class="shortcut-arrow ms-auto">→</span>
                </div>
            </a>
        </div>
    <?php endforeach; ?>
</section>
<?php require __DIR__ . '/layouts/app-end.php'; ?>
</body>
</html>