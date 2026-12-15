<?php
$e = fn($value) => htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');

$users = $users ?? [];
$search = $search ?? '';
$role = $role ?? '';
$statut = $statut ?? '';
$sort = $sort ?? 'nom';
$direction = $direction ?? 'ASC';
$page = $page ?? 1;
$totalPages = $totalPages ?? 1;

$params = [
    'search' => $search,
    'role' => $role,
    'statut' => $statut,
    'sort' => $sort,
    'direction' => $direction
];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des utilisateurs</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }

        h1 {
            color: #333;
            margin-bottom: 25px;
        }

        .filters {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        input, select, button {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #2563eb;
            color: white;
            border: none;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }

        th {
            background: #f1f5f9;
        }

        tr:hover {
            background: #f8fafc;
        }

        .role {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 5px;
            background: #e0e7ff;
            color: #3730a3;
            font-size: 12px;
        }

        .pagination {
            margin-top: 20px;
            display: flex;
            gap: 8px;
        }

        .pagination a {
            padding: 8px 12px;
            text-decoration: none;
            border: 1px solid #ccc;
            border-radius: 5px;
            color: #2563eb;
        }

        .pagination a.active {
            background: #2563eb;
            color: white;
        }

        .empty {
            text-align: center;
            padding: 25px;
            color: #777;
        }

        .statut {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
        }

        .statut-actif {
            background: #dcfce7;
            color: #166534;
        }

        .statut-inactif {
            background: #fee2e2;
            color: #991b1b;
        }

        .top-actions { 
            display:flex; 
            justify-content:flex-end; 
            gap:10px; 
            margin: 0 0 18px; 
        }
        
        .top-actions a {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 16px;
            border-radius: 999px;
            background: #176b45;
            color: #fff;
            text-decoration: none;
            font-weight: 600;
        }

        .top-actions a:hover {
            background: #105638;
        }

        .filters button,
        .action-buttons button {
            border-radius: 999px;
            padding: 9px 13px;
            font-weight: 600;
            transition: .2s;
        }

        .filters button {
            background: #176b45;
        }

        .filters button:hover {
            background: #105638;
        }

        .action-buttons {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 7px;
            min-width: 260px;
        }

        .action-buttons form {
            display: inline-flex;
            margin: 0;
        }

        .action-buttons a,
        .action-buttons button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            border: 0;
            border-radius: 999px;
            padding: 8px 12px;
            text-decoration: none;
            color: #fff;
            font-size: 12px;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn-edit {
            background: #2563eb;
        }

        .btn-role {
            background: #64748b;
        }

        .btn-status {
            background: #d97706;
        }

        .btn-delete {
            background: #b45309;
        }

        .btn-danger {
            background: #dc2626;
        }

        .action-buttons a:hover,
        .action-buttons button:hover {
            filter: brightness(.9);
            transform: translateY(-1px);
        }

        .action-buttons select {
            max-width: 145px;
            padding: 8px 10px;
            border-radius: 9px;
        }

        @media (max-width: 900px) {
            .container {
                overflow-x: auto;
            }

            table {
                min-width: 1000px;
            }
        }
    </style>
</head>

<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>

<div class="container">

    <h1>Liste des utilisateurs</h1>

    <!-- Recherche et filtre -->
    <form method="GET" action="/admin/utilisateurs" class="filters">

        <input
            type="text"
            name="search"
            placeholder="Rechercher un utilisateur..."
            value="<?= $e($search) ?>"
        >

        <select name="role">
            <option value="">Tous les rôles</option>

            <option value="UTILISATEUR"
                <?= $role === 'UTILISATEUR' ? 'selected' : '' ?>>
                Utilisateur
            </option>

            <option value="GESTIONNAIRE"
                <?= $role === 'GESTIONNAIRE' ? 'selected' : '' ?>>
                Gestionnaire
            </option>

            <option value="ADMINISTRATEUR"
                <?= $role === 'ADMINISTRATEUR' ? 'selected' : '' ?>>
                Administrateur
            </option>
        </select>

        <select name="statut">
            <option value="">Tous les statuts</option>

            <option value="Actif" <?= $statut === 'Actif' ? 'selected' : '' ?>>
                Actif
            </option>

            <option value="Inactif" <?= $statut === 'Inactif' ? 'selected' : '' ?>>
                Inactif
            </option>
        </select>

        <select name="sort">
            <option value="nom" <?= $sort === 'nom' ? 'selected' : '' ?>>
                Trier par nom
            </option>
            <option value="prenom" <?= $sort === 'prenom' ? 'selected' : '' ?>>
                Trier par prénom
            </option>
            <option value="email" <?= $sort === 'email' ? 'selected' : '' ?>>
                Trier par email
            </option>
            <option value="role" <?= $sort === 'role' ? 'selected' : '' ?>>
                Trier par rôle
            </option>
        </select>

        <select name="direction">
            <option value="ASC" <?= strtoupper($direction) === 'ASC' ? 'selected' : '' ?>>
                Croissant
            </option>
            <option value="DESC" <?= strtoupper($direction) === 'DESC' ? 'selected' : '' ?>>
                Décroissant
            </option>
        </select>

        <button type="submit">Rechercher</button>

    </form>

    <div class="top-actions">
        <a href="/admin/utilisateurs/nouveau"><span aria-hidden="true">＋</span> Créer un utilisateur</a>
    </div>


    <!-- Tableau des utilisateurs -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Date de création</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>

        <?php if (empty($users)): ?>

            <tr>
                <td colspan="8" class="empty">
                    Aucun utilisateur trouvé.
                </td>
            </tr>

        <?php else: ?>

            <?php foreach ($users as $user): ?>
                <tr>
                    <td><?= $e($user['id'] ?? '') ?></td>
                    <td><?= $e($user['nom'] ?? '') ?></td>
                    <td><?= $e($user['prenom'] ?? '') ?></td>
                    <td><?= $e($user['email'] ?? '') ?></td>
                    <td>
                        <span class="role">
                            <?= $e($user['role'] ?? 'UTILISATEUR') ?>
                        </span>
                    </td>
                    <td><?= $e($user['created_at'] ?? '') ?></td>
                    <td>
                        <?php
                            $userStatut = $user['statut'] ?? '';
                            $classeStatut = strtolower($userStatut) === 'actif'
                                ? 'statut-actif'
                                : 'statut-inactif';
                        ?>

                        <span class="statut <?= $classeStatut ?>">
                            <?= $e($userStatut) ?>
                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                        <a class="btn-edit" title="Modifier cet utilisateur" href="/admin/utilisateurs/<?= (int)$user['id'] ?>/modifier">✎ Modifier</a>

                        <form method="POST"
                            action="/admin/utilisateurs/<?= (int)$user['id'] ?>/role"
                            style="display:inline">

                            <input type="hidden" name="csrf_token"
                                value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

                            <select name="role">
                                <option value="UTILISATEUR"
                                    <?= $user['role'] === 'UTILISATEUR' ? 'selected' : '' ?>>
                                    Utilisateur
                                </option>

                                <option value="GESTIONNAIRE"
                                    <?= $user['role'] === 'GESTIONNAIRE' ? 'selected' : '' ?>>
                                    Gestionnaire
                                </option>

                                <option value="ADMINISTRATEUR"
                                    <?= $user['role'] === 'ADMINISTRATEUR' ? 'selected' : '' ?>>
                                    Administrateur
                                </option>
                            </select>

                            <button class="btn-role" type="submit" title="Enregistrer le nouveau rôle">♙ Rôle</button>
                        </form>

                        <form method="POST"
                            action="/admin/utilisateurs/<?= (int)$user['id'] ?>/statut"
                            style="display:inline">

                            <input type="hidden" name="csrf_token"
                                value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

                            <input type="hidden" name="statut"
                                value="<?= $user['statut'] === 'Actif' ? 'Inactif' : 'Actif' ?>">

                            <button class="btn-status" type="submit">
                                <?= $user['statut'] === 'Actif' ? '⏸ Désactiver' : '▶ Activer' ?>
                            </button>
                        </form>

                        <form method="POST"
                            action="/admin/utilisateurs/<?= (int) $user['id'] ?>/supprimer-definitivement"
                            style="display:inline"
                            onsubmit="return confirm('ATTENTION : cette suppression est définitive. Continuer ?');">

                            <input type="hidden"
                                name="csrf_token"
                                value="<?= $e($_SESSION['csrf_token'] ?? '') ?>">

                            <button class="btn-danger" type="submit" title="Suppression définitive">✕ Supprimer</button>
                        </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>

        <?php endif; ?>

        </tbody>
    </table>

    <!-- Pagination -->
    <?php if (($total ?? 0) > 0): ?>
        <div class="pagination">

            <?php for ($i = 1; $i <= $totalPages; $i++): ?>

                <?php
                $params['page'] = $i;
                $url = '/admin/utilisateurs?' . http_build_query($params);
                ?>

                <a
                    href="<?= $e($url) ?>"
                    class="<?= $page == $i ? 'active' : '' ?>"
                >
                    <?= $i ?>
                </a>

            <?php endfor; ?>

        </div>
    <?php endif; ?>

</div>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>