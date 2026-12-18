<?php
require_once __DIR__ . '/DeprecationMiddleware.php';

require_once __DIR__ . '/v1/CommandeControllerV1.php';
require_once __DIR__ . '/v1/CommandePresenterV1.php';

require_once __DIR__ . '/v2/CommandePresenterV2.php';
require_once __DIR__ . '/v2/CommandeControllerV2.php';

$db = Flight::get('db');

if (!$db instanceof PDO) {
    throw new RuntimeException(
        'La connexion à la base de données est introuvable.'
    );
}

$commandeControllerV1 = new CommandeControllerV1($db);
$commandeControllerV2 = new CommandeControllerV2($db);

Flight::group('/api/v1', function () use ($commandeControllerV1) {

    // Lister les commandes
    Flight::route(
        'GET /commandes',
        [$commandeControllerV1, 'index']
    );

    // Consulter une commande
    Flight::route(
        'GET /commandes/@id:[0-9]+',
        [$commandeControllerV1, 'show']
    );

    // Créer une commande
    Flight::route(
        'POST /commandes',
        [$commandeControllerV1, 'store']
    );

    // Modifier une commande
    Flight::route(
        'PUT /commandes/@id:[0-9]+',
        [$commandeControllerV1, 'update']
    );

    // Supprimer une commande
    Flight::route(
        'DELETE /commandes/@id:[0-9]+',
        [$commandeControllerV1, 'destroy']
    );

}, [new DeprecationMiddleware()]);


Flight::group('/api/v2', function () use ($commandeControllerV2) {

    // Lister les commandes avec pagination et filtre
    Flight::route(
        'GET /commandes',
        [$commandeControllerV2, 'index']
    );

    // Consulter une commande
    Flight::route(
        'GET /commandes/@id:[0-9]+',
        [$commandeControllerV2, 'show']
    );

    // Créer une commande
    Flight::route(
        'POST /commandes',
        [$commandeControllerV2, 'store']
    );

    // Modifier une commande
    Flight::route(
        'PUT /commandes/@id:[0-9]+',
        [$commandeControllerV2, 'update']
    );

    // Supprimer une commande
    Flight::route(
        'DELETE /commandes/@id:[0-9]+',
        [$commandeControllerV2, 'destroy']
    );

});