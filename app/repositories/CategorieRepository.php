<?php

class CategorieRepository
{
    private PDO $db;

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
            SELECT c.*,
                   COUNT(p.id) AS nombre_produits
            FROM categorie c
            LEFT JOIN produit p
                ON p.categorie_id = c.id
                AND p.deleted_at IS NULL
            WHERE c.deleted_at IS NULL
              AND c.nom LIKE :recherche
            GROUP BY c.id
            ORDER BY c.nom
            LIMIT :limite OFFSET :decalage
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':recherche', '%' . $recherche . '%');
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(string $recherche = ''): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM categorie
            WHERE deleted_at IS NULL
              AND nom LIKE :recherche
        ");

        $stmt->execute([
            'recherche' => '%' . $recherche . '%'
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT c.*,
                   COUNT(p.id) AS nombre_produits
            FROM categorie c
            LEFT JOIN produit p
                ON p.categorie_id = c.id
                AND p.deleted_at IS NULL
            WHERE c.id = :id
              AND c.deleted_at IS NULL
            GROUP BY c.id
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findByNom(string $nom, ?int $exclureId = null): ?array
    {
        $sql = "
            SELECT *
            FROM categorie
            WHERE nom = :nom COLLATE NOCASE
              AND deleted_at IS NULL
        ";

        if ($exclureId !== null) {
            $sql .= " AND id <> :id";
        }

        $sql .= " LIMIT 1";

        $stmt = $this->db->prepare($sql);

        $params = ['nom' => $nom];

        if ($exclureId !== null) {
            $params['id'] = $exclureId;
        }

        $stmt->execute($params);

        return $stmt->fetch() ?: null;
    }

    public function create(string $nom, ?string $description): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO categorie (nom, description)
            VALUES (:nom, :description)
        ");

        $stmt->execute([
            'nom' => $nom,
            'description' => $description
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(
        int $id,
        string $nom,
        ?string $description
    ): bool {
        $stmt = $this->db->prepare("
            UPDATE categorie
            SET nom = :nom,
                description = :description,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute([
            'id' => $id,
            'nom' => $nom,
            'description' => $description
        ]);
    }

    public function countProduits(int $id): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM produit
            WHERE categorie_id = :id
              AND deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE categorie
            SET deleted_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute(['id' => $id]);
    }
}