<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/api/routes.php';

// Accueil
Flight::route('GET /', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect(AuthMiddleware::homeUrl());
    } else {
        Flight::redirect('/login');
    }
});

// Inscription
Flight::route('GET /register', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect(AuthMiddleware::homeUrl());
        return;
    }

    Flight::get('authController')->showRegister();
});

Flight::route('POST /register', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect(AuthMiddleware::homeUrl());
        return;
    }

    Flight::get('authController')->register();
});

// Connexion
Flight::route('GET /login', function () {
    if (!empty($_SESSION['user'])) {
        Flight::redirect(AuthMiddleware::homeUrl());
        return;
    }

    Flight::get('authController')->showLogin();
});

Flight::route('POST /login', function () {
    Flight::get('authController')->login();
});

// Tableau de bord commercial : réservé au Gestionnaire (permission dashboard.consulter)
Flight::route('GET /dashboard', function () {
    AuthMiddleware::requirePermission('dashboard.consulter');

    Flight::get('dashboardController')->index();
});

//Liste des utilisateurs 
Flight::route('GET /admin/utilisateurs', function () {
    AuthMiddleware::requirePermission('comptes.gerer');

    $userController = Flight::get('userController');
    $userController->index();
});

Flight::route('GET /admin/utilisateurs/nouveau', function () {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    $userController = Flight::get('userController');
    $userController->createForm();
});

Flight::route('POST /admin/utilisateurs/creer', function () {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->store();
});

Flight::route('GET /admin/utilisateurs/@id/modifier', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->editForm((int) $id);
});

Flight::route('POST /admin/utilisateurs/@id/modifier', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->update((int) $id);
});

Flight::route('POST /admin/utilisateurs/@id/role', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->changeRole((int) $id);
});

Flight::route('POST /admin/utilisateurs/@id/statut', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->changeStatus((int) $id);
});

Flight::route('POST /admin/utilisateurs/@id/supprimer', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->delete((int) $id);
});

Flight::route('POST /admin/utilisateurs/@id/supprimer-definitivement', function ($id) {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('userController')->permanentlyDelete((int) $id);
});

// Profil de l'utilisateur connecté
Flight::route('GET /profile', function () {
    Flight::get('profileController')->index();
});

// Modification des informations personnelles
Flight::route('POST /profile/update', function () {
    Flight::get('profileController')->update();
});

// Changement du mot de passe
Flight::route('POST /profile/password', function () {
    Flight::get('profileController')->changePassword();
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

Flight::route('POST /clients/@id:[0-9]+/supprimer', function ($id) {

    AuthMiddleware::requireRole(['GESTIONNAIRE']);

      Flight::get('clientController')->supprimer((int) $id);

});//test


// Consultation
Flight::route('GET /categories', function () {
    AuthMiddleware::requirePermission('categories.consulter');

    Flight::get('categorieController')->index();
});

// Création : gestionnaire uniquement
Flight::route('GET /categories/nouveau', function () {
    AuthMiddleware::requirePermission('categories.gerer');

    Flight::get('categorieController')->createForm();
});

Flight::route('POST /categories', function () {
    AuthMiddleware::requirePermission('categories.gerer');

    Flight::get('categorieController')->store();
});

// Détails
Flight::route('GET /categories/@id:[0-9]+', function ($id) {
    AuthMiddleware::requirePermission('categories.consulter');

    Flight::get('categorieController')->show((int) $id);
});

// Modification
Flight::route('GET /categories/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('categories.gerer');

    Flight::get('categorieController')->editForm((int) $id);
});

Flight::route('POST /categories/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('categories.gerer');

    Flight::get('categorieController')->update((int) $id);
});

// Suppression
Flight::route('POST /categories/@id:[0-9]+/supprimer', function ($id) {
    AuthMiddleware::requirePermission('categories.gerer');

    Flight::get('categorieController')->delete((int) $id);
});



// Consultation
Flight::route('GET /produits', function () {
    AuthMiddleware::requirePermission('produits.consulter');

    Flight::get('produitController')->index();
});

// Création
Flight::route('GET /produits/nouveau', function () {
    AuthMiddleware::requirePermission('produits.gerer');

    Flight::get('produitController')->createForm();
});

Flight::route('POST /produits', function () {
    AuthMiddleware::requirePermission('produits.gerer');

    Flight::get('produitController')->store();
});

