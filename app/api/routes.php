<?php

require_once __DIR__ . '/v1/CommandeControllerV1.php';

$commandeControllerV1 = new CommandeControllerV1($db);

// GET : récupérer toutes les commandes
Flight::route(
    'GET /api/v1/commandes',
    [$commandeControllerV1, 'index']
);

// GET : récupérer une commande
Flight::route(
    'GET /api/v1/commandes/@id:[0-9]+',
    [$commandeControllerV1, 'show']
);