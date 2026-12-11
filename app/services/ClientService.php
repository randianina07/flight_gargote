<?php

class ClientService
{
    private ClientRepository $clientRepository;

    public function __construct(ClientRepository $clientRepository)
    {
        $this->clientRepository = $clientRepository;
    }

    private function normaliserTelephone(string $telephone): string
    {
        return preg_replace('/\D/', '', $telephone);
    }
//test
    public function creer(array $data): array
    {
        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $telephone = $this->normaliserTelephone(
            $data['telephone'] ?? ''
        );
        $email = trim($data['email'] ?? '');
        $adresse = trim($data['adresse'] ?? '');
        

        if (
            $nom === '' ||
            $prenom === '' ||
            $telephone === '' ||
            $adresse === ''
        ) {
            return [
                'success' => false,
                'message' => 'Veuillez remplir tous les champs obligatoires.'
            ];
        }

        if (strlen($telephone) < 6) {
            return [
                'success' => false,
                'message' => 'Le numéro de téléphone est invalide.'
            ];
        }

        if (
            $email !== '' &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return [
                'success' => false,
                'message' => 'Adresse email invalide.'
            ];
        }

        if ($this->clientRepository->findByTelephone($telephone)) {
            return [
                'success' => false,
                'message' => 'Ce numéro de téléphone est déjà utilisé.'
            ];
        }

        if (
            $email !== '' &&
            $this->clientRepository->findByEmail($email)
        ) {
            return [
                'success' => false,
                'message' => 'Cette adresse email est déjà utilisée.'
            ];
        }

        try {
            $id = $this->clientRepository->create(
                $nom,
                $prenom,
                $telephone,
                $email !== '' ? $email : null,
                $adresse
            );

            return [
                'success' => true,
                'message' => 'Client créé avec succès.',
                'id' => $id
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de créer le client pour le moment.'
            ];
        }
    }

    public function modifier(int $id, array $data): array
    {
        $client = $this->clientRepository->findById($id);

        if (!$client) {
            return [
                'success' => false,
                'message' => 'Client introuvable.'
            ];
        }

        $nom = trim($data['nom'] ?? '');
        $prenom = trim($data['prenom'] ?? '');
        $telephone = $this->normaliserTelephone(
            $data['telephone'] ?? ''
        );
        $email = trim($data['email'] ?? '');
        $adresse = trim($data['adresse'] ?? '');

        if (
            $nom === '' ||
            $prenom === '' ||
            $telephone === '' ||
            $adresse === ''
        ) {
            return [
                'success' => false,
                'message' => 'Veuillez remplir tous les champs obligatoires.'
            ];
        }

        if (strlen($telephone) < 6) {
            return [
                'success' => false,
                'message' => 'Le numéro de téléphone est invalide.'
            ];
        }

        if (
            $email !== '' &&
            !filter_var($email, FILTER_VALIDATE_EMAIL)
        ) {
            return [
                'success' => false,
                'message' => 'Adresse email invalide.'
            ];
        }

        $clientTelephone = $this->clientRepository
            ->findByTelephone($telephone);

        if (
            $clientTelephone &&
            (int) $clientTelephone['id'] !== $id
        ) {
            return [
                'success' => false,
                'message' => 'Ce numéro de téléphone est déjà utilisé.'
            ];
        }

        if ($email !== '') {
            $clientEmail = $this->clientRepository->findByEmail($email);

            if (
                $clientEmail &&
                (int) $clientEmail['id'] !== $id
            ) {
                return [
                    'success' => false,
                    'message' => 'Cette adresse email est déjà utilisée.'
                ];
            }
        }

        try {
            $this->clientRepository->update(
                $id,
                $nom,
                $prenom,
                $telephone,
                $email !== '' ? $email : null,
                $adresse
            );

            return [
                'success' => true,
                'message' => 'Client modifié avec succès.'
            ];
        } catch (PDOException $e) {
            error_log($e->getMessage());

            return [
                'success' => false,
                'message' => 'Impossible de modifier le client.'
            ];
        }
    }

    public function obtenirParId(int $id): ?array
    {
        return $this->clientRepository->findById($id);
    }

    public function rechercher(
        string $recherche,
        int $limite,
        int $decalage
    ): array {
        return $this->clientRepository->findAll(
            $recherche,
            $limite,
            $decalage
        );
    }

    public function compter(string $recherche): int
    {
        return $this->clientRepository->countAll($recherche);
    }

    public function supprimer(int $id): bool
{
    $client = $this->clientRepository->findById($id);

    if (!$client) {
        throw new RuntimeException("Le client demandé n'existe pas.");
    }

    return $this->clientRepository->delete($id);
}

}
