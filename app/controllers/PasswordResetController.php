<?php

class PasswordResetController
{
    private PDO $db;
    private UserRepository $userRepository;

    public function __construct(PDO $db, UserRepository $userRepository)
    {
        $this->db = $db;
        $this->userRepository = $userRepository;
    }

    // Afficher le formulaire de demande
    public function showRequestForm(): void
    {
        Flight::render('auth/forgot-password.php', [
            'csrfToken' => csrfToken(),
            'message' => $_SESSION['reset_message'] ?? null,
            'error' => $_SESSION['reset_error'] ?? null
        ]);

        unset($_SESSION['reset_message'], $_SESSION['reset_error']);
    }

    // Traiter une demande de réinitialisation
    public function requestReset(): void
    {
        if (!verifyCsrfToken()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $data = Flight::request()->data->getData();
        $email = strtolower(trim($data['email'] ?? ''));

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['reset_error'] = 'Veuillez saisir une adresse e-mail valide.';
            Flight::redirect('/forgot-password');
            return;
        }

        // Hash de l'adresse pour appliquer la limite de demandes
        $emailHash = hash('sha256', $email);

        $recentRequests = $this->userRepository
            ->countRecentResetRequests($emailHash);

        if ($recentRequests >= 3) {
            $_SESSION['reset_message'] =
                'Un lien de réinitialisation sera envoyé.';

            Flight::redirect('/forgot-password');
            return;
        }

        $user = $this->userRepository->findByEmailForReset($email);

        // Si le compte existe, générer un jeton
        if ($user) {
            $this->userRepository->invalidateOldResetTokens((int) $user['id']);

            $token = bin2hex(random_bytes(32));
            $tokenHash = hash('sha256', $token);

            $expiresAt = gmdate('Y-m-d H:i:s', time() + 1800);

            $this->userRepository->createResetRequest(
                $emailHash,
                (int) $user['id'],
                $tokenHash,
                $expiresAt
            );

            // Lien simulé : il sera écrit dans php-errors.log
            $scheme = (
                !empty($_SERVER['HTTPS']) &&
                $_SERVER['HTTPS'] !== 'off'
            ) ? 'https' : 'http';

            $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

            $link = $scheme . '://' . $host
                . '/reset-password?token=' . urlencode($token);

            error_log('LIEN DE REINITIALISATION : ' . $link);

        } else {
            // Enregistrer aussi les demandes pour les adresses inconnues
            $this->userRepository->createResetRequest(
                $emailHash,
                null,
                null,
                null
            );
        }

        // Message identique dans les deux cas
        $_SESSION['reset_message'] =
            'Si un compte correspond à cette adresse, un lien de réinitialisation sera envoyé.';

        Flight::redirect('/forgot-password');
    }

    // Afficher le formulaire du nouveau mot de passe
    public function showResetForm(): void
    {
        $token = $_GET['token'] ?? '';

        if (!is_string($token) || !preg_match('/^[a-f0-9]{64}$/', $token)) {
            Flight::render('auth/reset-password.php', [
                'error' => 'Lien de réinitialisation invalide ou expiré.',
                'token' => '',
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        $tokenHash = hash('sha256', $token);

        $reset = $this->userRepository->findValidResetToken($tokenHash);

        if (!$reset) {
            Flight::render('auth/reset-password.php', [
                'error' => 'Lien de réinitialisation invalide ou expiré.',
                'token' => '',
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        Flight::render('auth/reset-password.php', [
            'error' => $_SESSION['reset_error'] ?? null,
            'token' => $token,
            'csrfToken' => csrfToken()
        ]);
        unset($_SESSION['reset_error']);
    }

    // Enregistrer le nouveau mot de passe
    public function resetPassword(): void
    {
        if (!verifyCsrfToken()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $data = Flight::request()->data->getData();

        $token = $data['token'] ?? '';
        $password = $data['password'] ?? '';
        $confirmation = $data['confirm_password'] ?? '';

        if (
            !is_string($token) ||
            !preg_match('/^[a-f0-9]{64}$/', $token)
        ) {
            $_SESSION['reset_error'] = 'Lien invalide ou expiré.';
            Flight::redirect('/forgot-password');
            return;
        }

        if (strlen($password) < 8) {
            $_SESSION['reset_error'] =
                'Le mot de passe doit contenir au moins 8 caractères.';

            Flight::redirect('/reset-password?token=' . urlencode($token));
            return;
        }

        if ($password !== $confirmation) {
            $_SESSION['reset_error'] =
                'Les mots de passe ne correspondent pas.';

            Flight::redirect('/reset-password?token=' . urlencode($token));
            return;
        }

        $tokenHash = hash('sha256', $token);

        $reset = $this->userRepository->findValidResetToken($tokenHash);

        if (!$reset) {
            Flight::render('auth/reset-password.php', [
                'error' => 'Ce lien est invalide, expiré ou déjà utilisé.',
                'token' => '',
                'csrfToken' => csrfToken()
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

        $success = $this->userRepository->resetPassword(
            (int) $reset['id'],
            (int) $reset['user_id'],
            $passwordHash
        );

        if (!$success) {
            Flight::halt(400, 'Impossible de réinitialiser le mot de passe.');
            return;
        }

        $_SESSION['flash_success'] =
            'Votre mot de passe a été réinitialisé. Vous pouvez vous connecter.';

        Flight::redirect('/login');
    }
}