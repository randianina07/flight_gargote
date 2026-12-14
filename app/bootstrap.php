
<?php


require_once __DIR__ . '/config.php';



require_once __DIR__ . '/helpers/security.php';
require_once __DIR__ . '/middleware/AuthMiddleware.php';


require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/ClientRepository.php';
require_once __DIR__ . '/repositories/CategorieRepository.php';
require_once __DIR__ . '/repositories/ProduitRepository.php';



require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/services/ClientService.php';
require_once __DIR__ . '/services/CategorieService.php';
require_once __DIR__ . '/services/ProduitService.php';



require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/UserController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/ClientController.php';
require_once __DIR__ . '/controllers/CategorieController.php';
require_once __DIR__ . '/controllers/ProduitController.php';

require_once __DIR__ . '/repositories/CommandeRepository.php';
require_once __DIR__ . '/services/CommandeService.php';
require_once __DIR__ . '/controllers/CommandeController.php';

require_once __DIR__ . '/repositories/StockRepository.php';
require_once __DIR__ . '/services/StockService.php';
require_once __DIR__ . '/controllers/StockController.php';

$db = getDatabaseConnection();

$schemaPath = __DIR__ . '/../database/schema.sql';

if (file_exists($schemaPath)) {
    $schema = file_get_contents($schemaPath);

    if ($schema !== false && trim($schema) !== '') {
        $db->exec($schema);
    }
}

$userRepository = new UserRepository($db);

$authService = new AuthService($userRepository);
$authController = new AuthController($authService);

$userService = new UserService($userRepository);
$userController = new UserController($userService);



$profileController = new ProfileController($db);



$clientRepository = new ClientRepository($db);

$clientService = new ClientService($clientRepository);

$clientController = new ClientController($clientService);



$categorieRepository = new CategorieRepository($db);

$categorieService = new CategorieService($categorieRepository);

$categorieController = new CategorieController($categorieService);



$produitRepository = new ProduitRepository($db);

$produitService = new ProduitService($produitRepository);

$produitController = new ProduitController($produitService);

$commandeRepository = new CommandeRepository($db);
$commandeService = new CommandeService($commandeRepository);
$commandeController = new CommandeController($commandeService);

// Module Stock
$stockRepository = new StockRepository($db);

$stockService = new StockService($stockRepository);

$stockController = new StockController($stockService);




Flight::set('db', $db);

Flight::set('authController', $authController);
Flight::set('userController', $userController);
Flight::set('profileController', $profileController);

Flight::set('clientController', $clientController);
Flight::set('categorieController', $categorieController);
Flight::set('produitController', $produitController);
Flight::set('commandeController', $commandeController);
Flight::set('stockController', $stockController);

Flight::set('flight.views.path', __DIR__ . '/views');
