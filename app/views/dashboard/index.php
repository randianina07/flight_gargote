<?php
$e = fn($v) => htmlspecialchars((string) ($v ?? ''), ENT_QUOTES, 'UTF-8');
$ar = fn($montant) => number_format((float) $montant, 0, ',', ' ') . ' Ar';

$role = $_SESSION['user']['role'] ?? '';
$type = $periode['type'];

$lien = fn(string $date) => '/dashboard?' . http_build_query(['periode' => $type, 'date' => $date]);

$titresGraphique = [
    'jour' => 'Chiffre d’affaires des 7 derniers jours',
    'semaine' => 'Chiffre d’affaires par jour',
    'mois' => 'Chiffre d’affaires par jour du mois',
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tableau de bord commercial</title>
    <link rel="stylesheet" href="/css/bootstrap.min.css">
    <style>
        body { background: #f5f6fa; }
        .card { border: none; box-shadow: 0 2px 8px rgba(0, 0, 0, .08); }
        .indicateur .valeur { font-size: 1.8rem; font-weight: 700; }
        .graphique { width: 100%; height: auto; }
        .graphique .barre { fill: #0d6efd; }
        .graphique .barre:hover { fill: #0a58ca; }
        .graphique .barre.autre { fill: #adb5bd; }
        .graphique text { font-size: 11px; fill: #6c757d; }
        .graphique .grille { stroke: #e9ecef; }
        .barre-produit { height: 8px; background: #0d6efd; border-radius: 4px; }
    </style>
</head>
<body>

<div class="container my-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <h1 class="h3 mb-0">Tableau de bord commercial</h1>

        <div class="d-flex align-items-center gap-3">
            <?php if ($role === 'GESTIONNAIRE'): ?>
                <a href="/commandes">Commandes</a>
                <a href="/clients">Clients</a>
                <a href="/produits">Produits</a>
                <a href="/categories">Catégories</a>
            <?php else: ?>
                <a href="<?= $e(AuthMiddleware::homeUrl()) ?>">← Retour</a>
            <?php endif; ?>
            <a href="/profile">Mon profil</a>
            <?php include __DIR__ . '/../partials/logout.php'; ?>
        </div>
    </div>

    <!-- Filtres -->
    <form method="GET" action="/dashboard" class="card card-body mb-4">
        <div class="row g-2 align-items-end">
            <div class="col-sm-4 col-md-3">
                <label for="periode" class="form-label">Période</label>
                <select id="periode" name="periode" class="form-select">
                    <?php foreach (['jour' => 'Jour', 'semaine' => 'Semaine', 'mois' => 'Mois'] as $valeur => $texte): ?>
                        <option value="<?= $valeur ?>" <?= $type === $valeur ? 'selected' : '' ?>><?= $texte ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-sm-4 col-md-3">
                <label for="date" class="form-label">Date de référence</label>
                <input type="date" id="date" name="date" class="form-control" value="<?= $e($periode['date']) ?>">
            </div>
            <div class="col-sm-4 col-md-2">
                <button type="submit" class="btn btn-primary w-100">Afficher</button>
            </div>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <a class="btn btn-outline-secondary btn-sm" href="<?= $e($lien($periode['precedente'])) ?>">← Précédent</a>
        <h2 class="h5 mb-0 text-center"><?= $e($periode['libelle']) ?></h2>
        <a class="btn btn-outline-secondary btn-sm" href="<?= $e($lien($periode['suivante'])) ?>">Suivant →</a>
    </div>

    <?php if ($erreur): ?>
        <div class="alert alert-danger"><?= $e($erreur) ?></div>
    <?php else: ?>

        <!-- Indicateurs -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card card-body indicateur">
                    <div class="text-muted">Commandes</div>
                    <div class="valeur"><?= $stats['nombreCommandes'] ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-body indicateur">
                    <div class="text-muted">Chiffre d’affaires</div>
                    <div class="valeur"><?= $ar($stats['chiffreAffaires']) ?></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card card-body indicateur">
                    <div class="text-muted">Montant moyen d’une commande</div>
                    <div class="valeur">
                        <?= $stats['panierMoyen'] === null ? '—' : $ar($stats['panierMoyen']) ?>
                    </div>
                </div>
            </div>
        </div>

        <p class="text-muted small mb-4">
            Les commandes annulées sont exclues de ces calculs.
            <?php if ($stats['nombreAnnulees'] > 0): ?>
                Sur cette période :
                <strong><?= $stats['nombreAnnulees'] ?> commande<?= $stats['nombreAnnulees'] > 1 ? 's' : '' ?> annulée<?= $stats['nombreAnnulees'] > 1 ? 's' : '' ?></strong>
                pour <?= $ar($stats['montantAnnule']) ?>.
            <?php else: ?>
                Aucune commande annulée sur cette période.
            <?php endif; ?>
        </p>

        <div class="row g-3">

            <!-- Graphique -->
            <div class="col-lg-8">
                <div class="card card-body h-100">
                    <h3 class="h6"><?= $e($titresGraphique[$type]) ?></h3>

                    <?php if (array_sum(array_column($stats['evolution'], 'montant')) == 0): ?>
                        <p class="text-muted my-5 text-center">Aucune vente sur cette période.</p>
                    <?php else: ?>
                        <?php
                        $tranches = $stats['evolution'];
                        $n = count($tranches);
                        $largeur = 760; $hauteur = 260;
                        $gauche = 70; $bas = 30; $haut = 10;
                        $zoneL = $largeur - $gauche - 10;
                        $zoneH = $hauteur - $bas - $haut;
                        $max = max(array_column($tranches, 'montant')) ?: 1;
                        $pas = $zoneL / $n;
                        $etiquetteTous = (int) ceil($n / 12);
                        ?>
                        <svg class="graphique" viewBox="0 0 <?= $largeur ?> <?= $hauteur ?>" role="img"
                             aria-label="<?= $e($titresGraphique[$type]) ?>">
                            <?php for ($i = 0; $i <= 4; $i++):
                                $y = $haut + $zoneH - $zoneH * $i / 4; ?>
                                <line class="grille" x1="<?= $gauche ?>" x2="<?= $largeur - 10 ?>" y1="<?= $y ?>" y2="<?= $y ?>"/>
                                <text x="<?= $gauche - 6 ?>" y="<?= $y + 4 ?>" text-anchor="end">
                                    <?= number_format($max * $i / 4, 0, ',', ' ') ?>
                                </text>
                            <?php endfor; ?>

                            <?php foreach ($tranches as $i => $t):
                                $h = $zoneH * $t['montant'] / $max;
                                $x = $gauche + $i * $pas + $pas * 0.15; ?>
                                <rect class="barre<?= $type === 'jour' && !$t['selection'] ? ' autre' : '' ?>" x="<?= round($x, 1) ?>" y="<?= round($haut + $zoneH - $h, 1) ?>"
                                      width="<?= round($pas * 0.7, 1) ?>" height="<?= round($h, 1) ?>" rx="2">
                                    <title><?= $e($t['detail'] . ' : ' . $t['nombre'] . ' commande(s), ' . $ar($t['montant'])) ?></title>
                                </rect>
                                <?php if ($i % $etiquetteTous === 0): ?>
                                    <text x="<?= round($gauche + $i * $pas + $pas / 2, 1) ?>" y="<?= $hauteur - 10 ?>" text-anchor="middle">
                                        <?= $e($t['libelle']) ?>
                                    </text>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </svg>
                        <p class="text-muted small mb-0">
                            Montants en Ariary. Survolez une barre pour le détail.
                            <?php if ($type === 'jour'): ?>Le jour choisi est en bleu.<?php endif; ?>
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Produits les plus vendus -->
            <div class="col-lg-4">
                <div class="card card-body h-100">
                    <h3 class="h6">Produits les plus vendus</h3>

                    <?php if (empty($stats['produits'])): ?>
                        <p class="text-muted my-5 text-center">Aucun produit vendu sur cette période.</p>
                    <?php else: ?>
                        <?php $maxQte = $stats['produits'][0]['quantite']; ?>
                        <ol class="list-unstyled mb-0">
                            <?php foreach ($stats['produits'] as $rang => $p): ?>
                                <li class="mb-3">
                                    <div class="d-flex justify-content-between">
                                        <span><?= $rang + 1 ?>. <?= $e($p['nom']) ?></span>
                                        <strong><?= $p['quantite'] ?></strong>
                                    </div>
                                    <div class="barre-produit my-1" style="width: <?= round(100 * $p['quantite'] / $maxQte) ?>%"></div>
                                    <div class="text-muted small"><?= $ar($p['montant']) ?></div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    <?php endif; ?>

</div>

</body>
</html>