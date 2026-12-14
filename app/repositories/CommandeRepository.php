<?php

class CommandeRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function findAll(bool $gestionnaire, int $utilisateurId, string $recherche = '', string $statut = '', string $dateDu = '', string $dateAu = '', string $tri = 'date', string $ordre = 'DESC', int $limite = 20, int $decalage = 0): array
    {
        $sql = "
            SELECT
                co.*,
                c.nom AS client_nom,
                c.prenom AS client_prenom,
                u.nom AS utilisateur_nom,
                u.prenom AS utilisateur_prenom,
                sc.code AS statut_code,
                sc.libelle AS statut_libelle
            FROM commande co
            LEFT JOIN client c ON c.id = co.client_id
            INNER JOIN users u ON u.id = co.utilisateur_id
            INNER JOIN statut_commande sc ON sc.id = co.statut_id
            WHERE co.deleted_at IS NULL
        ";

        $params = [];

        if (!$gestionnaire) {
            $sql .= " AND co.utilisateur_id = :utilisateur_id";
            $params['utilisateur_id'] = $utilisateurId;
        }

        if ($recherche !== '') { $sql .= ' AND (co.numero LIKE :recherche OR c.nom LIKE :recherche OR c.prenom LIKE :recherche)'; $params['recherche'] = '%' . $recherche . '%'; }
        if ($statut !== '') { $sql .= ' AND sc.code = :statut'; $params['statut'] = $statut; }
        if ($dateDu !== '') { $sql .= ' AND date(co.date_commande) >= :date_du'; $params['date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(co.date_commande) <= :date_au'; $params['date_au'] = $dateAu; }
        $colonnes = ['date' => 'co.date_commande', 'numero' => 'co.numero', 'total' => 'co.total', 'statut' => 'sc.libelle'];
        $colonne = $colonnes[$tri] ?? 'co.date_commande';
        $direction = strtoupper($ordre) === 'ASC' ? 'ASC' : 'DESC';
        $sql .= " ORDER BY {$colonne} {$direction}, co.id DESC LIMIT :limite OFFSET :decalage";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);
        foreach ($params as $cle => $valeur) { $stmt->bindValue(':' . $cle, $valeur); }
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function countAll(bool $gestionnaire, int $utilisateurId, string $recherche = '', string $statut = '', string $dateDu = '', string $dateAu = ''): int
    {
        $sql = "SELECT COUNT(*) FROM commande co LEFT JOIN client c ON c.id=co.client_id
                INNER JOIN statut_commande sc ON sc.id=co.statut_id WHERE co.deleted_at IS NULL";
        $params = [];
        if (!$gestionnaire) { $sql .= ' AND co.utilisateur_id = :utilisateur_id'; $params['utilisateur_id'] = $utilisateurId; }
        if ($recherche !== '') { $sql .= ' AND (co.numero LIKE :recherche OR c.nom LIKE :recherche OR c.prenom LIKE :recherche)'; $params['recherche'] = '%' . $recherche . '%'; }
        if ($statut !== '') { $sql .= ' AND sc.code = :statut'; $params['statut'] = $statut; }
        if ($dateDu !== '') { $sql .= ' AND date(co.date_commande) >= :date_du'; $params['date_du'] = $dateDu; }
        if ($dateAu !== '') { $sql .= ' AND date(co.date_commande) <= :date_au'; $params['date_au'] = $dateAu; }
        $stmt = $this->db->prepare($sql); $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public function findById(int $id): ?array
    {
        $sql = "
            SELECT
                co.*,
                c.nom AS client_nom,
                c.prenom AS client_prenom,
                c.telephone AS client_telephone,
                c.email AS client_email,
                u.nom AS utilisateur_nom,
                u.prenom AS utilisateur_prenom,
                sc.code AS statut_code,
                sc.libelle AS statut_libelle
            FROM commande co
            LEFT JOIN client c ON c.id = co.client_id
            INNER JOIN users u ON u.id = co.utilisateur_id
            INNER JOIN statut_commande sc ON sc.id = co.statut_id
            WHERE co.id = :id
              AND co.deleted_at IS NULL
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getLignes(int $commandeId): array
    {
        $sql = "
            SELECT
                lc.*,
                p.nom AS produit_nom_actuel
            FROM ligne_commande lc
            LEFT JOIN produit p ON p.id = lc.produit_id
            WHERE lc.commande_id = :commande_id
            ORDER BY lc.id
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['commande_id' => $commandeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatuts(): array
    {
        $stmt = $this->db->query("
            SELECT id, code, libelle, ordre
            FROM statut_commande
            WHERE actif = 1
            ORDER BY ordre, libelle
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStatutByCode(string $code): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, code, libelle
            FROM statut_commande
            WHERE code = :code
              AND actif = 1
            LIMIT 1
        ");

        $stmt->execute(['code' => $code]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getStatutById(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT id, code, libelle
            FROM statut_commande
            WHERE id = :id
              AND actif = 1
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

 
    public function getProduits(): array
    {
        $stmt = $this->db->query("
            SELECT
                p.id,
                p.nom,
                p.prix,
                p.actif,
                COALESCE(s.quantite, 0) AS stock
            FROM produit p
            LEFT JOIN stock s ON s.produit_id = p.id
            WHERE p.deleted_at IS NULL
              AND p.actif = 1
            ORDER BY p.nom
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getProduit(int $id): ?array
    {
        $stmt = $this->db->prepare("
            SELECT
                p.id,
                p.nom,
                p.prix,
                p.actif,
                COALESCE(s.quantite, 0) AS stock
            FROM produit p
            LEFT JOIN stock s ON s.produit_id = p.id
            WHERE p.id = :id
              AND p.deleted_at IS NULL
              AND p.actif = 1
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getClients(): array
    {
        $stmt = $this->db->query("
            SELECT id, nom, prenom, telephone
            FROM client
            ORDER BY nom, prenom
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getNextNumero(): string
    {
        $stmt = $this->db->query("
            SELECT COALESCE(MAX(id), 0)
            FROM commande
        ");

        $numero = (int) $stmt->fetchColumn() + 1;

        return 'CMD-' . date('Y') . '-' . str_pad(
            (string) $numero,
            5,
            '0',
            STR_PAD_LEFT
        );
    }

    public function create(array $commande, array $lignes): int
    {
        try {
            $this->db->beginTransaction();

            $stmt = $this->db->prepare("
                INSERT INTO commande (
                    numero,
                    client_id,
                    utilisateur_id,
                    statut_id,
                    date_commande,
                    total,
                    commentaire
                )
                VALUES (
                    :numero,
                    :client_id,
                    :utilisateur_id,
                    :statut_id,
                    :date_commande,
                    :total,
                    :commentaire
                )
            ");

            $stmt->execute([
                'numero' => $this->getNextNumero(),
                'client_id' => $commande['client_id'],
                'utilisateur_id' => $commande['utilisateur_id'],
                'statut_id' => $commande['statut_id'],
                'date_commande' => $commande['date_commande'],
                'total' => $commande['total'],
                'commentaire' => $commande['commentaire']
            ]);

            $commandeId = (int) $this->db->lastInsertId();

            foreach ($lignes as $ligne) {
                $this->appliquerMouvementStock(
                    (int) $ligne['produit_id'],
                    (int) $commande['utilisateur_id'],
                    'SORTIE',
                    (int) $ligne['quantite'],
                    'Commande ' . $this->getNumeroById($commandeId)
                );
            }

            $this->insertLignes($commandeId, $lignes);

            $this->insertHistorique(
                $commandeId,
                null,
                (int) $commande['statut_id'],
                (int) $commande['utilisateur_id'],
                'Création de la commande'
            );

            $this->db->commit();

            return $commandeId;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }


    public function update(
        int $id,
        array $commande,
        array $lignes,
        int $utilisateurId
    ): bool {
        try {
            $this->db->beginTransaction();

            $ancienneCommande = $this->findById($id);

            if (!$ancienneCommande) {
                throw new RuntimeException('Commande introuvable.');
            }

            if ($ancienneCommande['statut_code'] !== 'EN_ATTENTE') {
                throw new RuntimeException(
                    'Seules les commandes en attente peuvent être modifiées.'
                );
            }

            $anciennesLignes = $this->getLignes($id);

 
            foreach ($anciennesLignes as $ligne) {
                if ($ligne['produit_id'] !== null) {
                    $this->appliquerMouvementStock(
                        (int) $ligne['produit_id'],
                        $utilisateurId,
                        'ENTREE',
                        (int) $ligne['quantite'],
                        'Restitution avant modification de la commande '
                            . $ancienneCommande['numero']
                    );
                }
            }

            foreach ($lignes as $ligne) {
                $this->appliquerMouvementStock(
                    (int) $ligne['produit_id'],
                    $utilisateurId,
                    'SORTIE',
                    (int) $ligne['quantite'],
                    'Modification de la commande '
                        . $ancienneCommande['numero']
                );
            }

            $stmt = $this->db->prepare("
                UPDATE commande
                SET client_id = :client_id,
                    date_commande = :date_commande,
                    total = :total,
                    commentaire = :commentaire,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
                  AND deleted_at IS NULL
            ");

            $stmt->execute([
                'id' => $id,
                'client_id' => $commande['client_id'],
                'date_commande' => $commande['date_commande'],
                'total' => $commande['total'],
                'commentaire' => $commande['commentaire']
            ]);

            $stmt = $this->db->prepare("
                DELETE FROM ligne_commande
                WHERE commande_id = :commande_id
            ");

            $stmt->execute(['commande_id' => $id]);

            $this->insertLignes($id, $lignes);

            $this->db->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

  
    public function changeStatut(
        int $id,
        int $nouveauStatutId,
        int $utilisateurId,
        ?string $commentaire = null
    ): bool {
        try {
            $this->db->beginTransaction();

            $commande = $this->findById($id);

            if (!$commande) {
                throw new RuntimeException('Commande introuvable.');
            }

            $ancienStatutId = (int) $commande['statut_id'];
            $nouveauStatut = $this->getStatutById($nouveauStatutId);

            if (!$nouveauStatut) {
                throw new RuntimeException('Statut invalide.');
            }

            if ($nouveauStatut['code'] === 'ANNULEE') {
                $lignes = $this->getLignes($id);

                foreach ($lignes as $ligne) {
                    if ($ligne['produit_id'] !== null) {
                        $this->appliquerMouvementStock(
                            (int) $ligne['produit_id'],
                            $utilisateurId,
                            'ENTREE',
                            (int) $ligne['quantite'],
                            'Annulation de la commande ' . $commande['numero']
                        );
                    }
                }
            }

            $stmt = $this->db->prepare("
                UPDATE commande
                SET statut_id = :statut_id,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
            ");

            $stmt->execute([
                'statut_id' => $nouveauStatutId,
                'id' => $id
            ]);

            $this->insertHistorique(
                $id,
                $ancienStatutId,
                $nouveauStatutId,
                $utilisateurId,
                $commentaire
            );

            $this->db->commit();

            return true;

        } catch (Throwable $e) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $e;
        }
    }

    public function getHistorique(int $commandeId): array
    {
        $stmt = $this->db->prepare("
            SELECT
                h.*,
                sa.libelle AS ancien_statut,
                sn.libelle AS nouveau_statut,
                u.nom AS utilisateur_nom,
                u.prenom AS utilisateur_prenom
            FROM historique_statut_commande h
            LEFT JOIN statut_commande sa
                ON sa.id = h.ancien_statut_id
            INNER JOIN statut_commande sn
                ON sn.id = h.nouveau_statut_id
            INNER JOIN users u
                ON u.id = h.utilisateur_id
            WHERE h.commande_id = :commande_id
            ORDER BY h.date_changement DESC, h.id DESC
        ");

        $stmt->execute(['commande_id' => $commandeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function getNumeroById(int $id): string
    {
        $stmt = $this->db->prepare("
            SELECT numero
            FROM commande
            WHERE id = :id
        ");

        $stmt->execute(['id' => $id]);

        return (string) $stmt->fetchColumn();
    }

  
    private function insertLignes(int $commandeId, array $lignes): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO ligne_commande (
                commande_id,
                produit_id,
                nom_produit,
                quantite,
                prix_unitaire,
                sous_total
            )
            VALUES (
                :commande_id,
                :produit_id,
                :nom_produit,
                :quantite,
                :prix_unitaire,
                :sous_total
            )
        ");

        foreach ($lignes as $ligne) {
            $stmt->execute([
                'commande_id' => $commandeId,
                'produit_id' => $ligne['produit_id'],
                'nom_produit' => $ligne['nom_produit'],
                'quantite' => $ligne['quantite'],
                'prix_unitaire' => $ligne['prix_unitaire'],
                'sous_total' => $ligne['sous_total']
            ]);
        }
    }

 
    private function insertHistorique(
        int $commandeId,
        ?int $ancienStatutId,
        int $nouveauStatutId,
        int $utilisateurId,
        ?string $commentaire
    ): void {
        $stmt = $this->db->prepare("
            INSERT INTO historique_statut_commande (
                commande_id,
                ancien_statut_id,
                nouveau_statut_id,
                utilisateur_id,
                commentaire
            )
            VALUES (
                :commande_id,
                :ancien_statut_id,
                :nouveau_statut_id,
                :utilisateur_id,
                :commentaire
            )
        ");

        $stmt->execute([
            'commande_id' => $commandeId,
            'ancien_statut_id' => $ancienStatutId,
            'nouveau_statut_id' => $nouveauStatutId,
            'utilisateur_id' => $utilisateurId,
            'commentaire' => $commentaire
        ]);
    }


    private function appliquerMouvementStock(
        int $produitId,
        int $utilisateurId,
        string $type,
        int $quantite,
        ?string $motif
    ): void {
        $stmt = $this->db->prepare("
            SELECT quantite
            FROM stock
            WHERE produit_id = :produit_id
        ");

        $stmt->execute(['produit_id' => $produitId]);

        $quantiteAvant = $stmt->fetchColumn();

        if ($quantiteAvant === false) {
            throw new RuntimeException(
                'Aucune ligne de stock trouvée pour le produit ' . $produitId
            );
        }

        $quantiteAvant = (int) $quantiteAvant;

        if ($type === 'SORTIE') {
            if ($quantiteAvant < $quantite) {
                throw new RuntimeException(
                    'Stock insuffisant pour le produit '
                    . $produitId
                    . '. Disponible : '
                    . $quantiteAvant
                );
            }

            $quantiteApres = $quantiteAvant - $quantite;

        } elseif ($type === 'ENTREE') {
            $quantiteApres = $quantiteAvant + $quantite;

        } else {
            throw new RuntimeException('Type de mouvement invalide.');
        }

        $stmt = $this->db->prepare("
            UPDATE stock
            SET quantite = :quantite,
                updated_at = CURRENT_TIMESTAMP
            WHERE produit_id = :produit_id
        ");

        $stmt->execute([
            'quantite' => $quantiteApres,
            'produit_id' => $produitId
        ]);

        $stmt = $this->db->prepare("
            INSERT INTO mouvement_stock (
                produit_id,
                utilisateur_id,
                type_mouvement,
                quantite,
                quantite_avant,
                quantite_apres,
                motif
            )
            VALUES (
                :produit_id,
                :utilisateur_id,
                :type_mouvement,
                :quantite,
                :quantite_avant,
                :quantite_apres,
                :motif
            )
        ");

        $stmt->execute([
            'produit_id' => $produitId,
            'utilisateur_id' => $utilisateurId,
            'type_mouvement' => $type,
            'quantite' => $quantite,
            'quantite_avant' => $quantiteAvant,
            'quantite_apres' => $quantiteApres,
            'motif' => $motif
        ]);
    }
}