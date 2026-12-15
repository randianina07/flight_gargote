<?php

class CategorieService
{
    private CategorieRepository $repository;

    public function __construct(CategorieRepository $repository)
    {
        $this->repository = $repository;
    }

    public function rechercher(
        string $recherche,
        int $limite,
        int $decalage,
        string $tri = 'nom', string $ordre = 'ASC',
        string $dateDu = '', string $dateAu = ''
    ): array {
        return $this->repository->findAll(
            trim($recherche),
            $limite,
            $decalage, $tri, $ordre, $dateDu, $dateAu
        );
    }

    public function compter(string $recherche, string $dateDu = '', string $dateAu = ''): int
    {
        return $this->repository->countAll(trim($recherche), $dateDu, $dateAu);
    }

    public function obtenirParId(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    public function creer(array $data): array
    {
        $nom = trim($data['nom'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($nom === '') {
            return [
                'success' => false,
                'message' => 'Le nom de la catégorie est obligatoire.'
            ];
        }

        if (mb_strlen($nom) > 100) {
            return [
                'success' => false,
                'message' => 'Le nom ne doit pas dépasser 100 caractères.'
            ];
        }

        if ($this->repository->findByNom($nom)) {
            return [
                'success' => false,
                'message' => 'Cette catégorie existe déjà.'
            ];
        }

        try {
            $id = $this->repository->create(
                $nom,
                $description !== '' ? $description : null
            );

            return [
                'success' => true,
                'id' => $id,
                'message' => 'Catégorie créée avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de la création de la catégorie.'
            ];
        }
    }

    public function modifier(int $id, array $data): array
    {
        if (!$this->repository->findById($id)) {
            return [
                'success' => false,
                'message' => 'Catégorie introuvable.'
            ];
        }

        $nom = trim($data['nom'] ?? '');
        $description = trim($data['description'] ?? '');

        if ($nom === '') {
            return [
                'success' => false,
                'message' => 'Le nom de la catégorie est obligatoire.'
            ];
        }

        if (mb_strlen($nom) > 100) {
            return [
                'success' => false,
                'message' => 'Le nom ne doit pas dépasser 100 caractères.'
            ];
        }

        if ($this->repository->findByNom($nom, $id)) {
            return [
                'success' => false,
                'message' => 'Une autre catégorie porte déjà ce nom.'
            ];
        }

        try {
            $this->repository->update(
                $id,
                $nom,
                $description !== '' ? $description : null
            );

            return [
                'success' => true,
                'message' => 'Catégorie modifiée avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Erreur lors de la modification.'
            ];
        }
    }

    public function supprimer(int $id): array
    {
        $categorie = $this->repository->findById($id);

        if (!$categorie) {
            return [
                'success' => false,
                'message' => 'Catégorie introuvable.'
            ];
        }

        if ($this->repository->countProduits($id) > 0) {
            return [
                'success' => false,
                'message' => 'Impossible de supprimer une catégorie qui contient des produits.'
            ];
        }

        $this->repository->delete($id);

        return [
            'success' => true,
            'message' => 'Catégorie supprimée avec succès.'
        ];
    }
}