<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /', function () {
    Flight::redirect('/register');
});

Flight::route('GET /register', function () {
    Flight::get('authController')->showRegister();
});

Flight::route('POST /register', function () {
    Flight::get('authController')->register();
});