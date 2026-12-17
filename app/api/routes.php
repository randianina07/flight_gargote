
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
