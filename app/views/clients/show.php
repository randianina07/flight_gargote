<?php
$role = $_SESSION['user']['role'] ?? '';
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails du client</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
</head>
<body>
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-5">

    <h1 class="mb-4">Détails du client</h1>

    <div class="card">
        <div class="card-body">

            <p>
                <strong>Identifiant :</strong>
                <?= (int) $client['id'] ?>
            </p>

            <p>
                <strong>Nom :</strong>
                <?= htmlspecialchars($client['nom'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Prénom :</strong>
                <?= htmlspecialchars($client['prenom'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Téléphone :</strong>
                <?= htmlspecialchars($client['telephone'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Email :</strong>
                <?= htmlspecialchars($client['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Adresse :</strong>
                <?= nl2br(htmlspecialchars($client['adresse'], ENT_QUOTES, 'UTF-8')) ?>
            </p>

            <p>
                <strong>Créé le :</strong>
                <?= htmlspecialchars($client['created_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <p>
                <strong>Modifié le :</strong>
                <?= htmlspecialchars($client['updated_at'], ENT_QUOTES, 'UTF-8') ?>
            </p>

            <a href="/clients" class="btn btn-secondary">
                Retour à la liste
            </a>

            <?php if ($role === 'GESTIONNAIRE'): ?>
                <a
                    href="/clients/<?= (int) $client['id'] ?>/modifier"
                    class="btn btn-warning"
                >
                    Modifier
                </a>
            <?php endif; ?>

        </div>
    </div>

</div>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>
<!-- test -->