<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

// Accueil
Flight::route('GET /', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect('/dashboard');
    } else {
        Flight::redirect('/login');
    }
});

// Inscription
Flight::route('GET /register', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect('/dashboard');
        return;
    }

    Flight::get('authController')->showRegister();
});

Flight::route('POST /register', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect('/dashboard');
        return;
    }

    Flight::get('authController')->register();
});

// Connexion
Flight::route('GET /login', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect('/dashboard');
        return;
    }

    Flight::get('authController')->showLogin();
});

Flight::route('POST /login', function () {
    Flight::get('authController')->login();
});

// Test 
// Flight::route('GET /dashboard', function () {
//     AuthMiddleware::requireLogin();

//     Flight::render('dashboard.php', [
//         'user' => $_SESSION['user'],
//         'csrfToken' => csrfToken()
//     ]);
// });

//Liste des utilisateurs 
Flight::route('GET /admin/utilisateurs', function () {
    AuthMiddleware::requirePermission('comptes.gerer');

    $userController = Flight::get('userController');
    $userController->index();
});

// Déconnexion
Flight::route('POST /logout', function () {
    Flight::get('authController')->logout();
});

// Page interdite
Flight::route('GET /403', function () {
    AuthMiddleware::requireLogin();

    http_response_code(403);
    Flight::render('errors/403.php');
});

