<?php

class CommandeService
{
    private CommandeRepository $repository;

    public function __construct(CommandeRepository $repository)
    {
        $this->repository = $repository;
    }

    public function getAll(bool $gestionnaire, int $utilisateurId, string $recherche = '', string $statut = '', string $dateDu = '', string $dateAu = '', string $tri = 'date', string $ordre = 'DESC', int $limite = 20, int $decalage = 0): array
    {
        return $this->repository->findAll($gestionnaire, $utilisateurId, $recherche, $statut, $dateDu, $dateAu, $tri, $ordre, $limite, $decalage);
    }

    public function compterAll(bool $gestionnaire, int $utilisateurId, string $recherche = '', string $statut = '', string $dateDu = '', string $dateAu = ''): int
    {
        return $this->repository->countAll($gestionnaire, $utilisateurId, $recherche, $statut, $dateDu, $dateAu);
    }

    public function getById(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function getLignes(int $id): array
    {
        return $this->repository->getLignes($id);
    }

    public function getProduits(): array
    {
        return $this->repository->getProduits();
    }

    public function getProduit(int $id): ?array
    {
        return $this->repository->getProduit($id);
    }

    public function getClients(): array
    {
        return $this->repository->getClients();
    }

    public function getStatuts(): array
    {
        return $this->repository->getStatuts();
    }

    public function getHistorique(int $id): array
    {
        return $this->repository->getHistorique($id);
    }

    private function preparerLignes(
        array $lignes,
        ?int $commandeId = null
    ): array {
        if (empty($lignes)) {
            throw new RuntimeException(
                'Une commande doit contenir au moins un produit.'
            );
        }

        $anciennesQuantites = [];

        if ($commandeId !== null) {
            foreach ($this->repository->getLignes($commandeId) as $ancienneLigne) {
                $produitId = (int) $ancienneLigne['produit_id'];

                if ($produitId > 0) {
                    $anciennesQuantites[$produitId] =
                        ($anciennesQuantites[$produitId] ?? 0)
                        + (int) $ancienneLigne['quantite'];
                }
            }
        }

        $resultat = [];
        $totalParProduit = [];

        foreach ($lignes as $ligne) {
            $produitId = (int) ($ligne['produit_id'] ?? 0);

            $quantite = filter_var(
                $ligne['quantite'] ?? null,
                FILTER_VALIDATE_INT
            );

            if (
                $produitId <= 0
                || $quantite === false
                || $quantite <= 0
            ) {
                throw new RuntimeException('Produit ou quantité invalide.');
            }

            $produit = $this->repository->getProduit($produitId);

            if (!$produit) {
                throw new RuntimeException(
                    'Un des produits sélectionnés est introuvable ou indisponible.'
                );
            }

            $totalParProduit[$produitId] =
                ($totalParProduit[$produitId] ?? 0) + $quantite;

            $stockDisponible = (int) $produit['stock']
                + ($anciennesQuantites[$produitId] ?? 0);

            if ($totalParProduit[$produitId] > $stockDisponible) {
                throw new RuntimeException(
                    'Stock insuffisant pour '
                    . $produit['nom']
                    . '. Stock disponible : '
                    . $stockDisponible
                );
            }

            $resultat[] = [
                'produit_id' => $produitId,
                'nom_produit' => $produit['nom'],
                'quantite' => $quantite,
                'prix_unitaire' => (float) $produit['prix'],
                'sous_total' => $quantite * (float) $produit['prix']
            ];
        }

        return $resultat;
    }


    private function preparerCommande(
        array $data,
        int $utilisateurId
    ): array {
        $clientId = isset($data['client_id']) && $data['client_id'] !== ''
            ? (int) $data['client_id']
            : null;

        if ($clientId !== null && $clientId <= 0) {
            throw new RuntimeException('Client invalide.');
        }

        $dateCommande = trim(
            $data['date_commande'] ?? date('Y-m-d')
        );

        $date = DateTime::createFromFormat('Y-m-d', $dateCommande);

        if (
            !$date
            || $date->format('Y-m-d') !== $dateCommande
        ) {
            throw new RuntimeException('La date de commande est invalide.');
        }

        return [
            'client_id' => $clientId,
            'utilisateur_id' => $utilisateurId,
            'date_commande' => $dateCommande,
            'commentaire' => trim($data['commentaire'] ?? '') ?: null
        ];
    }


    public function creer(array $data, int $utilisateurId): array
    {
        try {
            $lignes = $this->preparerLignes(
                $data['lignes'] ?? []
            );

            $commande = $this->preparerCommande(
                $data,
                $utilisateurId
            );

            $statut = $this->repository->getStatutByCode('EN_ATTENTE');
            

            if (!$statut) {
                throw new RuntimeException(
                    'Le statut EN_ATTENTE est absent de la table statut_commande.'
                );
            }

            $commande['statut_id'] = (int) $statut['id'];
            $commande['total'] = array_sum(
                array_column($lignes, 'sous_total')
            );

            $id = $this->repository->create($commande, $lignes);

            return [
                'success' => true,
                'id' => $id,
                'message' => 'Commande créée avec succès.'
            ];

        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

  
    public function modifier(
        int $id,
        array $data,
        int $utilisateurId
    ): array {
        $commandeExistante = $this->repository->findById($id);

        if (!$commandeExistante) {
            return [
                'success' => false,
                'message' => 'Commande introuvable.'
            ];
        }

        if ($commandeExistante['statut_code'] !== 'EN_ATTENTE') {
            return [
                'success' => false,
                'message' => 'Seules les commandes en attente peuvent être modifiées.'
            ];
        }

        try {
            $lignes = $this->preparerLignes(
                $data['lignes'] ?? [],
                $id
            );

            $commande = $this->preparerCommande(
                $data,
                $utilisateurId
            );

            $commande['total'] = array_sum(
                array_column($lignes, 'sous_total')
            );

            $this->repository->update(
                $id,
                $commande,
                $lignes,
                $utilisateurId
            );

            return [
                'success' => true,
                'message' => 'Commande modifiée avec succès.'
            ];

        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function changerStatut(
        int $id,
        int $statutId,
        int $utilisateurId,
        ?string $commentaire = null,
        string $role = ''
    ): array {
        // La règle est vérifiée dans le service, même si le contrôleur est contourné.
        if (!in_array($role, ['GESTIONNAIRE', 'ADMINISTRATEUR'], true)) {
            return [
                'success' => false,
                'message' => 'Seuls un gestionnaire ou un administrateur peuvent changer le statut.'
            ];
        }

        $commande = $this->repository->findById($id);

        if (!$commande) {
            return [
                'success' => false,
                'message' => 'Commande introuvable.'
            ];
        }

        try {
            $nouveauStatut = $this->repository->getStatutById($statutId);

            if (!$nouveauStatut) {
                throw new RuntimeException('Statut invalide.');
            }

            $codeActuel = $commande['statut_code'];
            $codeNouveau = $nouveauStatut['code'];

            $transitions = [
                'EN_ATTENTE' => ['EN_PREPARATION', 'ANNULEE'],
                'EN_PREPARATION' => ['TERMINEE', 'ANNULEE'],
                'TERMINEE' => [],
                'ANNULEE' => []
            ];

            if (
                !isset($transitions[$codeActuel])
                || !in_array($codeNouveau, $transitions[$codeActuel], true)
            ) {
                throw new RuntimeException(
                    'Ce changement de statut n’est pas autorisé.'
                );
            }

            $this->repository->changeStatut(
                $id,
                $statutId,
                $utilisateurId,
                $commentaire
            );

            return [
                'success' => true,
                'message' => 'Statut de la commande modifié.'
            ];

        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
    public function creerDepuisObjet(
    Commande $commande,
    int $utilisateurId
): array {

    if (empty($commande->getLignes())) {
        return [
            'success' => false,
            'message' => 'Une commande doit contenir au moins un produit.'
        ];
    }


    $data = [
        'client_id' => $commande->getClientId(),
        'date_commande' => $commande->getDateCommande(),
        'commentaire' => $commande->getCommentaire(),
        'lignes' => []
    ];

    foreach ($commande->getLignes() as $ligne) {
        $data['lignes'][] = [
            'produit_id' => $ligne->getProduitId(),
            'quantite' => $ligne->getQuantite()
        ];
    }

    return $this->creer($data,$utilisateurId);
}
}