// Détails
Flight::route('GET /produits/@id:[0-9]+', function ($id) {
    AuthMiddleware::requirePermission('produits.consulter');

    Flight::get('produitController')->show((int) $id);
});

// Modification
Flight::route('GET /produits/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('produits.gerer');

    Flight::get('produitController')->editForm((int) $id);
});

Flight::route('POST /produits/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('produits.gerer');

    Flight::get('produitController')->update((int) $id);
});


Flight::route('POST /produits/@id:[0-9]+/supprimer', function ($id) {
    AuthMiddleware::requirePermission('produits.gerer');

    Flight::get('produitController')->delete((int) $id);
});

// Liste des commandes
Flight::route('GET /commandes', function () {
    Flight::get('commandeController')->index();
});

// Formulaire de création
Flight::route('GET /commandes/nouveau', function () {
    AuthMiddleware::requirePermission('commandes.creer');
    Flight::get('commandeController')->createForm();
});

// Enregistrement
Flight::route('POST /commandes', function () {
    AuthMiddleware::requirePermission('commandes.creer');
    Flight::get('commandeController')->store();
});

// Détails
Flight::route('GET /commandes/@id:[0-9]+', function ($id) {
    Flight::get('commandeController')->show((int) $id);
});

// Formulaire de modification
Flight::route('GET /commandes/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('commandes.modifier');
    Flight::get('commandeController')->editForm((int) $id);
});

// Modification
Flight::route('POST /commandes/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requirePermission('commandes.modifier');
    Flight::get('commandeController')->update((int) $id);
});

// Changement de statut
Flight::route('POST /commandes/@id:[0-9]+/statut', function ($id) {
    Flight::get('commandeController')->changerStatut((int) $id);
});
// =====================================================
// MODULE STOCK
// Gestionnaire et administrateur uniquement
// =====================================================

// Liste des stocks
Flight::route('GET /stocks', function () {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ]);

    Flight::get('stockController')->index();
});

// Formulaire de gestion d'un stock
Flight::route('GET /stocks/@id:[0-9]+/modifier', function ($id) {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ]);

    Flight::get('stockController')->editForm((int) $id);
});

// Modifier le seuil d'alerte
Flight::route('POST /stocks/@id:[0-9]+/seuil', function ($id) {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ]);

    Flight::get('stockController')->updateSeuil((int) $id);
});

// Enregistrer une entrée ou une sortie
Flight::route('POST /stocks/@id:[0-9]+/mouvement', function ($id) {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ]);

    Flight::get('stockController')->mouvement((int) $id);
});

// Historique des mouvements
Flight::route('GET /stocks/mouvements', function () {
    AuthMiddleware::requireRole([
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ]);

    Flight::get('stockController')->historique();
});

Flight::route('GET /produits/supprimes', function () {
    AuthMiddleware::requirePermission('produits.gerer');
    Flight::get('produitController')->deleted();
});

Flight::route('POST /produits/@id/reactiver', function ($id) {
    AuthMiddleware::requirePermission('produits.gerer');
    Flight::get('produitController')->reactiver((int) $id);
});

// Mot de passe oublié
Flight::route('GET /forgot-password', function () {
    Flight::get('passwordResetController')->showRequestForm();
});

Flight::route('POST /forgot-password', function () {
    Flight::get('passwordResetController')->requestReset();
});

// Réinitialisation du mot de passe
Flight::route('GET /reset-password', function () {
    Flight::get('passwordResetController')->showResetForm();
});

Flight::route('POST /reset-password', function () {
    Flight::get('passwordResetController')->resetPassword();
});

// Vérification de l'adresse e-mail
Flight::route('GET /verify-email', function () {
    Flight::get('emailVerificationController')->verifyEmail();
});

// Renvoyer le lien
Flight::route('POST /resend-verification', function () {
    Flight::get('emailVerificationController')->resendVerification();
});

// Demander un changement d'adresse
Flight::route('POST /change-email', function () {
    Flight::get('emailVerificationController')->requestEmailChange();
});

Flight::route('POST /resend-verification', function () {
    Flight::get('emailVerificationController')->resendVerification();
});

// Journal des actions sensibles
Flight::route('GET /admin/journal', function () {
    AuthMiddleware::requireRole(['ADMINISTRATEUR']);
    Flight::get('auditLogController')->index();
});