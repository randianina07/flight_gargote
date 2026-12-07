<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/repositories/UserRepository.php';


// Inscription
Flight::route('GET /', function () {
    Flight::redirect('/register');
});

Flight::route('GET /register', function () {
    Flight::get('authController')->showRegister();
});

Flight::route('POST /register', function () {
    Flight::get('authController')->register();
});

// Connexion
Flight::route('GET /login', function () {
    if (isset($_SESSION['user'])) {
        Flight::redirect('/dashboard');
        return;
    }

    Flight::get('authController')->showLogin();
});

Flight::route('POST /login', function () {
    Flight::get('authController')->login();
});

// Tableau de bord protégé
Flight::route('GET /dashboard', function () {
    if (!isset($_SESSION['user'])) {
        Flight::redirect('/login');
        return;
    }

    Flight::render('dashboard.php');
});

// Déconnexion
Flight::route('POST /logout', function () {
    Flight::get('authController')->logout();
});