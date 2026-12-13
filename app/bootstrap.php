<?php

require_once __DIR__ . '/config.php';

require_once __DIR__ . '/helpers/security.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';

require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/controllers/UserController.php';

$db = getDatabaseConnection();

$schema = file_get_contents(__DIR__ . '/../database/schema.sql');
$db->exec($schema);

$userRepository = new UserRepository($db);
$authService = new AuthService($userRepository);
$authController = new AuthController($authService);
$userService = new UserService($userRepository);
$userController = new UserController($userService);

Flight::set('authController', $authController);
Flight::set('userController', $userController);

Flight::set('flight.views.path', __DIR__ . '/views');