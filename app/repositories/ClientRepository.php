<?php

class ClientRepository
{
    private PDO $db; //test

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(
        string $recherche = '',
        int $limite = 10,
        int $decalage = 0
    ): array {
        $sql = "
            SELECT *
            FROM client
            WHERE
                nom LIKE :recherche
                OR prenom LIKE :recherche
                OR telephone LIKE :recherche
                OR email LIKE :recherche
            ORDER BY nom, prenom
            LIMIT :limite OFFSET :decalage
        ";

        $requete = $this->db->prepare($sql);

        $requete->bindValue(
            ':recherche',
            '%' . $recherche . '%',
            PDO::PARAM_STR
        );

        $requete->bindValue(':limite', $limite, PDO::PARAM_INT);
        $requete->bindValue(':decalage', $decalage, PDO::PARAM_INT);

        $requete->execute();

        return $requete->fetchAll();
    }

    public function countAll(string $recherche = ''): int
    {
        $sql = "
            SELECT COUNT(*)
            FROM client
            WHERE
                nom LIKE :recherche
                OR prenom LIKE :recherche
                OR telephone LIKE :recherche
                OR email LIKE :recherche
        ";

        $requete = $this->db->prepare($sql);

        $requete->execute([
            'recherche' => '%' . $recherche . '%'
        ]);

        return (int) $requete->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $requete = $this->db->prepare("
            SELECT *
            FROM client
            WHERE id = :id
        ");

        $requete->execute(['id' => $id]);

        $client = $requete->fetch();

        return $client ?: null;
    }

    public function findByTelephone(string $telephone): ?array
    {
        $requete = $this->db->prepare("
            SELECT *
            FROM client
            WHERE telephone = :telephone
            LIMIT 1
        ");

        $requete->execute([
            'telephone' => $telephone
        ]);

        $client = $requete->fetch();

        return $client ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $requete = $this->db->prepare("
            SELECT *
            FROM client
            WHERE email = :email COLLATE NOCASE
            LIMIT 1
        ");

        $requete->execute([
            'email' => $email
        ]);

        $client = $requete->fetch();

        return $client ?: null;
    }

    public function create(
        string $nom,
        string $prenom,
        string $telephone,
        ?string $email,
        string $adresse
    ): int {
        $sql = "
            INSERT INTO client (
                nom,
                prenom,
                telephone,
                email,
                adresse
            )
            VALUES (
                :nom,
                :prenom,
                :telephone,
                :email,
                :adresse
            )
        ";

        $requete = $this->db->prepare($sql);

        $requete->execute([
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email,
            'adresse' => $adresse
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $id,
        string $nom,
        string $prenom,
        string $telephone,
        ?string $email,
        string $adresse
    ): bool {
        $sql = "
            UPDATE client
            SET
                nom = :nom,
                prenom = :prenom,
                telephone = :telephone,
                email = :email,
                adresse = :adresse,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ";

        $requete = $this->db->prepare($sql);

        return $requete->execute([
            'id' => $id,
            'nom' => $nom,
            'prenom' => $prenom,
            'telephone' => $telephone,
            'email' => $email,
            'adresse' => $adresse
        ]);
    }
    public function delete(int $id): bool
{
    $sql = "DELETE FROM client WHERE id = :id";

    $stmt = $this->db->prepare($sql);
    $stmt->execute([
        ':id' => $id
    ]);

    return $stmt->rowCount() > 0;
}
}