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
}