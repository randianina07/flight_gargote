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
}