<?php

class AuthService
{
    private UserRepository $userRepository;
    private AuditLogService $auditLogService;

    public function __construct(UserRepository $userRepository, AuditLogService $auditLogService)
    {
        $this->userRepository = $userRepository;
        $this->auditLogService = $auditLogService;
    }

    public function register(array $data): array
    {
        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirm_password'] ?? '';

        if (
            $nom === '' ||
            $prenom === '' ||
            $email === '' ||
            $password === '' ||
            $confirmPassword === ''
        ) {
            return [
                'success' => false,
                'message' => 'Tous les champs sont obligatoires.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Adresse email invalide.'
            ];
        }

        if (strlen($password) < 8) {
            return [
                'success' => false,
                'message' => 'Le mot de passe doit contenir au moins 8 caractères.'
            ];
        }

        if ($password !== $confirmPassword) {
            return [
                'success' => false,
                'message' => 'Les mots de passe ne correspondent pas.'
            ];
        }

        if ($this->userRepository->findByEmail($email)) {
            return [
                'success' => false,
                'message' => 'Cette adresse email est déjà utilisée.'
            ];
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        try {
            $userId = $this->userRepository->create(
                $nom,
                $prenom,
                $email,
                $passwordHash
            );
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de créer le compte pour le moment.'
            ];
        }

        return [
            'success' => true,
            'message' => 'Compte créé. Veuillez consulter le lien de vérification de votre adresse e-mail avant de vous connecter.',
            'user_id' => $userId
        ];
    }

    public function login(string $email, string $password): array
    {
        $email = trim($email);

        if ($email === '' || $password === '') {
            return [
                'success' => false,
                'message' => 'Veuillez remplir tous les champs.'
            ];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ];
        }

        $user = $this->userRepository->findByEmail($email);

        if (
            !$user ||
            !password_verify($password, $user['password_hash'])
        ) {
            $this->auditLogService->log(
                'LOGIN_FAILED',
                'users',
                $user ? (int) $user['id'] : null,
                'Tentative de connexion échouée.'
            );

            return [
                'success' => false,
                'message' => 'Email ou mot de passe incorrect.'
            ];
        }

        if (($user['statut'] ?? '') !== 'Actif') {

            $this->auditLogService->log(
                'LOGIN_FAILED',
                'users',
                (int) $user['id'],
                'Tentative de connexion avec un compte désactivé.'
            );

            return [
                'success' => false,
                'message' => 'Ce compte est désactivé. Contactez un administrateur.'
            ];
        }

        if (empty($user['email_verified_at'])) {

            $this->auditLogService->log(
                'LOGIN_FAILED',
                'users',
                (int) $user['id'],
                'Tentative de connexion avec une adresse e-mail non vérifiée.'
            );

            return [
                'success' => false,
                'message' => 'Veuillez vérifier votre adresse e-mail avant de vous connecter.',
                'email_not_verified' => $email
            ];
        }

        return [
            'success' => true,
            'message' => 'Connexion réussie.',
            'user' => [
                'id' => $user['id'],
                'nom' => $user['nom'],
                'prenom' => $user['prenom'],
                'email' => $user['email'],
                'role' => $user['role']
            ]
        ];
    }
}