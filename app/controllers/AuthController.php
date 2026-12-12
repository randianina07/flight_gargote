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
            'error' => null,
            'success' => null,
            'old' => []
        ]);
    }

    public function register(): void
    {
        $data = Flight::request()->data->getData();

        $result = $this->authService->register($data);

        Flight::render('auth/register.php', [
            'error' => $result['success'] ? null : $result['message'],
            'success' => $result['success'] ? $result['message'] : null,
            'old' => [
                'nom' => $data['nom'] ?? '',
                'prenom' => $data['prenom'] ?? '',
                'email' => $data['email'] ?? ''
            ]
        ]);
    }

    public function showLogin(): void
    {
        Flight::render('auth/login.php', [
            'error' => null,
            'old' => []
        ]);
    }

    public function login(): void
    {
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
                ]
            ]);
            return;
        }

        session_regenerate_id(true);

        $_SESSION['user'] = $result['user'];

        Flight::redirect('/dashboard');
    }

    public function logout(): void
    {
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