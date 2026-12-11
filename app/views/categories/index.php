<?php
$role = $_SESSION['user']['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catégories</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Catégories</h1>

        <?php if ($role === 'GESTIONNAIRE'): ?>
            <a href="/categories/nouveau" class="btn btn-primary">
                Ajouter une catégorie
            </a>
        <?php endif; ?>
    </div>

    <?php if (!empty($_SESSION['message'])): ?>
        <div class="alert alert-info">
            <?= htmlspecialchars($_SESSION['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <form method="GET" action="/categories" class="mb-4">
        <div class="input-group">
            <input
                type="search"
                name="recherche"
                class="form-control"
                placeholder="Rechercher une catégorie..."
                value="<?= htmlspecialchars($recherche, ENT_QUOTES, 'UTF-8') ?>"
            >
            <button class="btn btn-outline-primary">Rechercher</button>
            <a href="/categories" class="btn btn-outline-secondary">Réinitialiser</a>
        </div>
    </form>

    <?php if (empty($categories)): ?>
        <div class="alert alert-warning">
            Aucune catégorie trouvée.
        </div>
    <?php else: ?>

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Description</th>
                        <th>Nombre de produits</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                <?php foreach ($categories as $categorie): ?>
                    <tr>
                        <td><?= (int) $categorie['id'] ?></td>

                        <td>
                            <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($categorie['description'] ?? '', ENT_QUOTES, 'UTF-8') ?>
                        </td>

                        <td><?= (int) $categorie['nombre_produits'] ?></td>

                        <td>
                            <a
                                href="/categories/<?= (int) $categorie['id'] ?>"
                                class="btn btn-sm btn-info"
                            >
                                Détails
                            </a>

                            <?php if ($role === 'GESTIONNAIRE'): ?>
                                <a
                                    href="/categories/<?= (int) $categorie['id'] ?>/modifier"
                                    class="btn btn-sm btn-warning"
                                >
                                    Modifier
                                </a>

                                <form
                                    method="POST"
                                    action="/categories/<?= (int) $categorie['id'] ?>/supprimer"
                                    class="d-inline"
                                    onsubmit="return confirm('Supprimer cette catégorie ?');"
                                >
                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars(csrfToken(), ENT_QUOTES, 'UTF-8') ?>"
                                    >

                                    <button class="btn btn-sm btn-danger">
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

    <?php if ($nombrePages > 1): ?>
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $nombrePages; $i++): ?>
                    <li class="page-item <?= $page === $i ? 'active' : '' ?>">
                        <a
                            class="page-link"
                            href="/categories?recherche=<?= urlencode($recherche) ?>&page=<?= $i ?>"
                        >
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
            </ul>
        </nav>
    <?php endif; ?>

    <p class="text-muted">
        Total : <?= (int) $total ?> catégorie(s)
    </p>

    <a href="<?= htmlspecialchars(AuthMiddleware::homeUrl(), ENT_QUOTES, 'UTF-8') ?>" class="btn btn-secondary">Retour</a>

</div>

</body>
</html>