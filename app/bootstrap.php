<?php

require_once __DIR__ . '/config.php';

require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/controllers/AuthController.php';

// Connexion à SQLite
$db = getDatabaseConnection();

// Création de la table à partir du fichier SQL
$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
$db->exec($schema);

// Initialisation des dépendances
$userRepository = new UserRepository($db);
$authService = new AuthService($userRepository);
$authController = new AuthController($authService);

// Enregistrement du contrôleur
Flight::set('authController', $authController);

// Dossier des vues
Flight::set('flight.views.path', __DIR__ . '/views');