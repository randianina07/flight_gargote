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
        int $decalage = 0,
        string $tri = 'nom',
        string $ordre = 'ASC',
        string $dateDu = '',
        string $dateAu = ''
    ): array {
        $colonnesTri = ['nom' => 'c.nom', 'date' => 'c.created_at', 'produits' => 'nombre_produits'];
        $colonneTri = $colonnesTri[$tri] ?? 'c.nom';
        $ordreSql = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "
            SELECT c.*,
                   COUNT(p.id) AS nombre_produits
            FROM categorie c
            LEFT JOIN produit p
                ON p.categorie_id = c.id
                AND p.deleted_at IS NULL
            WHERE c.deleted_at IS NULL
              AND c.nom LIKE :recherche
        ";
        $params = [':recherche' => '%' . $recherche . '%'];
        if ($dateDu !== '') { $sql .= ' AND date(c.created_at) >= :date_du'; $params[':date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(c.created_at) <= :date_au'; $params[':date_au'] = $dateAu; }
        $sql .= "
            GROUP BY c.id
            ORDER BY {$colonneTri} {$ordreSql}
            LIMIT :limite OFFSET :decalage
        ";

        $stmt = $this->db->prepare($sql);
        foreach ($params as $cle => $valeur) { $stmt->bindValue($cle, $valeur); }
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countAll(string $recherche = '', string $dateDu = '', string $dateAu = ''): int
    {
        $sql = "SELECT COUNT(*) FROM categorie WHERE deleted_at IS NULL AND nom LIKE :recherche";
        $params = ['recherche' => '%' . $recherche . '%'];
        if ($dateDu !== '') { $sql .= ' AND date(created_at) >= :date_du'; $params['date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(created_at) <= :date_au'; $params['date_au'] = $dateAu; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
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