
<?php

require_once __DIR__ . '/v1/CommandeControllerV1.php';

$db = Flight::get('db');

if (!$db instanceof PDO) {
    throw new RuntimeException(
        'La connexion à la base de données est introuvable.'
    );
}

$commandeControllerV1 = new CommandeControllerV1($db);

// GET : Lister toutes les commandes
Flight::route(
    'GET /api/v1/commandes',
    [$commandeControllerV1, 'index']
);

// GET : Afficher une commande par son identifiant
Flight::route(
    'GET /api/v1/commandes/@id:[0-9]+',
    [$commandeControllerV1, 'show']
);

// POST : Créer une nouvelle commande
Flight::route(
    'POST /api/v1/commandes',
    [$commandeControllerV1, 'store']
);

// PUT : Modifier une commande
Flight::route(
    'PUT /api/v1/commandes/@id:[0-9]+',
    [$commandeControllerV1, 'update']
);

// DELETE : Supprimer (annuler) une commande
Flight::route(
    'DELETE /api/v1/commandes/@id:[0-9]+',
    [$commandeControllerV1, 'destroy']
);

// =====================================================
// API VERSION 2
// =====================================================

require_once __DIR__ . '/v2/CommandePresenterV2.php';
require_once __DIR__ . '/v2/CommandeControllerV2.php';

$commandeControllerV2 = new CommandeControllerV2($db);

// GET : Liste des commandes
Flight::route(
    'GET /api/v2/commandes',
    [$commandeControllerV2, 'index']
);

// GET : Une commande
Flight::route(
    'GET /api/v2/commandes/@id:[0-9]+',
    [$commandeControllerV2, 'show']
);

// POST : Créer une commande
Flight::route(
    'POST /api/v2/commandes',
    [$commandeControllerV2, 'store']
);

// PUT : Modifier une commande
Flight::route(
    'PUT /api/v2/commandes/@id:[0-9]+',
    [$commandeControllerV2, 'update']
);

// DELETE : Supprimer une commande
Flight::route(
    'DELETE /api/v2/commandes/@id:[0-9]+',
    [$commandeControllerV2, 'destroy']
);