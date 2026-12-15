<?php

class StockService
{
    private StockRepository $repository;

    public function __construct(StockRepository $repository)
    {
        $this->repository = $repository;
    }

    public function obtenirStocks(string $recherche = '', string $etat = '', string $tri = 'nom', string $ordre = 'ASC', int $limite = 20, int $decalage = 0): array
    {
        return $this->repository->findAll(trim($recherche), $etat, $tri, $ordre, $limite, $decalage);
    }

    public function compterStocks(string $recherche = '', string $etat = ''): int
    {
        return $this->repository->countAll(trim($recherche), $etat);
    }

    public function obtenirParProduit(int $produitId): ?array
    {
        return $this->repository->findByProduitId($produitId);
    }

    public function modifierSeuil(int $produitId, array $data): array
    {
        $stock = $this->repository->findByProduitId($produitId);

        if (!$stock) {
            return [
                'success' => false,
                'message' => 'Stock introuvable.'
            ];
        }

        $seuil = filter_var(
            $data['seuil_alerte'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($seuil === false || $seuil < 0) {
            return [
                'success' => false,
                'message' => 'Le seuil doit être un entier positif ou nul.'
            ];
        }

        try {
            $this->repository->updateSeuil($produitId, $seuil);

            return [
                'success' => true,
                'message' => 'Seuil d’alerte modifié avec succès.'
            ];

        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de modifier le seuil.'
            ];
        }
    }

    public function effectuerMouvement(
        int $produitId,
        int $utilisateurId,
        array $data
    ): array {
        $produit = $this->repository->findProduit($produitId);

        if (!$produit) {
            return [
                'success' => false,
                'message' => 'Produit introuvable ou inactif.'
            ];
        }

        $type = strtoupper(trim($data['type_mouvement'] ?? ''));

        if (!in_array($type, ['ENTREE', 'SORTIE'], true)) {
            return [
                'success' => false,
                'message' => 'Type de mouvement invalide.'
            ];
        }

        $quantite = filter_var(
            $data['quantite'] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($quantite === false || $quantite <= 0) {
            return [
                'success' => false,
                'message' => 'La quantité doit être un entier supérieur à zéro.'
            ];
        }

        $motif = trim($data['motif'] ?? '');

        $longueurMotif = function_exists('mb_strlen') ? mb_strlen($motif, 'UTF-8') : strlen($motif);
        if ($longueurMotif > 255) {
            return [
                'success' => false,
                'message' => 'Le motif ne doit pas dépasser 255 caractères.'
            ];
        }

        try {
            $this->repository->enregistrerMouvement(
                $produitId,
                $utilisateurId,
                $type,
                $quantite,
                $motif !== '' ? $motif : null
            );

            return [
                'success' => true,
                'message' => $type === 'ENTREE'
                    ? 'Entrée de stock enregistrée.'
                    : 'Sortie de stock enregistrée.'
            ];

        } catch (Throwable $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function obtenirHistorique(
        string $recherche,
        int $limite,
        int $decalage
    ): array {
        return $this->repository->findHistorique(
            trim($recherche),
            $limite,
            $decalage
        );
    }

    public function compterHistorique(string $recherche): int
    {
        return $this->repository->countHistorique(trim($recherche));
    }
}