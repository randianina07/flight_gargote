<?php
$e = fn($value) => htmlspecialchars(
    (string) ($value ?? ''),
    ENT_QUOTES,
    'UTF-8'
);

$logs = $logs ?? [];
$actions = $actions ?? [];
$users = $users ?? [];
$filters = $filters ?? [];

$page = $page ?? 1;
$totalPages = $totalPages ?? 1;

$params = [
    'action' => $filters['action'] ?? '',
    'user' => $filters['user'] ?? '',
    'date_from' => $filters['date_from'] ?? '',
    'date_to' => $filters['date_to'] ?? ''
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Journal des actions</title>


</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>

<div class="container-fluid">

    <div class="top">
        <h1>Journal des actions sensibles</h1>
        <a href="/admin/utilisateurs">Retour aux utilisateurs</a>
    </div>

    <p>
        Nombre total d'actions :
        <strong><?= (int) ($total ?? 0) ?></strong>
    </p>

    <form method="GET" action="/admin/journal" class="card card-body mb-4"><div class="row g-2 align-items-end">

        <div class="col-md-3"><select name="action" class="form-select">
            <option value="">Toutes les actions</option>

            <?php foreach ($actions as $action): ?>
                <option value="<?= $e($action) ?>"
                    <?= ($filters['action'] ?? '') === $action ? 'selected' : '' ?>>
                    <?= $e($action) ?>
                </option>
            <?php endforeach; ?>
        </select></div>

        <div class="col-md-3"><select name="user" class="form-select">
            <option value="">Tous les utilisateurs</option>

            <?php foreach ($users as $user): ?>
                <option value="<?= (int) $user['actor_user_id'] ?>"
                    <?= (string) ($filters['user'] ?? '') ===
                        (string) $user['actor_user_id'] ? 'selected' : '' ?>>
                    <?= $e($user['actor_name']) ?>
                </option>
            <?php endforeach; ?>
        </select></div>

        <div class="col-md-2"><label class="form-label">Du :</label>
        <input class="form-control" type="date" name="date_from"
            value="<?= $e($filters['date_from'] ?? '') ?>"></div>

        <div class="col-md-2"><label class="form-label">Au :</label>
        <input class="form-control" type="date" name="date_to"
            value="<?= $e($filters['date_to'] ?? '') ?>"></div>

        <div class="col-12"><button type="submit" class="btn btn-primary">Filtrer</button>
        <a class="btn btn-outline-secondary" href="/admin/journal">Réinitialiser</a></div>

    </div></form>

    <div class="card"><div class="card-body table-responsive"><table class="table table-hover align-middle">
        <thead>
            <tr>
                <th>Date</th>
                <th>Réalisé par</th>
                <th>Action</th>
                <th>Élément concerné</th>
                <th>ID concerné</th>
                <th>Description</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($logs)): ?>

            <tr>
                <td colspan="6" class="empty">
                    Aucune action enregistrée.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?= $e($log['created_at']) ?></td>

                    <td><?= $e($log['actor_name'] ?? 'Utilisateur supprimé') ?></td>

                    <td class="action">
                        <?= $e($log['action']) ?>
                    </td>

                    <td><?= $e($log['entity_name'] ?? '-') ?></td>

                    <td><?= $e($log['entity_id'] ?? '-') ?></td>

                    <td><?= $e($log['description'] ?? '-') ?></td>
                </tr>
            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>
    </table></div></div>

    <?php if ($totalPages > 1): ?>
        <div class="d-flex flex-wrap gap-2 mt-3">

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <?php
                $params['page'] = $i;
                $url = '/admin/journal?' . http_build_query($params);
                ?>

                <a href="<?= $e($url) ?>"
                   class="btn btn-sm <?= $page === $i ? 'btn-primary' : 'btn-outline-secondary' ?>">
                    <?= $i ?>
                </a>

            <?php endfor; ?>

        </div>
    <?php endif; ?>

</div>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>