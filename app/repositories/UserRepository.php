<?php

class UserRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findByEmail(string $email): ?array
    {
        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => trim($email)]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function create(
        string $nom,
        string $prenom,
        string $email,
        string $passwordHash
    ): bool {
        $sql = "
            INSERT INTO users (nom, prenom, email, password_hash)
            VALUES (:nom, :prenom, :email, :password_hash)
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'password_hash' => $passwordHash
        ]);
    }

    public function findPaginated(string $search, string $role, string $statut, string $sort, string $direction, int $limit, int $offset): array {
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = "( nom LIKE :search OR prenom LIKE :search OR email LIKE :search )";
            $params[':search'] = '%' . $search . '%';
        }

        $rolesAutorises = [
            'UTILISATEUR',
            'GESTIONNAIRE',
            'ADMINISTRATEUR'
        ];

        if (in_array($role, $rolesAutorises, true)) {
            $conditions[] = "role = :role";
            $params[':role'] = $role;
        } else {
            $role = '';
        }

        $statuts = ['Actif', 'Inactif'];
        if (in_array($statut, $statuts, true)) {
            $conditions[] = "statut = :statut";
            $params[':statut'] = $statut;
        } else {
            $statut = '';
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countSql = "SELECT COUNT(*) FROM users $where";

        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute($params);

        $total = (int) $countStmt->fetchColumn();

        $colonnesTri = [
            'nom' => 'nom',
            'prenom' => 'prenom',
            'email' => 'email',
            'role' => 'role',
            'date' => 'created_at',
            'statut' => 'statut'
        ];

        $sortColumn = $colonnesTri[$sort] ?? 'created_at';

        $direction = strtoupper($direction);
        if (!in_array($direction, ['ASC', 'DESC'], true)) {
            $direction = 'DESC';
        }

        $sql = "
            SELECT id, nom, prenom, email, role, created_at, statut
            FROM users
            $where
            ORDER BY $sortColumn $direction
            LIMIT :limit OFFSET :offset
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return [
            'users' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total
        ];
    }

    // public function findById(int $id): ?array
    // {
    //     $stmt = $this->db->prepare(
    //         "SELECT id, nom, prenom, email, role, statut, created_at
    //         FROM users WHERE id = :id LIMIT 1"
    //     );

    //     $stmt->execute(['id' => $id]);

    //     return $stmt->fetch() ?: null;
    // }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nom, prenom, email, password_hash,
                role, statut, created_at
            FROM users
            WHERE id = :id
            LIMIT 1
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function emailExists(string $email, ?int $exceptId = null): bool
    {
        $sql = "SELECT COUNT(*) FROM users WHERE email = :email";
        $params = ['email' => $email];

        if ($exceptId !== null) {
            $sql .= " AND id != :id";
            $params['id'] = $exceptId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function createAccount(
        string $nom,
        string $prenom,
        string $email,
        string $passwordHash,
        string $role
    ): bool {
        $sql = "
            INSERT INTO users
                (nom, prenom, email, password_hash, role, statut)
            VALUES
                (:nom, :prenom, :email, :password_hash, :role, 'Actif')
        ";

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'password_hash' => $passwordHash,
            'role' => $role
        ]);
    }

    public function updateAccount(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE users
            SET nom = :nom, prenom = :prenom, email = :email
            WHERE id = :id
        ");

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email
        ]);
    }

    public function updateRole(int $id, string $role): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET role = :role WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id,
            'role' => $role
        ]);
    }

    public function updateStatus(int $id, string $statut): bool
    {
        $stmt = $this->db->prepare(
            "UPDATE users SET statut = :statut WHERE id = :id"
        );

        return $stmt->execute([
            'id' => $id,
            'statut' => $statut
        ]);
    }

    public function countActiveAdministrators(): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM users
            WHERE role = 'ADMINISTRATEUR'
            AND statut = 'Actif'
        ");

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    // Suppression logique : le compte est désactivé
    public function softDelete(int $id): bool
    {
        return $this->updateStatus($id, 'Inactif');
    }


    public function updateProfile(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE users
            SET nom = :nom,
                prenom = :prenom,
                email = :email
            WHERE id = :id
        ");

        return $stmt->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'email' => $email,
            'id' => $id
        ]);
    }

    public function emailExistsForOtherUser(string $email, int $id): bool
    {
        $stmt = $this->db->prepare(
            'SELECT id FROM users
            WHERE email = :email AND id != :id'
        );

        $stmt->execute([
            'email' => $email,
            'id' => $id
        ]);

        return (bool) $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updatePassword(int $id, string $passwordHash): bool
    {
        $stmt = $this->db->prepare("
            UPDATE users
            SET password_hash = :password_hash
            WHERE id = :id
        ");

        return $stmt->execute([
            'password_hash' => $passwordHash,
            'id' => $id
        ]);
    }
}