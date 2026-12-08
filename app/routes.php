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

// Tableau de bord privé
Flight::route('GET /dashboard', function () {
    AuthMiddleware::requireLogin();

    Flight::render('dashboard.php', [
        'user' => $_SESSION['user'],
        'csrfToken' => csrfToken()
    ]);
});

// Exemple de route réservée à l'administrateur
Flight::route('GET /admin', function () {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);

    Flight::render('admin/dashboard.php');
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

// Consultation de la liste des clients
Flight::route('GET /clients', function () {
    AuthMiddleware::requireRole([
        'UTILISATEUR',
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->index();
});

// Formulaire de création
Flight::route('GET /clients/nouveau', function () {
    AuthMiddleware::requireRole([
        'UTILISATEUR',
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->createForm();
});

// Enregistrement d'un nouveau client
Flight::route('POST /clients', function () {
    AuthMiddleware::requireRole([
        'UTILISATEUR',
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->store();
});

// Consultation des détails
Flight::route('GET /clients/@id:[0-9]+', function ($id) {
    AuthMiddleware::requireRole([
        'UTILISATEUR',
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->show((int) $id);
});

// Formulaire de modification : gestionnaire uniquement
Flight::route('GET /clients/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->editForm((int) $id);
});

// Enregistrement des modifications
Flight::route('POST /clients/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE'
    ]);

    Flight::get('clientController')->update((int) $id);
});