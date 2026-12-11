<?php

require_once __DIR__ . '/config.php';

require_once __DIR__ . '/helpers/security.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProfileController.php';

require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/services/ClientService.php';
require_once __DIR__ . '/controllers/ClientController.php';

$db = getDatabaseConnection();

$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
$db->exec($schema);

$userRepository = new UserRepository($db);
$authService = new AuthService($userRepository); //test
$authController = new AuthController($authService);
$userService = new UserService($userRepository);
$userController = new UserController($userService);
$profileController = new ProfileController($db);

$clientRepository = new ClientRepository($db);
$clientService = new ClientService($clientRepository);
$clientController = new ClientController($clientService);

Flight::set('clientController', $clientController);
Flight::set('authController', $authController);
Flight::set('userController', $userController);
Flight::set('profileController', $profileController);

Flight::set('flight.views.path', __DIR__ . '/views');