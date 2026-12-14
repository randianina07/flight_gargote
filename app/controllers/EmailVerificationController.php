<?php

class EmailVerificationController
{
    private PDO $db;
    private EmailVerificationRepository $repository;

    public function __construct(
        PDO $db,
        EmailVerificationRepository $repository
    ) {
        $this->db = $db;
        $this->repository = $repository;
    }

    // Générer et envoyer un lien de vérification
    public function sendVerificationLink(int $userId, string $email): void
    {
        $this->repository->invalidateOldTokens($userId);

        $token = bin2hex(random_bytes(32));
        $tokenHash = hash('sha256', $token);

        $expiresAt = gmdate(
            'Y-m-d H:i:s',
            time() + 1800
        );

        $this->repository->create(
            $userId,
            $email,
            $tokenHash,
            $expiresAt
        );

        $scheme = (
            !empty($_SERVER['HTTPS']) &&
            $_SERVER['HTTPS'] !== 'off'
        ) ? 'https' : 'http';

        $host = $_SERVER['HTTP_HOST'] ?? 'localhost:8000';

        $link = $scheme . '://' . $host
            . '/verify-email?token=' . urlencode($token);
            
        // Envoi simulé : le lien apparaît dans php-errors.log
        error_log(
            'LIEN DE VERIFICATION EMAIL : ' . $link
        );
    }

    // Vérifier l'adresse e-mail
    public function verifyEmail(): void
    {
        $token = $_GET['token'] ?? '';

        if ($token === '') {
            Flight::halt(400, 'Lien de vérification invalide.');
            return;
        }

        $tokenHash = hash('sha256', $token);

        $verification = $this->repository->findValidToken($tokenHash);

        if (!$verification) {
            Flight::halt(400, 'Ce lien est invalide ou a expiré.');
            return;
        }

        try {
            $this->db->beginTransaction();

            $userId = (int) $verification['user_id'];
            $email = $verification['email'];

            // Vérifier que le jeton correspond à l'adresse actuelle
            // ou à la nouvelle adresse en attente.
            $stmt = $this->db->prepare("
                UPDATE users
                SET email = :email,
                    pending_email = NULL,
                    email_verified_at = datetime('now')
                WHERE id = :user_id
                AND (
                    email = :email
                    OR pending_email = :email
                )
            ");

            $stmt->execute([
                'email' => $email,
                'user_id' => $userId
            ]);

            if ($stmt->rowCount() !== 1) {
                throw new RuntimeException(
                    'Utilisateur introuvable ou adresse ne correspondant plus à la demande.'
                );
            }

            // Marquer le jeton comme utilisé
            $this->repository->markAsUsed(
                (int) $verification['id']
            );

            // Invalider les autres jetons
            $this->repository->invalidateOldTokens($userId);

            $this->db->commit();

            $_SESSION['flash_success'] =
                'Votre adresse e-mail a été vérifiée avec succès. Vous pouvez maintenant vous connecter.';

            Flight::redirect('/login');

        } catch (Throwable $e) {

            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            // Enregistrer la véritable erreur pour le diagnostic
            error_log(
                'ERREUR VERIFICATION EMAIL : ' .
                $e->getMessage()
            );

            Flight::halt(
                500,
                'Impossible de vérifier cette adresse e-mail. Consultez les logs pour plus de détails.'
            );
        }
    }

    // Renvoyer le lien de vérification
    public function resendVerification(): void
    {
        if (empty($_SESSION['user']['id'])) {
            Flight::redirect('/login');
            return;
        }

        if (!verifyCsrfToken()) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $userId = (int) $_SESSION['user']['id'];

        $stmt = $this->db->prepare("
            SELECT email, pending_email, email_verified_at
            FROM users
            WHERE id = ?
        ");

        $stmt->execute([$userId]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            Flight::redirect('/login');
            return;
        }

        // Si une nouvelle adresse est en attente,
        // renvoyer le lien vers cette adresse.
        if (!empty($user['pending_email'])) {
            $emailToVerify = $user['pending_email'];
        } else {
            if (!empty($user['email_verified_at'])) {
                $_SESSION['profile_message'] =
                    'Votre adresse e-mail est déjà vérifiée.';

                Flight::redirect('/profile');
                return;
            }

            $emailToVerify = $user['email'];
        }

        $this->sendVerificationLink($userId, $emailToVerify);

        $_SESSION['profile_message'] =
            'Un nouveau lien de vérification a été généré.';

        Flight::redirect('/profile');
    }

    // Demander un changement d'adresse e-mail
    public function requestEmailChange(): void
    {
        if (empty($_SESSION['user']['id'])) {
            Flight::redirect('/login');
            return;
        }

        if (!verifyCsrfToken()) {
            Flight::halt(403, 'Requête invalide.');
            return;
        }

        $newEmail = trim($_POST['email'] ?? '');

        if (!filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['flash_error'] =
                'Veuillez saisir une adresse e-mail valide.';

            Flight::redirect('/profile');
            return;
        }

        $userId = (int) $_SESSION['user']['id'];

        // Vérifier que l'adresse n'est pas déjà utilisée
        $stmt = $this->db->prepare(
            "SELECT id FROM users WHERE email = ? AND id != ?"
        );

        $stmt->execute([$newEmail, $userId]);

        if ($stmt->fetch()) {
            $_SESSION['flash_error'] =
                'Cette adresse e-mail est déjà utilisée.';

            Flight::redirect('/profile');
            return;
        }

        // Conserver l'ancienne adresse
        $stmt = $this->db->prepare(
            "UPDATE users SET pending_email = ? WHERE id = ?"
        );

        $stmt->execute([$newEmail, $userId]);

        // Envoyer le lien vers la nouvelle adresse
        $this->sendVerificationLink($userId, $newEmail);

        $_SESSION['flash_success'] =
            'Un lien de confirmation a été envoyé à votre nouvelle adresse.';

        Flight::redirect('/profile');
    }
}