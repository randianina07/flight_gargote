<?php

require_once __DIR__ . '/CommandeFille.php';

class Commande
{
    private ?int $id = null;
    private string $numero;
    private ?int $client_id;
    private int $utilisateur_id;
    private int $statut_id;
    private string $date_commande;
    private float $total = 0;
    private ?string $commentaire;

    private array $lignes = [];

 
    public function __construct(
        string $numero = '',
        ?int $client_id = null,
        int $utilisateur_id = 0,
        int $statut_id = 0,
        ?string $date_commande = null,
        ?string $commentaire = null
    ) {
        $this->numero = $numero;
        $this->client_id = $client_id;
        $this->utilisateur_id = $utilisateur_id;
        $this->statut_id = $statut_id;
        $this->date_commande = $date_commande ?? date('Y-m-d');
        $this->commentaire = $commentaire;
    }

    /* =====================================================
       GETTERS ET SETTERS
    ===================================================== */

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getNumero(): string
    {
        return $this->numero;
    }

    public function setNumero(string $numero): void
    {
        $this->numero = trim($numero);
    }

    public function getClientId(): ?int
    {
        return $this->client_id;
    }

    public function setClientId(?int $id): void
    {
        $this->client_id = $id;
    }

    public function getUtilisateurId(): int
    {
        return $this->utilisateur_id;
    }

    public function setUtilisateurId(int $id): void
    {
        $this->utilisateur_id = $id;
    }

    public function getStatutId(): int
    {
        return $this->statut_id;
    }

    public function setStatutId(int $id): void
    {
        $this->statut_id = $id;
    }

    public function getDateCommande(): string
    {
        return $this->date_commande;
    }

    public function setDateCommande(string $date): void
    {
        $this->date_commande = $date;
    }

    public function getTotal(): float
    {
        return $this->total;
    }

    public function getCommentaire(): ?string
    {
        return $this->commentaire;
    }

    public function setCommentaire(?string $commentaire): void
    {
        $this->commentaire = $commentaire;
    }

    public function ajouterLigne(CommandeFille $ligne): void
    {
        $ligne->setCommandeId($this->id ?? 0);
        $this->lignes[] = $ligne;
        $this->calculerTotal();
    }

    public function supprimerLigne(int $index): void
    {
        if (!isset($this->lignes[$index])) {
            throw new InvalidArgumentException('Ligne introuvable.');
        }

        unset($this->lignes[$index]);
        $this->lignes = array_values($this->lignes);

        $this->calculerTotal();
    }

    public function getLignes(): array
    {
        return $this->lignes;
    }

    public function setLignes(array $lignes): void
    {
        foreach ($lignes as $ligne) {
            if (!$ligne instanceof CommandeFille) {
                throw new InvalidArgumentException(
                    'Une ligne doit être une CommandeFille.'
                );
            }
        }

        $this->lignes = $lignes;
        $this->calculerTotal();
    }

