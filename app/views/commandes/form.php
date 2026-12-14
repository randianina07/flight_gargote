<?php

$commande = $commande ?? [];
$lignes = $lignes ?? [];
$produits = $produits ?? [];
$clients = $clients ?? [];
$erreur = $erreur ?? null;
$modification = $modification ?? false;

function e($valeur): string
{
    return htmlspecialchars(
        (string) ($valeur ?? ''),
        ENT_QUOTES,
        'UTF-8'
    );
}

if (empty($lignes)) {
    $lignes = [
        ['produit_id' => '', 'quantite' => 1]
    ];
}


$prochainIndex = empty($lignes)
    ? 0
    : max(array_keys($lignes)) + 1;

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

    <div class="mb-4">
        <h2>
            <?= $modification ? 'Modifier la commande' : 'Nouvelle commande' ?>
        </h2>

        <a href="/commandes" class="btn btn-outline-secondary btn-sm">
            Retour aux commandes
        </a>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger">
            <?= e($erreur) ?>
        </div>
    <?php endif; ?>

    <form
        method="POST"
        action="<?= $modification
            ? '/commandes/' . (int) $commande['id'] . '/modifier'
            : '/commandes' ?>"
    >

        <input
            type="hidden"
            name="csrf_token"
            value="<?= e($_SESSION['csrf_token'] ?? '') ?>"
        >

        

        <div class="card shadow-sm mb-4">

            <div class="card-header">
                <h5 class="mb-0">Informations générales</h5>
            </div>

            <div class="card-body">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="client_id" class="form-label">
                            Client
                        </label>

                        <select
                            name="client_id"
                            id="client_id"
                            class="form-select"
                        >
                            <option value="">
                                Client non renseigné
                            </option>

                            <?php foreach ($clients as $client): ?>
                                <option
                                    value="<?= (int) $client['id'] ?>"
                                    <?= (string) ($commande['client_id'] ?? '') === (string) $client['id']
                                        ? 'selected'
                                        : '' ?>
                                >
                                    <?= e($client['prenom']) ?>
                                    <?= e($client['nom']) ?>
                                    - <?= e($client['telephone']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="date_commande" class="form-label">
                            Date de commande
                        </label>

                        <input
                            type="date"
                            name="date_commande"
                            id="date_commande"
                            class="form-control"
                            value="<?= e($commande['date_commande'] ?? date('Y-m-d')) ?>"
                            required
                        >
                    </div>

                </div>

                <div class="mb-3">
                    <label for="commentaire" class="form-label">
                        Commentaire
                    </label>

                    <textarea
                        name="commentaire"
                        id="commentaire"
                        class="form-control"
                        rows="3"
                        placeholder="Informations complémentaires..."
                    ><?= e($commande['commentaire'] ?? '') ?></textarea>
                </div>

            </div>
        </div>

     

        <div class="card shadow-sm mb-4">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Produits commandés</h5>

                <button
                    type="button"
                    class="btn btn-sm btn-success"
                    id="ajouter-ligne"
                >
                    + Ajouter un produit
                </button>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered align-middle">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 35%">Produit</th>
                                <th>Prix unitaire</th>
                                <th>Stock disponible</th>
                                <th style="width: 15%">Quantité</th>
                                <th>Sous-total</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody id="lignes-commandes">

                            <?php foreach ($lignes as $index => $ligne): ?>

                                <tr class="ligne-commande">

                                    <td>
                                        <select
                                            name="lignes[<?= (int) $index ?>][produit_id]"
                                            class="form-select produit-select"
                                            required
                                        >
                                            <option value="">
                                                Choisir un produit
                                            </option>

                                            <?php foreach ($produits as $produit): ?>
                                                <option
                                                    value="<?= (int) $produit['id'] ?>"
                                                    data-prix="<?= e($produit['prix']) ?>"
                                                    data-stock="<?= (int) $produit['stock'] ?>"
                                                    <?= (string) ($ligne['produit_id'] ?? '') === (string) $produit['id']
                                                        ? 'selected'
                                                        : '' ?>
                                                >
                                                    <?= e($produit['nom']) ?>
                                                </option>
                                            <?php endforeach; ?>

                                        </select>
                                    </td>

                                    <td class="prix-unitaire">
                                        0,00 Ar
                                    </td>

                                    <td class="stock-disponible">
                                        -
                                    </td>

                                    <td>
                                        <input
                                            type="number"
                                            name="lignes[<?= (int) $index ?>][quantite]"
                                            class="form-control quantite"
                                            min="1"
                                            value="<?= max(1, (int) ($ligne['quantite'] ?? 1)) ?>"
                                            required
                                        >
                                    </td>

                                    <td class="sous-total">
                                        0,00 Ar
                                    </td>

                                    <td>
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger supprimer-ligne"
                                        >
                                            Supprimer
                                        </button>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        </tbody>

                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">
                                    Total de la commande :
                                </th>

                                <th colspan="2" id="total-commande">
                                    0,00 Ar
                                </th>
                            </tr>
                        </tfoot>

                    </table>

                </div>

                <div class="alert alert-info mb-0">
                    Le stock sera vérifié à l'enregistrement de la commande.
                </div>

            </div>
        </div>

        <!-- Boutons -->

        <div class="d-flex justify-content-end gap-2 mb-5">

            <a href="/commandes" class="btn btn-secondary">
                Annuler
            </a>

            <button type="submit" class="btn btn-primary">
                <?= $modification
                    ? 'Enregistrer les modifications'
                    : 'Créer la commande' ?>
            </button>

        </div>

    </form>

</div>

<!-- Modèle d'une nouvelle ligne -->

<template id="modele-ligne">

    <tr class="ligne-commande">

        <td>
            <select class="form-select produit-select" required>
                <option value="">Choisir un produit</option>

                <?php foreach ($produits as $produit): ?>
                    <option
                        value="<?= (int) $produit['id'] ?>"
                        data-prix="<?= e($produit['prix']) ?>"
                        data-stock="<?= (int) $produit['stock'] ?>"
                    >
                        <?= e($produit['nom']) ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </td>

        <td class="prix-unitaire">
            0,00 Ar
        </td>

        <td class="stock-disponible">
            -
        </td>

        <td>
            <input
                type="number"
                class="form-control quantite"
                min="1"
                value="1"
                required
            >
        </td>

        <td class="sous-total">
            0,00 Ar
        </td>

        <td>
            <button
                type="button"
                class="btn btn-sm btn-danger supprimer-ligne"
            >
                Supprimer
            </button>
        </td>

    </tr>

</template>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('lignes-commandes');
    const boutonAjouter = document.getElementById('ajouter-ligne');
    const modeleLigne = document.getElementById('modele-ligne');
    const affichageTotal = document.getElementById('total-commande');

    let prochainIndex = <?= (int) $prochainIndex ?>;

    // Formater un montant en Ariary.
    function formaterPrix(montant) {
        return Number(montant).toLocaleString('fr-FR', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }) + ' Ar';
    }

    // Calculer le prix d'une ligne.
    function calculerLigne(ligne) {

        const selectProduit = ligne.querySelector('.produit-select');
        const inputQuantite = ligne.querySelector('.quantite');

        const option = selectProduit.options[selectProduit.selectedIndex];

        const prix = option && option.dataset.prix
            ? Number(option.dataset.prix)
            : 0;

        const stock = option && option.dataset.stock
            ? Number(option.dataset.stock)
            : 0;

        const quantite = Math.max(0, Number(inputQuantite.value));

        const sousTotal = prix * quantite;

        ligne.querySelector('.prix-unitaire').textContent =
            formaterPrix(prix);

        ligne.querySelector('.stock-disponible').textContent =
            selectProduit.value ? stock : '-';

        ligne.querySelector('.sous-total').textContent =
            formaterPrix(sousTotal);

        return sousTotal;
    }

    // Calculer le total de la commande.
    function calculerTotal() {

        let total = 0;

        const lignes = tbody.querySelectorAll('.ligne-commande');

        lignes.forEach(function (ligne) {
            total += calculerLigne(ligne);
        });

        affichageTotal.textContent = formaterPrix(total);
    }

    // Ajouter une nouvelle ligne de produit.
    function ajouterLigne() {

        const nouvelleLigne = modeleLigne.content.cloneNode(true);

        const ligne = nouvelleLigne.querySelector('.ligne-commande');

        const selectProduit = ligne.querySelector('.produit-select');
        const inputQuantite = ligne.querySelector('.quantite');

        selectProduit.name =
            `lignes[${prochainIndex}][produit_id]`;

        inputQuantite.name =
            `lignes[${prochainIndex}][quantite]`;

        prochainIndex++;

        tbody.appendChild(nouvelleLigne);

        calculerTotal();
    }

    // Ajouter un produit.
    boutonAjouter.addEventListener('click', function () {
        ajouterLigne();
    });

    // Réagir au changement de produit.
    tbody.addEventListener('change', function (event) {

        if (event.target.classList.contains('produit-select')) {
            calculerTotal();
        }

    });

    // Réagir au changement de quantité.
    tbody.addEventListener('input', function (event) {

        if (event.target.classList.contains('quantite')) {
            calculerTotal();
        }

    });

    // Supprimer une ligne.
    tbody.addEventListener('click', function (event) {

        if (!event.target.classList.contains('supprimer-ligne')) {
            return;
        }

        const lignes = tbody.querySelectorAll('.ligne-commande');

        if (lignes.length <= 1) {
            alert('Une commande doit contenir au moins un produit.');
            return;
        }

        const ligne = event.target.closest('.ligne-commande');

        ligne.remove();

        calculerTotal();
    });

    // Calcul initial au chargement de la page.
    calculerTotal();

});
</script>
    <script src="/js/bootstrap.bundle.min.js"></script>
<script src="/js/gargote-ui.js"></script>
<?php require dirname(__DIR__) . '/layouts/app-end.php'; ?>
</body>
</html>