<?php

class AuthMiddleware
{

    private static array $permissions = [
        'VISITEUR' => [
            'produits.consulter',
            'categories.consulter',
        ],

        'UTILISATEUR' => [
            'produits.consulter',
            'categories.consulter',

            'clients.consulter',
            'clients.creer',

            'commandes.creer',
            'commandes.modifier',
        ],

        'GESTIONNAIRE' => [
            'produits.consulter',
            'produits.gerer',

            'categories.consulter',
            'categories.gerer',

            'clients.consulter',
            'clients.creer',
            'clients.modifier',
            'clients.supprimer',

            'commandes.creer',
            'commandes.modifier',
            'commandes.annuler',

            'ventes.consulter',
            'dashboard.consulter',
        ],

        'ADMINISTRATEUR' => [
            'produits.consulter',
            'categories.consulter',

            'ventes.consulter',
            'dashboard.consulter',

            'comptes.gerer',
            'roles.attribuer',
            'journal.consulter',
        ],
    ];


    /**
     * Page d'accueil selon le rôle de l'utilisateur connecté.
     */
    public static function homeUrl(): string
    {
        $role = $_SESSION['user']['role'] ?? '';

        return match ($role) {
            'ADMINISTRATEUR' => '/admin/utilisateurs',
            'UTILISATEUR' => '/clients',
            'GESTIONNAIRE' => '/clients',
            default => '/dashboard', // autres rôles : à définir plus tard
        };
    }

    public static function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash_error'] =
                'Veuillez vous connecter pour accéder à cette page.';

            Flight::redirect('/login');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireVerifiedEmail();

        $role = $_SESSION['user']['role'] ?? '';

        if (!in_array($role, $roles, true)) {
            self::deny();
        }
    }

    /**
     * Retourne le rôle de l'utilisateur connecté.
     * Si personne n'est connecté, le rôle est VISITEUR.
     */
    private static function getCurrentRole(): string
    {
        if (empty($_SESSION['user'])) {
            return 'VISITEUR';
        }

        return $_SESSION['user']['role'] ?? '';
    }

    /**
     * Vérifie si l'utilisateur possède une permission.
     */
    public static function hasPermission(string $permission): bool
    {
        $role = self::getCurrentRole();

        $permissions = self::$permissions[$role] ?? [];

        return in_array($permission, $permissions, true);
    }

    /**
     * Vérifie une permission côté serveur.
     */
    public static function requirePermission(string $permission): void
    {
        self::requireVerifiedEmail();

        if (!self::hasPermission($permission)) {
            self::deny();
        }
    }

    /**
     * Retourne les permissions d'un rôle.
     */
    public static function getPermissions(string $role): array
    {
        return self::$permissions[$role] ?? [];
    }

    /**
     * Refuse l'accès à une ressource protégée.
     */
    private static function deny(): void
    {
        http_response_code(403);
        Flight::render('errors/403.php');
        exit;
    }

    public static function requireVerifiedEmail(): void
    {
        self::requireLogin();

        $db = Flight::get('db');

        $stmt = $db->prepare("
            SELECT email_verified_at
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([
            $_SESSION['user']['id']
        ]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user || empty($user['email_verified_at'])) {
            $_SESSION['profile_error'] =
                'Veuillez vérifier votre adresse e-mail avant d\'utiliser cette fonctionnalité.';

            Flight::redirect('/profile');
            exit;
        }
    }
}