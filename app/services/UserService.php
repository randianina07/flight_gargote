<?php

class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUsers(
        string $search = '',
        string $role = '',
        string $statut = '',
        string $sort = 'date',
        string $direction = 'DESC',
        int $page = 1
    ): array {
        $limit = 10;
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $result = $this->userRepository->findPaginated(
            $search,
            $role,
            $statut,
            $sort,
            $direction,
            $limit,
            $offset
        );

        $total = $result['total'];

        return [
            'users' => $result['users'],
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => max(1, (int) ceil($total / $limit))
        ];
    }

    private const ROLES = [
        'UTILISATEUR',
        'GESTIONNAIRE',
        'ADMINISTRATEUR'
    ];

    public function createUser(array $data): array
    {
        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');
        $password = $data['password'] ?? '';
        $role = $data['role'] ?? 'UTILISATEUR';

        if ($nom === '' || $prenom === '' || $email === '' || $password === '') {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Adresse email invalide.'];
        }

        if (strlen($password) < 8) {
            return ['success' => false, 'message' => 'Le mot de passe doit contenir au moins 8 caractères.'];
        }

        if (!in_array($role, self::ROLES, true)) {
            return ['success' => false, 'message' => 'Rôle invalide.'];
        }

        if ($this->userRepository->emailExists($email)) {
            return ['success' => false, 'message' => 'Cette adresse email est déjà utilisée.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $created = $this->userRepository->createAccount(
            $nom,
            $prenom,
            $email,
            $hash,
            $role
        );

        return [
            'success' => $created,
            'message' => $created
                ? 'Compte créé avec succès.'
                : 'Impossible de créer le compte.'
        ];
    }

    public function updateUser(int $id, array $data): array
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            return ['success' => false, 'message' => 'Utilisateur introuvable.'];
        }

        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $email = trim($data['email'] ?? '');

        if ($nom === '' || $prenom === '' || $email === '') {
            return ['success' => false, 'message' => 'Tous les champs sont obligatoires.'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'message' => 'Adresse email invalide.'];
        }

        if ($this->userRepository->emailExists($email, $id)) {
            return ['success' => false, 'message' => 'Cette adresse email est déjà utilisée.'];
        }

        $updated = $this->userRepository->updateAccount(
            $id,
            $nom,
            $prenom,
            $email
        );

        return [
            'success' => $updated,
            'message' => $updated
                ? 'Informations modifiées avec succès.'
                : 'Impossible de modifier cet utilisateur.'
        ];
    }

    public function changeUserRole(int $id, string $newRole): array
    {
        if (!in_array($newRole, self::ROLES, true)) {
            return ['success' => false, 'message' => 'Rôle invalide.'];
        }

        $user = $this->userRepository->findById($id);

        if (!$user) {
            return ['success' => false, 'message' => 'Utilisateur introuvable.'];
        }

        if (
            $user['role'] === 'ADMINISTRATEUR'
            && $user['statut'] === 'Actif'
            && $newRole !== 'ADMINISTRATEUR'
            && $this->userRepository->countActiveAdministrators() <= 1
        ) {
            return [
                'success' => false,
                'message' => 'Impossible de retirer le rôle du dernier administrateur actif.'
            ];
        }

        $updated = $this->userRepository->updateRole($id, $newRole);

        return [
            'success' => $updated,
            'message' => $updated
                ? 'Rôle modifié avec succès.'
                : 'Impossible de modifier le rôle.'
        ];
    }

    public function changeUserStatus(int $id, string $newStatus): array
    {
        if (!in_array($newStatus, ['Actif', 'Inactif'], true)) {
            return ['success' => false, 'message' => 'Statut invalide.'];
        }

        $user = $this->userRepository->findById($id);

        if (!$user) {
            return ['success' => false, 'message' => 'Utilisateur introuvable.'];
        }

        if (
            $user['role'] === 'ADMINISTRATEUR'
            && $user['statut'] === 'Actif'
            && $newStatus === 'Inactif'
            && $this->userRepository->countActiveAdministrators() <= 1
        ) {
            return [
                'success' => false,
                'message' => 'Impossible de désactiver le dernier administrateur actif.'
            ];
        }

        $updated = $this->userRepository->updateStatus($id, $newStatus);

        return [
            'success' => $updated,
            'message' => $updated
                ? 'Statut modifié avec succès.'
                : 'Impossible de modifier le statut.'
        ];
    }

    public function deleteUser(int $id): array
    {
        $user = $this->userRepository->findById($id);

        if (!$user) {
            return ['success' => false, 'message' => 'Utilisateur introuvable.'];
        }

        if (
            $user['role'] === 'ADMINISTRATEUR'
            && $user['statut'] === 'Actif'
            && $this->userRepository->countActiveAdministrators() <= 1
        ) {
            return [
                'success' => false,
                'message' => 'Impossible de supprimer le dernier administrateur actif.'
            ];
        }

        $deleted = $this->userRepository->softDelete($id);

        return [
            'success' => $deleted,
            'message' => $deleted
                ? 'Compte désactivé. Son historique est conservé.'
                : 'Impossible de désactiver ce compte.'
        ];
    }

    public function getUserById(int $id): ?array
    {
        return $this->userRepository->findById($id);
    }
}