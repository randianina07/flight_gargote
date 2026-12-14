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

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            margin: 0;
            padding: 30px;
            color: #1e293b;
        }

        .container {
            max-width: 1250px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
        }

        h1 {
            color: #1e40af;
        }

        .filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin: 25px 0;
        }

        input, select, button {
            padding: 10px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #e2e8f0;
            text-align: left;
            font-size: 14px;
        }

        th {
            background: #eff6ff;
        }

        .action {
            font-weight: bold;
            color: #1d4ed8;
        }

        .pagination {
            display: flex;
            gap: 8px;
            margin-top: 25px;
        }

        .pagination a {
            padding: 8px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            text-decoration: none;
            color: #2563eb;
        }

        .pagination a.active {
            background: #2563eb;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 30px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="top">
        <h1>Journal des actions sensibles</h1>
        <a href="/admin/utilisateurs">Retour aux utilisateurs</a>
    </div>

    <p>
        Nombre total d'actions :
        <strong><?= (int) ($total ?? 0) ?></strong>
    </p>

    <form method="GET" action="/admin/journal" class="filters">

        <select name="action">
            <option value="">Toutes les actions</option>

            <?php foreach ($actions as $action): ?>
                <option value="<?= $e($action) ?>"
                    <?= ($filters['action'] ?? '') === $action ? 'selected' : '' ?>>
                    <?= $e($action) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <select name="user">
            <option value="">Tous les utilisateurs</option>

            <?php foreach ($users as $user): ?>
                <option value="<?= (int) $user['actor_user_id'] ?>"
                    <?= (string) ($filters['user'] ?? '') ===
                        (string) $user['actor_user_id'] ? 'selected' : '' ?>>
                    <?= $e($user['actor_name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <label>Du :</label>
        <input type="date" name="date_from"
            value="<?= $e($filters['date_from'] ?? '') ?>">

        <label>Au :</label>
        <input type="date" name="date_to"
            value="<?= $e($filters['date_to'] ?? '') ?>">

        <button type="submit">Filtrer</button>

        <a href="/admin/journal">Réinitialiser</a>

    </form>

    <table>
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
    </table>

    <?php if ($totalPages > 1): ?>
        <div class="pagination">

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <?php
                $params['page'] = $i;
                $url = '/admin/journal?' . http_build_query($params);
                ?>

                <a href="<?= $e($url) ?>"
                   class="<?= $page === $i ? 'active' : '' ?>">
                    <?= $i ?>
                </a>

            <?php endfor; ?>

        </div>
    <?php endif; ?>

</div>

</body>
</html>