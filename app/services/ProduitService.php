<?php

class ProduitService
{
    private ProduitRepository $repository;

    public function __construct(ProduitRepository $repository)
    {
        $this->repository = $repository;
    }

    public function rechercher(
        string $recherche,
        ?int $categorieId,
        int $limite,
        int $decalage
    ): array {
        return $this->repository->findAll(
            trim($recherche),
            $categorieId,
            $limite,
            $decalage
        );
    }

    public function compter(
        string $recherche,
        ?int $categorieId
    ): int {
        return $this->repository->countAll(
            trim($recherche),
            $categorieId
        );
    }

    public function obtenirParId(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function obtenirCategories(): array
    {
        return $this->repository->findCategories();
    }

    private function valider(array $data): array
    {
        $nom = trim($data['nom'] ?? '');
        $description = trim($data['description'] ?? '');

        $categorieId = (int) ($data['categorie_id'] ?? 0);
        $prix = $data['prix'] ?? '';
        $stock = $data['stock'] ?? '';
        $seuilStock = $data['seuil_stock'] ?? '';

        $disponible = isset($data['disponible'])
            ? (int) $data['disponible']
            : 0;

        if ($nom === '') {
            return [
                'success' => false,
                'message' => 'Le nom du produit est obligatoire.'
            ];
        }

        if (mb_strlen($nom) > 150) {
            return [
                'success' => false,
                'message' => 'Le nom ne doit pas dépasser 150 caractères.'
            ];
        }

        if (!$this->repository->categorieExiste($categorieId)) {
            return [
                'success' => false,
                'message' => 'Veuillez sélectionner une catégorie valide.'
            ];
        }

        if (!is_numeric($prix) || (float) $prix < 0) {
            return [
                'success' => false,
                'message' => 'Le prix doit être un nombre positif ou nul.'
            ];
        }

        if (
            filter_var($stock, FILTER_VALIDATE_INT) === false
            || (int) $stock < 0
        ) {
            return [
                'success' => false,
                'message' => 'Le stock doit être un entier positif ou nul.'
            ];
        }

        if (
            filter_var($seuilStock, FILTER_VALIDATE_INT) === false
            || (int) $seuilStock < 0
        ) {
            return [
                'success' => false,
                'message' => 'Le seuil de stock doit être un entier positif ou nul.'
            ];
        }

        if (!in_array($disponible, [0, 1], true)) {
            return [
                'success' => false,
                'message' => 'La disponibilité est invalide.'
            ];
        }

        return [
            'success' => true,
            'data' => [
                'categorie_id' => $categorieId,
                'nom' => $nom,
                'description' => $description !== '' ? $description : null,
                'prix' => (float) $prix,
                'disponible' => $disponible,
                'stock' => (int) $stock,
                'seuil_stock' => (int) $seuilStock
            ]
        ];
    }

    public function creer(array $data): array
    {
        $validation = $this->valider($data);

        if (!$validation['success']) {
            return $validation;
        }

        try {
            $id = $this->repository->create($validation['data']);

            return [
                'success' => true,
                'id' => $id,
                'message' => 'Produit créé avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de créer le produit.'
            ];
        }
    }

    public function modifier(int $id, array $data): array
    {
        if (!$this->repository->findById($id)) {
            return [
                'success' => false,
                'message' => 'Produit introuvable.'
            ];
        }

        $validation = $this->valider($data);

        if (!$validation['success']) {
            return $validation;
        }

        try {
            $this->repository->update($id, $validation['data']);

            return [
                'success' => true,
                'message' => 'Produit modifié avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de modifier le produit.'
            ];
        }
    }

    public function supprimer(int $id): array
    {
        if (!$this->repository->findById($id)) {
            return [
                'success' => false,
                'message' => 'Produit introuvable.'
            ];
        }

        try {
            $this->repository->delete($id);

            return [
                'success' => true,
                'message' => 'Produit désactivé avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de désactiver le produit.'
            ];
        }
    }
}