    public function calculerTotal(): void
    {
        $this->total = 0;

        foreach ($this->lignes as $ligne) {
            $this->total += $ligne->getSousTotal();
        }
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'numero' => $this->numero,
            'client_id' => $this->client_id,
            'utilisateur_id' => $this->utilisateur_id,
            'statut_id' => $this->statut_id,
            'date_commande' => $this->date_commande,
            'total' => $this->total,
            'commentaire' => $this->commentaire
        ];
    }

  

    public static function lister(
        PDO $db,
        bool $gestionnaire = false,
        int $utilisateurId = 0,
        ?string $statut = null,
        int $limite = 20,
        int $decalage = 0
    ): array {

        $sql = "
            SELECT
                co.*,
                c.nom AS client_nom,
                c.prenom AS client_prenom,
                sc.code AS statut_code,
                sc.libelle AS statut_libelle
            FROM commande co
            LEFT JOIN client c ON c.id = co.client_id
            INNER JOIN statut_commande sc ON sc.id = co.statut_id
            WHERE co.deleted_at IS NULL
        ";

        $params = [];

        if (!$gestionnaire) {
            $sql .= " AND co.utilisateur_id = :utilisateur_id";
            $params['utilisateur_id'] = $utilisateurId;
        }

        if ($statut !== null && $statut !== '') {
            $sql .= " AND sc.code = :statut";
            $params['statut'] = $statut;
        }

        $limite = max(1, min($limite, 100));
        $decalage = max(0, $decalage);

        $sql .= "
            ORDER BY co.date_commande DESC, co.id DESC
            LIMIT :limite OFFSET :decalage
        ";

        $stmt = $db->prepare($sql);

        foreach ($params as $cle => $valeur) {
            $stmt->bindValue(':' . $cle, $valeur);
        }

        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':decalage', $decalage, PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public static function compter(
        PDO $db,
        bool $gestionnaire = true,
        int $utilisateurId = 0,
        ?string $statut = null
    ): int {

        $sql = "
            SELECT COUNT(*)
            FROM commande co
            INNER JOIN statut_commande sc ON sc.id = co.statut_id
            WHERE co.deleted_at IS NULL
        ";

        $params = [];

        if (!$gestionnaire) {
            $sql .= " AND co.utilisateur_id = :utilisateur_id";
            $params['utilisateur_id'] = $utilisateurId;
        }

        if ($statut !== null && $statut !== '') {
            $sql .= " AND sc.code = :statut";
            $params['statut'] = $statut;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }



    public static function trouver(PDO $db, int $id): ?array
    {
        $stmt = $db->prepare("
            SELECT
                co.*,
                c.nom AS client_nom,
                c.prenom AS client_prenom,
                c.telephone AS client_telephone,
                c.email AS client_email,
                sc.code AS statut_code,
                sc.libelle AS statut_libelle,
                u.nom AS utilisateur_nom,
                u.prenom AS utilisateur_prenom
            FROM commande co
            LEFT JOIN client c ON c.id = co.client_id
            INNER JOIN statut_commande sc ON sc.id = co.statut_id
            INNER JOIN users u ON u.id = co.utilisateur_id
            WHERE co.id = :id
              AND co.deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        $commande = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$commande) {
            return null;
        }

        $commande['lignes'] = self::listerLignes($db, $id);

        return $commande;
    }



    public static function listerLignes(PDO $db, int $commandeId): array
    {
        $stmt = $db->prepare("
            SELECT
                lc.*,
                p.nom AS produit_nom_actuel
            FROM ligne_commande lc
            LEFT JOIN produit p ON p.id = lc.produit_id
            WHERE lc.commande_id = :commande_id
            ORDER BY lc.id
        ");

        $stmt->execute(['commande_id' => $commandeId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    

    public static function creer(PDO $db, array $data): int
    {
        if (empty($data['utilisateur_id'])) {
            throw new InvalidArgumentException(
                'Utilisateur obligatoire.'
            );
        }

        $lignes = self::preparerLignes($db, $data['lignes'] ?? []);

        $clientId = !empty($data['client_id'])
            ? (int) $data['client_id']
            : null;

        $utilisateurId = (int) $data['utilisateur_id'];

        $dateCommande = self::validerDate(
            $data['date_commande'] ?? date('Y-m-d')
        );

        $commentaire = trim($data['commentaire'] ?? '') ?: null;

        $total = array_sum(array_column($lignes, 'sous_total'));

        $statut = self::getStatutByCode($db, 'EN_ATTENTE');

        if (!$statut) {
            throw new RuntimeException(
                'Le statut EN_ATTENTE est introuvable.'
            );
        }

        try {
            $db->beginTransaction();

            $numero = self::genererNumero($db);

            $stmt = $db->prepare("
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
                'numero' => $numero,
                'client_id' => $clientId,
                'utilisateur_id' => $utilisateurId,
                'statut_id' => $statut['id'],
                'date_commande' => $dateCommande,
                'total' => $total,
                'commentaire' => $commentaire
            ]);

            $id = (int) $db->lastInsertId();

            foreach ($lignes as $ligne) {
                self::appliquerMouvementStock(
                    $db,
                    $ligne['produit_id'],
                    $utilisateurId,
                    'SORTIE',
                    $ligne['quantite'],
                    'Commande ' . $numero
                );
            }

            self::insererLignes($db, $id, $lignes);

            self::insererHistorique(
                $db,
                $id,
                null,
                (int) $statut['id'],
                $utilisateurId,
                'Création de la commande'
            );

            $db->commit();

            return $id;

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }



    public static function modifier(
    PDO $db,
    int $id,
    array $data,
    ?int $utilisateurId = null
): bool {

    $commande = self::trouver($db, $id);

    if (!$commande) {
        throw new RuntimeException('Commande introuvable.');
    }

    if ($commande['statut_code'] !== 'EN_ATTENTE') {
        throw new RuntimeException(
            'Seules les commandes en attente peuvent être modifiées.'
        );
    }

    // Récupérer les quantités des anciennes lignes.
    $anciennesQuantites = [];

    foreach ($commande['lignes'] as $ancienneLigne) {
        if ($ancienneLigne['produit_id'] !== null) {
            $produitId = (int) $ancienneLigne['produit_id'];

            $anciennesQuantites[$produitId] =
                ($anciennesQuantites[$produitId] ?? 0)
                + (int) $ancienneLigne['quantite'];
        }
    }

    // Préparer les nouvelles lignes en tenant compte
    // des anciennes quantités qui seront restituées.
    $lignes = self::preparerLignes(
        $db,
        $data['lignes'] ?? [],
        $anciennesQuantites
    );

    $clientId = !empty($data['client_id'])
        ? (int) $data['client_id']
        : null;

    $dateCommande = self::validerDate(
        $data['date_commande'] ?? $commande['date_commande']
    );

    $commentaire = trim(
        $data['commentaire'] ?? $commande['commentaire'] ?? ''
    ) ?: null;

    $total = array_sum(array_column($lignes, 'sous_total'));

    // Utilisateur qui effectue réellement la modification.
    // Si non fourni, on conserve le créateur de la commande.
    $utilisateurId = $utilisateurId ?? (int) $commande['utilisateur_id'];

    try {
        $db->beginTransaction();

        // 1. Restituer les anciennes quantités.
        foreach ($commande['lignes'] as $ancienneLigne) {

            if ($ancienneLigne['produit_id'] !== null) {

                self::appliquerMouvementStock(
                    $db,
                    (int) $ancienneLigne['produit_id'],
                    $utilisateurId,
                    'ENTREE',
                    (int) $ancienneLigne['quantite'],
                    'Restitution avant modification de '
                        . $commande['numero']
                );
            }
        }

        // 2. Retirer les nouvelles quantités.
        foreach ($lignes as $ligne) {

            self::appliquerMouvementStock(
                $db,
                (int) $ligne['produit_id'],
                $utilisateurId,
                'SORTIE',
                (int) $ligne['quantite'],
                'Modification de ' . $commande['numero']
            );
        }

        // 3. Modifier la commande.
        $stmt = $db->prepare("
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
            'client_id' => $clientId,
            'date_commande' => $dateCommande,
            'total' => $total,
            'commentaire' => $commentaire,
            'id' => $id
        ]);

        // 4. Supprimer les anciennes lignes.
        $stmt = $db->prepare("
            DELETE FROM ligne_commande
            WHERE commande_id = :commande_id
        ");

        $stmt->execute([
            'commande_id' => $id
        ]);

        // 5. Enregistrer les nouvelles lignes.
        self::insererLignes($db, $id, $lignes);

        $db->commit();

        return true;

    } catch (Throwable $e) {

        if ($db->inTransaction()) {
            $db->rollBack();
        }

        throw $e;
    }
}

    public static function supprimer(PDO $db, int $id): bool
    {
        $commande = self::trouver($db, $id);

        if (!$commande) {
            return false;
        }

        if ($commande['statut_code'] !== 'ANNULEE') {
            throw new RuntimeException(
                'Seules les commandes annulées peuvent être supprimées.'
            );
        }

        $stmt = $db->prepare("
            UPDATE commande
            SET deleted_at = CURRENT_TIMESTAMP,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
              AND deleted_at IS NULL
        ");

        $stmt->execute(['id' => $id]);

        return $stmt->rowCount() > 0;
    }



    public static function changerStatut(
        PDO $db,
        int $id,
        string $nouveauCode,
        int $utilisateurId,
        ?string $commentaire = null
    ): bool {

        $commande = self::trouver($db, $id);

        if (!$commande) {
            throw new RuntimeException('Commande introuvable.');
        }

        $statut = self::getStatutByCode($db, $nouveauCode);

        if (!$statut) {
            throw new RuntimeException('Statut invalide.');
        }

        $transitions = [
            'EN_ATTENTE' => ['EN_PREPARATION', 'ANNULEE'],
            'EN_PREPARATION' => ['TERMINEE', 'ANNULEE'],
            'TERMINEE' => [],
            'ANNULEE' => []
        ];

        $actuel = $commande['statut_code'];

        if (
            !isset($transitions[$actuel])
            || !in_array($nouveauCode, $transitions[$actuel], true)
        ) {
            throw new RuntimeException(
                'Ce changement de statut n’est pas autorisé.'
            );
        }

        try {
            $db->beginTransaction();

            // Si la commande est annulée, restituer le stock.
            if ($nouveauCode === 'ANNULEE') {
                foreach ($commande['lignes'] as $ligne) {
                    if ($ligne['produit_id'] !== null) {
                        self::appliquerMouvementStock(
                            $db,
                            (int) $ligne['produit_id'],
                            $utilisateurId,
                            'ENTREE',
                            (int) $ligne['quantite'],
                            'Annulation de ' . $commande['numero']
                        );
                    }
                }
            }

            $stmt = $db->prepare("
                UPDATE commande
                SET statut_id = :statut_id,
                    updated_at = CURRENT_TIMESTAMP
                WHERE id = :id
                  AND deleted_at IS NULL
            ");

            $stmt->execute([
                'statut_id' => $statut['id'],
                'id' => $id
            ]);

            self::insererHistorique(
                $db,
                $id,
                (int) $commande['statut_id'],
                (int) $statut['id'],
                $utilisateurId,
                $commentaire
            );

            $db->commit();

            return true;

        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }

            throw $e;
        }
    }

    private static function validerDate(string $date): string
    {
        $date = trim($date);

        $objetDate = DateTime::createFromFormat('!Y-m-d', $date);

        if (
            !$objetDate
            || $objetDate->format('Y-m-d') !== $date
        ) {
            throw new InvalidArgumentException(
                'La date doit respecter le format AAAA-MM-JJ.'
            );
        }

        return $date;
    }

   private static function preparerLignes(
    PDO $db,
    array $lignes,
    array $anciennesQuantites = []
): array {

    if (empty($lignes)) {
        throw new InvalidArgumentException(
            'Une commande doit contenir au moins un produit.'
        );
    }

    $resultat = [];
    $quantites = [];
    $produits = [];

    foreach ($lignes as $ligne) {

        $produitId = filter_var(
            $ligne['produit_id'] ?? null,
            FILTER_VALIDATE_INT
        );

        $quantite = filter_var(
            $ligne['quantite'] ?? null,
            FILTER_VALIDATE_INT
        );

        if (
            $produitId === false
            || $produitId <= 0
            || $quantite === false
            || $quantite <= 0
        ) {
            throw new InvalidArgumentException(
                'Produit ou quantité invalide.'
            );
        }

        // Charger chaque produit une seule fois.
        if (!isset($produits[$produitId])) {

            $stmt = $db->prepare("
                SELECT
                    p.id,
                    p.nom,
                    p.prix,
                    COALESCE(s.quantite, 0) AS stock
                FROM produit p
                LEFT JOIN stock s
                    ON s.produit_id = p.id
                WHERE p.id = :id
                  AND p.deleted_at IS NULL
                  AND p.actif = 1
            ");

            $stmt->execute([
                'id' => $produitId
            ]);

            $produit = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$produit) {
                throw new RuntimeException(
                    'Produit introuvable ou indisponible : '
                    . $produitId
                );
            }

            $produits[$produitId] = $produit;
        }

        // Additionner les quantités des produits identiques.
        $quantites[$produitId] =
            ($quantites[$produitId] ?? 0) + $quantite;

        $produit = $produits[$produitId];

        // Stock disponible + anciennes quantités restituées.
        $stockDisponible =
            (int) $produit['stock']
            + (int) ($anciennesQuantites[$produitId] ?? 0);

        if ($quantites[$produitId] > $stockDisponible) {
            throw new RuntimeException(
                'Stock insuffisant pour le produit : '
                . $produit['nom']
                . '. Stock disponible : '
                . $stockDisponible
            );
        }

        $prix = (float) $produit['prix'];

        $resultat[] = [
            'produit_id' => (int) $produitId,
            'nom_produit' => $produit['nom'],
            'quantite' => (int) $quantite,
            'prix_unitaire' => $prix,
            'sous_total' => (int) $quantite * $prix
        ];
    }

    return $resultat;
}
    private static function genererNumero(PDO $db): string
    {
        $stmt = $db->query("
            SELECT COALESCE(MAX(id), 0)
            FROM commande
        ");

        $numero = (int) $stmt->fetchColumn() + 1;

        return 'CMD-' . date('Y') . '-'
            . str_pad((string) $numero, 5, '0', STR_PAD_LEFT);
    }

    private static function getStatutByCode(
        PDO $db,
        string $code
    ): ?array {

        $stmt = $db->prepare("
            SELECT id, code, libelle
            FROM statut_commande
            WHERE code = :code
              AND actif = 1
            LIMIT 1
        ");

        $stmt->execute(['code' => $code]);

        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    private static function insererLignes(
        PDO $db,
        int $commandeId,
        array $lignes
    ): void {

        $stmt = $db->prepare("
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



    private static function insererHistorique(
        PDO $db,
        int $commandeId,
        ?int $ancienStatutId,
        int $nouveauStatutId,
        int $utilisateurId,
        ?string $commentaire
    ): void {

        $stmt = $db->prepare("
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



    private static function appliquerMouvementStock(
        PDO $db,
        int $produitId,
        int $utilisateurId,
        string $type,
        int $quantite,
        ?string $motif
    ): void {

        if ($quantite <= 0) {
            throw new InvalidArgumentException(
                'La quantité doit être positive.'
            );
        }

        $stmt = $db->prepare("
            SELECT quantite
            FROM stock
            WHERE produit_id = :produit_id
        ");

        $stmt->execute(['produit_id' => $produitId]);

        $quantiteAvant = $stmt->fetchColumn();

        if ($quantiteAvant === false) {
            throw new RuntimeException(
                'Aucun stock trouvé pour le produit ' . $produitId
            );
        }

        $quantiteAvant = (int) $quantiteAvant;

        if ($type === 'SORTIE') {
            if ($quantiteAvant < $quantite) {
                throw new RuntimeException(
                    'Stock insuffisant pour le produit ' . $produitId
                );
            }

            $quantiteApres = $quantiteAvant - $quantite;

        } elseif ($type === 'ENTREE') {
            $quantiteApres = $quantiteAvant + $quantite;

        } else {
            throw new InvalidArgumentException(
                'Type de mouvement invalide.'
            );
        }

        $stmt = $db->prepare("
            UPDATE stock
            SET quantite = :quantite,
                updated_at = CURRENT_TIMESTAMP
            WHERE produit_id = :produit_id
        ");

        $stmt->execute([
            'quantite' => $quantiteApres,
            'produit_id' => $produitId
        ]);

        $stmt = $db->prepare("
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