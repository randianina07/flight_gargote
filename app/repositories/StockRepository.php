<?php

class StockRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(string $recherche = '', string $etat = '', string $tri = 'nom', string $ordre = 'ASC', int $limite = 20, int $decalage = 0): array
    {
        $colonnes = ['nom' => 'p.nom', 'quantite' => 's.quantite', 'categorie' => 'c.nom', 'date' => 's.updated_at'];
        $colonne = $colonnes[$tri] ?? 'p.nom';
        $direction = strtoupper($ordre) === 'DESC' ? 'DESC' : 'ASC';
        $sql = "SELECT s.id AS stock_id, s.produit_id, s.quantite, s.seuil_alerte, s.updated_at,
                       p.nom AS produit_nom, p.prix, c.nom AS categorie_nom,
                       CASE WHEN s.quantite = 0 THEN 'RUPTURE'
                            WHEN s.quantite <= s.seuil_alerte THEN 'FAIBLE' ELSE 'NORMAL' END AS etat
                FROM stock s INNER JOIN produit p ON p.id=s.produit_id
                INNER JOIN categorie c ON c.id=p.categorie_id
                WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL
                  AND (p.nom LIKE :recherche_produit OR c.nom LIKE :recherche_categorie)";
        if ($etat === 'RUPTURE') $sql .= ' AND s.quantite = 0';
        elseif ($etat === 'FAIBLE') $sql .= ' AND s.quantite > 0 AND s.quantite <= s.seuil_alerte';
        elseif ($etat === 'NORMAL') $sql .= ' AND s.quantite > s.seuil_alerte';
        $sql .= " ORDER BY {$colonne} {$direction} LIMIT :limite OFFSET :decalage";
        $stmt = $this->db->prepare($sql);
        $valeurRecherche = '%' . $recherche . '%';
        $stmt->bindValue(':recherche_produit', $valeurRecherche, PDO::PARAM_STR);
        $stmt->bindValue(':recherche_categorie', $valeurRecherche, PDO::PARAM_STR);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(string $recherche = '', string $etat = ''): int
    {
        $sql = "SELECT COUNT(*) FROM stock s INNER JOIN produit p ON p.id=s.produit_id
                INNER JOIN categorie c ON c.id=p.categorie_id
                WHERE p.deleted_at IS NULL AND c.deleted_at IS NULL
                  AND (p.nom LIKE :recherche_produit OR c.nom LIKE :recherche_categorie)";
        if ($etat === 'RUPTURE') $sql .= ' AND s.quantite = 0';
        elseif ($etat === 'FAIBLE') $sql .= ' AND s.quantite > 0 AND s.quantite <= s.seuil_alerte';
        elseif ($etat === 'NORMAL') $sql .= ' AND s.quantite > s.seuil_alerte';
        $stmt = $this->db->prepare($sql);
        $valeurRecherche = '%' . $recherche . '%';
        $stmt->execute([
            'recherche_produit' => $valeurRecherche,
            'recherche_categorie' => $valeurRecherche
        ]);
        return (int) $stmt->fetchColumn();
    }

    public function findByProduitId(int $produitId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                s.*,
                p.nom AS produit_nom,
                p.prix,
                c.nom AS categorie_nom
            FROM stock s
            INNER JOIN produit p ON p.id = s.produit_id
            INNER JOIN categorie c ON c.id = p.categorie_id
            WHERE s.produit_id = :id
              AND p.deleted_at IS NULL
        ");

        $stmt->execute(['id' => $produitId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function findProduit(int $produitId): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, nom
            FROM produit
            WHERE id = :id
              AND deleted_at IS NULL
              AND actif = 1
        ");

        $stmt->execute(['id' => $produitId]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function updateSeuil(int $produitId, int $seuil): bool
    {
        $stmt = $this->db->prepare("
            UPDATE stock
            SET seuil_alerte = :seuil,
                updated_at = CURRENT_TIMESTAMP
            WHERE produit_id = :produit_id
        ");

        return $stmt->execute([
            'seuil' => $seuil,
            'produit_id' => $produitId
        ]);
    }

    public function enregistrerMouvement(
        int $produitId,
        int $utilisateurId,
        string $type,
        int $quantite,
        ?string $motif
    ): void {
        try {
            $this->db->beginTransaction();

            // Récupération et verrouillage logique du stock
            $stmt = $this->db->prepare("
                SELECT quantite
                FROM stock
                WHERE produit_id = :produit_id
            ");

            $stmt->execute(['produit_id' => $produitId]);

            $stock = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$stock) {
                throw new RuntimeException(
                    'Aucune ligne de stock trouvée pour ce produit.'
                );
            }

            $avant = (int) $stock['quantite'];

            if ($type === 'ENTREE') {
                $apres = $avant + $quantite;
            } elseif ($type === 'SORTIE') {
                if ($quantite > $avant) {
                    throw new RuntimeException(
                        'Stock insuffisant. Quantité disponible : ' . $avant
                    );
                }

                $apres = $avant - $quantite;
            } else {
                throw new RuntimeException('Type de mouvement invalide.');
            }

            // Mise à jour du stock
            $update = $this->db->prepare("
                UPDATE stock
                SET quantite = :quantite,
                    updated_at = CURRENT_TIMESTAMP
                WHERE produit_id = :produit_id
            ");

            $update->execute([
                'quantite' => $apres,
                'produit_id' => $produitId
            ]);

            // Enregistrement de l'historique
            $insert = $this->db->prepare("
                INSERT INTO mouvement_stock (
                    produit_id,
                    utilisateur_id,
                    type_mouvement,
                    quantite,
                    quantite_avant,
                    quantite_apres,
                    motif
                ) VALUES (
                    :produit_id,
                    :utilisateur_id,
                    :type,
                    :quantite,
                    :avant,
                    :apres,
                    :motif
                )
            ");

            $insert->execute([
                'produit_id' => $produitId,
                'utilisateur_id' => $utilisateurId,
                'type' => $type,
                'quantite' => $quantite,
                'avant' => $avant,
                'apres' => $apres,
                'motif' => $motif
            ]);

            $this->db->commit();

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function findHistorique(
        string $recherche = '',
        int $limite = 30,
        int $decalage = 0
    ): array {
        $stmt = $this->db->prepare("
            SELECT
                m.*,
                p.nom AS produit_nom,
                u.nom AS utilisateur_nom,
                u.prenom AS utilisateur_prenom
            FROM mouvement_stock m
            INNER JOIN produit p ON p.id = m.produit_id
            INNER JOIN users u ON u.id = m.utilisateur_id
            WHERE p.nom LIKE :recherche
            ORDER BY m.date_mouvement DESC, m.id DESC
            LIMIT :limite OFFSET :decalage
        ");

        $stmt->bindValue(
            ':recherche',
            '%' . $recherche . '%',
            PDO::PARAM_STR
        );
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countHistorique(string $recherche = ''): int
    {
        $stmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM mouvement_stock m
            INNER JOIN produit p ON p.id = m.produit_id
            WHERE p.nom LIKE :recherche
        ");

        $stmt->execute([
            'recherche' => '%' . $recherche . '%'
        ]);

        return (int) $stmt->fetchColumn();
    }
}