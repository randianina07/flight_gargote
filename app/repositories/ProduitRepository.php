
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
        int $decalage = 0,
        string $tri = 'nom', string $ordre = 'ASC',
        string $statut = '', string $dateDu = '', string $dateAu = ''
    ): array {
        $colonnesTri = ['nom' => 'p.nom', 'prix' => 'p.prix', 'stock' => 'stock', 'date' => 'p.created_at'];
        $colonneTri = $colonnesTri[$tri] ?? 'p.nom';
        $ordreSql = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "
            SELECT
                p.*,
                c.nom AS categorie_nom,
                COALESCE(s.quantite, 0) AS stock,
                COALESCE(s.seuil_alerte, 5) AS seuil_stock
            FROM produit p
            INNER JOIN categorie c
                ON c.id = p.categorie_id
            LEFT JOIN stock s
                ON s.produit_id = p.id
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

        if ($statut !== '' && in_array($statut, ['0','1'], true)) { $sql .= ' AND p.actif = :statut'; $params['statut'] = (int)$statut; }
        if ($dateDu !== '') { $sql .= ' AND date(p.created_at) >= :date_du'; $params['date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(p.created_at) <= :date_au'; $params['date_au'] = $dateAu; }
        $sql .= "
            ORDER BY {$colonneTri} {$ordreSql}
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

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(
        string $recherche = '',
        ?int $categorieId = null, string $statut = '', string $dateDu = '', string $dateAu = ''
    ): int {
        $sql = "
            SELECT COUNT(*)
            FROM produit p
            INNER JOIN categorie c
                ON c.id = p.categorie_id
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

        if ($statut !== '' && in_array($statut, ['0','1'], true)) { $sql .= ' AND p.actif = :statut'; $params['statut'] = (int)$statut; }
        if ($dateDu !== '') { $sql .= ' AND date(p.created_at) >= :date_du'; $params['date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(p.created_at) <= :date_au'; $params['date_au'] = $dateAu; }
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                p.*,
                c.nom AS categorie_nom,
                COALESCE(s.quantite, 0) AS stock,
                COALESCE(s.seuil_alerte, 5) AS seuil_stock
            FROM produit p
            INNER JOIN categorie c
                ON c.id = p.categorie_id
            LEFT JOIN stock s
                ON s.produit_id = p.id
            WHERE p.id = :id
              AND p.deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findCategories(): array
    {
        $stmt = $this->db->query("
            SELECT id, nom
            FROM categorie
            WHERE deleted_at IS NULL
            ORDER BY nom
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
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
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO produit (
                    categorie_id,
                    nom,
                    description,
                    prix,
                    actif
                )
                VALUES (
                    :categorie_id,
                    :nom,
                    :description,
                    :prix,
                    :actif
                )
            ");

            $stmt->execute([
                'categorie_id' => $data['categorie_id'],
                'nom' => $data['nom'],
                'description' => $data['description'] ?: null,
                'prix' => $data['prix'],
                'actif' => $data['actif'] ?? 1
            ]);

            $produitId = (int) $this->db->lastInsertId();

            $stmtStock = $this->db->prepare("
                INSERT INTO stock (
                    produit_id,
                    quantite,
                    seuil_alerte
                )
                VALUES (
                    :produit_id,
                    0,
                    5
                )
            ");

            $stmtStock->execute([
                'produit_id' => $produitId
            ]);

            $this->db->commit();

            return $produitId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare("
            UPDATE produit
            SET categorie_id = :categorie_id,
                nom = :nom,
                description = :description,
                prix = :prix,
                actif = :actif,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute([
            'id' => $id,
            'categorie_id' => $data['categorie_id'],
            'nom' => $data['nom'],
            'description' => $data['description'] ?: null,
            'prix' => $data['prix'],
            'actif' => $data['actif'] ?? 1
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE produit
            SET deleted_at = CURRENT_TIMESTAMP,
                actif = 0,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        return $stmt->execute(['id' => $id]);
    }

    public function reactiver(int $id): bool
    {
        $stmt = $this->db->prepare("
            UPDATE produit
            SET actif = 1,
                deleted_at = NULL,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NOT NULL
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function findDeleted(): array
    {
        $stmt = $this->db->query("
            SELECT
                p.*,
                c.nom AS categorie_nom
            FROM produit p
            INNER JOIN categorie c
                ON c.id = p.categorie_id
            WHERE p.deleted_at IS NOT NULL
            ORDER BY p.nom
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}