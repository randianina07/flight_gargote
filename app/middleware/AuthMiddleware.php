<?php

class AuthMiddleware
{
    public static function requireLogin(): void
    {
        if (empty($_SESSION['user'])) {
            $_SESSION['flash_error'] = 'Veuillez vous connecter pour accéder à cette page.';
            Flight::redirect('/login');
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        $role = $_SESSION['user']['role'] ?? '';

        if (!in_array($role, $roles, true)) {
            http_response_code(403);
            Flight::render('errors/403.php');
            exit;
        }
    }
}