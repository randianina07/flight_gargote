<?php

class AuthController
{
    private AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showRegister(): void
    {
        Flight::render('auth/register.php', [
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
            'old' => [],
            'csrfToken' => csrfToken()
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }

    public function register(): void
    {
        if (!verifyCsrfToken()) {
            http_response_code(419);
            Flight::render('auth/register.php', [
                'error' => 'Le formulaire a expiré. Veuillez réessayer.',
                'success' => null,
                'old' => [],
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        $data = Flight::request()->data->getData();

        $result = $this->authService->register($data);

        Flight::render('auth/register.php', [
            'error' => $result['success'] ? null : $result['message'],
            'success' => $result['success'] ? $result['message'] : null,
            'old' => [
                'nom' => $data['nom'] ?? '',
                'prenom' => $data['prenom'] ?? '',
                'email' => $data['email'] ?? ''
            ],
            'csrfToken' => csrfToken()
        ]);
    }

    public function showLogin(): void
    {
        Flight::render('auth/login.php', [
            'error' => $_SESSION['flash_error'] ?? null,
            'success' => $_SESSION['flash_success'] ?? null,
            'old' => [],
            'csrfToken' => csrfToken()
        ]);

        unset($_SESSION['flash_error'], $_SESSION['flash_success']);
    }
    
    public function login(): void
    {
        if (!verifyCsrfToken()) {
            http_response_code(419);
            Flight::render('auth/login.php', [
                'error' => 'Le formulaire a expiré. Veuillez réessayer.',
                'old' => [],
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        $data = Flight::request()->data->getData();

        $result = $this->authService->login(
            $data['email'] ?? '',
            $data['password'] ?? ''
        );

        if (!$result['success']) {
            Flight::render('auth/login.php', [
                'error' => $result['message'],
                'old' => [
                    'email' => $data['email'] ?? ''
                ],
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = $result['user'];

        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

        Flight::redirect(AuthMiddleware::homeUrl());
    }

    public function logout(): void
    {
        if (!verifyCsrfToken()) {
            http_response_code(419);
            echo 'Requête invalide.';
            return;
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        Flight::redirect('/login');
    }
}