<?php

class DashboardRepository
{
    public const STATUTS_VENTE = ['EN_ATTENTE', 'EN_PREPARATION', 'TERMINEE'];
    public const STATUT_ANNULE = 'ANNULEE';

    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function totaux(string $debut, string $fin, bool $annulees = false): array
    {
        $sql = "
            SELECT
                COUNT(*) AS nombre,
                COALESCE(SUM(t.montant), 0) AS montant
            FROM (
                SELECT
                    c.id,
                    COALESCE(SUM(l.sous_total), 0) AS montant
                FROM commande c
                INNER JOIN statut_commande s ON s.id = c.statut_id
                LEFT JOIN ligne_commande l ON l.commande_id = c.id
                WHERE " . $this->filtrePeriode() . "
                  AND " . ($annulees ? $this->conditionAnnule() : $this->conditionVente()) . "
                GROUP BY c.id
            ) t
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['debut' => $debut, 'fin' => $fin]);
        $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

        return [
            'nombre' => (int) $ligne['nombre'],
            'montant' => (float) $ligne['montant'],
        ];
    }

    public function produitsLesPlusVendus(string $debut, string $fin, int $limite = 5): array
    {
        $sql = "
            SELECT
                COALESCE(p.nom, MAX(l.nom_produit)) AS nom,
                SUM(l.quantite) AS quantite,
                SUM(l.sous_total) AS montant
            FROM ligne_commande l
            INNER JOIN commande c ON c.id = l.commande_id
            INNER JOIN statut_commande s ON s.id = c.statut_id
            LEFT JOIN produit p ON p.id = l.produit_id
            WHERE " . $this->filtrePeriode() . "
              AND " . $this->conditionVente() . "
            GROUP BY COALESCE('id:' || l.produit_id, 'nom:' || l.nom_produit)
            ORDER BY quantite DESC, montant DESC, nom ASC
            LIMIT :limite
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':debut', $debut);
        $stmt->bindValue(':fin', $fin);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->execute();

        return array_map(fn($p) => [
            'nom' => $p['nom'],
            'quantite' => (int) $p['quantite'],
            'montant' => (float) $p['montant'],
        ], $stmt->fetchAll(PDO::FETCH_ASSOC));
    }

    public function ventesParJour(string $debut, string $fin): array
    {
        $sql = "
            SELECT
                date(c.date_commande) AS jour,
                COUNT(DISTINCT c.id) AS nombre,
                COALESCE(SUM(l.sous_total), 0) AS montant
            FROM commande c
            INNER JOIN statut_commande s ON s.id = c.statut_id
            LEFT JOIN ligne_commande l ON l.commande_id = c.id
            WHERE " . $this->filtrePeriode() . "
              AND " . $this->conditionVente() . "
            GROUP BY jour
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['debut' => $debut, 'fin' => $fin]);

        $resultat = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ligne) {
            $resultat[$ligne['jour']] = [
                'nombre' => (int) $ligne['nombre'],
                'montant' => (float) $ligne['montant'],
            ];
        }

        return $resultat;
    }

    private function filtrePeriode(): string
    {
        return "c.deleted_at IS NULL
                  AND date(c.date_commande) >= :debut
                  AND date(c.date_commande) < :fin";
    }

    private function conditionVente(): string
    {
        $codes = array_map(fn($code) => $this->db->quote($code), self::STATUTS_VENTE);

        return 's.code IN (' . implode(', ', $codes) . ')';
    }

    private function conditionAnnule(): string
    {
        return 's.code = ' . $this->db->quote(self::STATUT_ANNULE);
    }
}