<?php

class ProfileController
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function getUserId(): int
    {
        if (empty($_SESSION['user']['id'])) {
            Flight::redirect('/login');
            exit;
        }

        return (int) $_SESSION['user']['id'];
    }

    private function verifyCsrf(): void
    {
        if (!verifyCsrfToken()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
        }
    }

    public function index(): void
    {
        $userId = $this->getUserId();

        $repository = new UserRepository($this->db);
        $user = $repository->findById($userId);

        if (!$user || $user['statut'] !== 'Actif') {
            $_SESSION = [];
            $_SESSION['flash_error'] = 'Votre compte est inactif ou introuvable.';
            Flight::redirect('/login');
            return;
        }

        Flight::render('profile/index.php', [
            'user' => $user,
            'message' => $_SESSION['profile_message'] ?? null,
            'error' => $_SESSION['profile_error'] ?? null,
            'csrfToken' => csrfToken()
        ]);

        unset(
            $_SESSION['profile_message'],
            $_SESSION['profile_error']
        );
    }

    public function update(): void
    {
        $userId = $this->getUserId();
        $this->verifyCsrf();

        $nom = trim($_POST['nom'] ?? '');
        $prenom = trim($_POST['prenom'] ?? '');
        $email = trim($_POST['email'] ?? '');

        if ($nom === '' || $prenom === '' || $email === '') {
            $_SESSION['profile_error'] = 'Tous les champs sont obligatoires.';
            Flight::redirect('/profile');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['profile_error'] = 'Adresse e-mail invalide.';
            Flight::redirect('/profile');
            return;
        }

        $repository = new UserRepository($this->db);

        if ($repository->emailExistsForOtherUser($email, $userId)) {
            $_SESSION['profile_error'] = 'Cette adresse e-mail est déjà utilisée.';
            Flight::redirect('/profile');
            return;
        }

        $repository->updateProfile($userId, $nom, $prenom, $email);

        $_SESSION['profile_message'] = 'Votre profil a été modifié avec succès.';

        Flight::redirect('/profile');
    }

    public function changePassword(): void
    {
        $userId = $this->getUserId();
        $this->verifyCsrf();

        $ancienMotDePasse = $_POST['current_password'] ?? '';
        $nouveauMotDePasse = $_POST['new_password'] ?? '';
        $confirmation = $_POST['confirm_password'] ?? '';

        $repository = new UserRepository($this->db);

        $user = $repository->findById($userId);

        if (!$user) {
            Flight::halt(404, 'Utilisateur introuvable.');
        }

        if (!password_verify($ancienMotDePasse, $user['password_hash'])) {
            $_SESSION['profile_error'] = 'Ancien mot de passe incorrect.';
            Flight::redirect('/profile');
            return;
        }

        if (strlen($nouveauMotDePasse) < 8) {
            $_SESSION['profile_error'] = 'Le nouveau mot de passe doit contenir au moins 8 caractères.';
            Flight::redirect('/profile');
            return;
        }

        if ($nouveauMotDePasse !== $confirmation) {
            $_SESSION['profile_error'] = 'Les nouveaux mots de passe ne correspondent pas.';
            Flight::redirect('/profile');
            return;
        }

        if (password_verify($nouveauMotDePasse, $user['password_hash'])) {
            $_SESSION['profile_error'] = 'Choisissez un mot de passe différent de l’ancien.';
            Flight::redirect('/profile');
            return;
        }

        $nouveauHash = password_hash(
            $nouveauMotDePasse,
            PASSWORD_DEFAULT
        );

        $repository->updatePassword($userId, $nouveauHash);

        $_SESSION['profile_message'] = 'Mot de passe modifié avec succès.';

        Flight::redirect('/profile');
    }
}