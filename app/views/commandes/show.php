<?php
$commande = $commande ?? [];
$lignes = $lignes ?? [];
$historique = $historique ?? [];
$statuts = $statuts ?? [];
$gestionnaire = $gestionnaire ?? false;

function e($valeur): string
{
    return htmlspecialchars((string) ($valeur ?? ''), ENT_QUOTES, 'UTF-8');
}

$message = $_SESSION['success'] ?? $_SESSION['message'] ?? null;
$erreur = $_SESSION['error'] ?? null;
unset($_SESSION['success'], $_SESSION['message'], $_SESSION['error']);

$statut = $commande['statut_code'] ?? '';

$couleurs = [
    'EN_ATTENTE' => 'warning',
    'EN_PREPARATION' => 'primary',
    'TERMINEE' => 'success',
    'ANNULEE' => 'danger'
];

$couleur = $couleurs[$statut] ?? 'secondary';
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
<?php require dirname(__DIR__) . '/layouts/app-start.php'; ?>
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>
                Commande <?= e($commande['numero']) ?>
            </h2>

            <span class="badge bg-<?= e($couleur) ?>">
                <?= e($commande['statut_libelle']) ?>
            </span>
        </div>

        <div class="d-flex gap-2">

            <a href="/commandes" class="btn btn-outline-secondary">
                Retour
            </a>

            <?php if ($statut === 'EN_ATTENTE'): ?>

                <a
                    href="/commandes/<?= (int) $commande['id'] ?>/modifier"
                    class="btn btn-warning"
                >
                    Modifier
                </a>

            <?php endif; ?>

        </div>

    </div>

    <?php if ($message): ?>
        <div class="alert alert-success">
            <?= e($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($erreur): ?>
        <div class="alert alert-danger">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <!-- Informations générales -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">Informations générales</h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <strong>Numéro :</strong>
                    <br>
                    <?= e($commande['numero']) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Date :</strong>
                    <br>
                    <?= e($commande['date_commande']) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Client :</strong>
                    <br>

                    <?php if (!empty($commande['client_id'])): ?>

                        <?= e($commande['client_prenom']) ?>
                        <?= e($commande['client_nom']) ?>

                    <?php else: ?>

                        Client non renseigné

                    <?php endif; ?>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Téléphone :</strong>
                    <br>
                    <?= e($commande['client_telephone'] ?? 'Non renseigné') ?>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Créée par :</strong>
                    <br>
                    <?= e($commande['utilisateur_prenom']) ?>
                    <?= e($commande['utilisateur_nom']) ?>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Statut :</strong>
                    <br>
                    <?= e($commande['statut_libelle']) ?>
                </div>

                <div class="col-12">
                    <strong>Commentaire :</strong>
                    <br>
                    <?= nl2br(e($commande['commentaire'] ?? 'Aucun commentaire')) ?>
                </div>

            </div>

        </div>
    </div>

    <!-- Détail des produits -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">
            <h5 class="mb-0">Produits commandés</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered">

                    <thead class="table-light">
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantité</th>
                            <th>Sous-total</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach ($lignes as $ligne): ?>

                            <tr>

                                <td>
                                    <?= e($ligne['nom_produit']) ?>
                                </td>

                                <td>
                                    <?= number_format((float) $ligne['prix_unitaire'], 2, ',', ' ') ?>
                                    Ar
                                </td>

                                <td>
                                    <?= (int) $ligne['quantite'] ?>
                                </td>

                                <td>
                                    <?= number_format((float) $ligne['sous_total'], 2, ',', ' ') ?>
                                    Ar
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                    <tfoot>

                        <tr>
                            <th colspan="3" class="text-end">
                                Total
                            </th>

                            <th>
                                <?= number_format((float) $commande['total'], 2, ',', ' ') ?>
                                Ar
                            </th>
                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>
    </div>

    <!-- Changement de statut -->

    <?php if (
        $gestionnaire
        && in_array($statut, ['EN_ATTENTE', 'EN_PREPARATION'], true)
    ): ?>

        <div class="card shadow-sm mb-4">
            <div class="card-header">
                <h5 class="mb-0">Changer le statut</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="/commandes/<?= (int) $commande['id'] ?>/statut">
                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">

                    <div class="mb-3">
                        <label for="commentaire_statut" class="form-label">Commentaire (facultatif)</label>
                        <textarea name="commentaire" id="commentaire_statut"
                            class="form-control" rows="2" maxlength="500"
                            placeholder="Motif du changement de statut..."></textarea>
                    </div>

                    <p class="mb-2">Choisissez directement le nouveau statut :</p>
                    <div class="d-flex flex-wrap gap-2">
                        <?php if ($statut === 'EN_ATTENTE'): ?>
                            <?php foreach ($statuts as $s): ?>
                                <?php if ($s['code'] === 'EN_PREPARATION'): ?>
                                    <button type="submit" name="statut_id" value="<?= (int) $s['id'] ?>"
                                        class="btn btn-primary">
                                        Démarrer la préparation
                                    </button>
                                <?php elseif ($s['code'] === 'ANNULEE'): ?>
                                    <button type="submit" name="statut_id" value="<?= (int) $s['id'] ?>"
                                        class="btn btn-outline-danger">
                                        Annuler la commande
                                    </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php elseif ($statut === 'EN_PREPARATION'): ?>
                            <?php foreach ($statuts as $s): ?>
                                <?php if ($s['code'] === 'TERMINEE'): ?>
                                    <button type="submit" name="statut_id" value="<?= (int) $s['id'] ?>"
                                        class="btn btn-success">
                                        Marquer comme terminée
                                    </button>
                                <?php elseif ($s['code'] === 'ANNULEE'): ?>
                                    <button type="submit" name="statut_id" value="<?= (int) $s['id'] ?>"
                                        class="btn btn-outline-danger">
                                        Annuler la commande
                                    </button>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
        </div>

    <?php endif; ?>

    <!-- Historique -->

    <div class="card shadow-sm mb-5">

        <div class="card-header">
            <h5 class="mb-0">Historique des statuts</h5>
        </div>

        <div class="card-body">

            <?php if (empty($historique)): ?>

                <p class="text-muted mb-0">
                    Aucun historique disponible.
                </p>

            <?php else: ?>

                <div class="table-responsive">

                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Ancien statut</th>
                                <th>Nouveau statut</th>
                                <th>Utilisateur</th>
                                <th>Commentaire</th>
                            </tr>
                        </thead>

                        <tbody>

                            <?php foreach ($historique as $h): ?>

                                <tr>

                                    <td>
                                        <?= e($h['date_changement']) ?>
                                    </td>

                                    <td>
                                        <?= e($h['ancien_statut'] ?? 'Création') ?>
                                    </td>

                                    <td>
                                        <?= e($h['nouveau_statut']) ?>
                                    </td>

                                    <td>
                                        <?= e($h['utilisateur_prenom']) ?>
                                        <?= e($h['utilisateur_nom']) ?>
                                    </td>

                                    <td>
                                        <?= e($h['commentaire'] ?? '-') ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                    </table>

                </div>

            <?php endif; ?>

        </div>
    </div>

</div>
    <script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>