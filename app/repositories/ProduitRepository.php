<?php

class ProduitRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(
        string $recherche = '',
        ?int $categorieId = null,
        int $limite = 10,
        int $decalage = 0
    ): array {
        $sql = "
            SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            INNER JOIN categorie c ON c.id = p.categorie_id
            WHERE p.deleted_at IS NULL
              AND c.deleted_at IS NULL
              AND (
                  p.nom LIKE :recherche
                  OR p.description LIKE :recherche
              )
        ";

        $params = [
            'recherche' => '%' . $recherche . '%'
        ];

        if ($categorieId !== null && $categorieId > 0) {
            $sql .= " AND p.categorie_id = :categorie_id";
            $params['categorie_id'] = $categorieId;
        }

        $sql .= "
            ORDER BY p.nom
            LIMIT :limite OFFSET :decalage
        ";

        $stmt = $this->db->prepare($sql);

        foreach ($params as $cle => $valeur) {
            $stmt->bindValue(
                ':' . $cle,
                $valeur,
                is_int($valeur) ? PDO::PARAM_INT : PDO::PARAM_STR
            );
        }

        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(
        string $recherche = '',
        ?int $categorieId = null
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM produit p
            INNER JOIN categorie c ON c.id = p.categorie_id
            WHERE p.deleted_at IS NULL
              AND c.deleted_at IS NULL
              AND (
                  p.nom LIKE :recherche
                  OR p.description LIKE :recherche
              )
        ";

        $params = [
            'recherche' => '%' . $recherche . '%'
        ];

        if ($categorieId !== null && $categorieId > 0) {
            $sql .= " AND p.categorie_id = :categorie_id";
            $params['categorie_id'] = $categorieId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT p.*, c.nom AS categorie_nom
            FROM produit p
            INNER JOIN categorie c ON c.id = p.categorie_id
            WHERE p.id = :id
              AND p.deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch() ?: null;
    }

    public function findCategories(): array
    {
        $stmt = $this->db->query("
            SELECT id, nom
            FROM categorie
            WHERE deleted_at IS NULL
            ORDER BY nom
        ");

        return $stmt->fetchAll();
    }

    public function categorieExiste(int $id): bool
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM categorie
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare("
            INSERT INTO produit (
                categorie_id,
                nom,
                description,
                prix,
                disponible,
                stock,
                seuil_stock
            )
            VALUES (
                :categorie_id,
                :nom,
                :description,
                :prix,
                :disponible,
                :stock,
                :seuil_stock
            )
        ");

        $stmt->execute([
            'categorie_id' => $data['categorie_id'],
            'nom' => $data['nom'],
            'description' => $data['description'],
            'prix' => $data['prix'],
            'disponible' => $data['disponible'],
            'stock' => $data['stock'],
            'seuil_stock' => $data['seuil_stock']
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE produit
            SET categorie_id = :categorie_id,
                nom = :nom,
                description = :description,
                prix = :prix,
                disponible = :disponible,
                stock = :stock,
                seuil_stock = :seuil_stock,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute([
            'id' => $id,
            'categorie_id' => $data['categorie_id'],
            'nom' => $data['nom'],
            'description' => $data['description'],
            'prix' => $data['prix'],
            'disponible' => $data['disponible'],
            'stock' => $data['stock'],
            'seuil_stock' => $data['seuil_stock']
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE produit
            SET deleted_at = CURRENT_TIMESTAMP,
                disponible = 0,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute(['id' => $id]);
    }
}