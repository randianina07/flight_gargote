<?php

class CommandeFille
{
    private ?int $id = null;
    private int $commande_id;
    private ?int $produit_id;
    private string $nom_produit;
    private int $quantite;
    private float $prix_unitaire;
    private float $sous_total;

    public function __construct(
        int $commande_id = 0,
        ?int $produit_id = null,
        string $nom_produit = '',
        int $quantite = 1,
        float $prix_unitaire = 0
    ) {
        $this->commande_id = $commande_id;
        $this->produit_id = $produit_id;
        $this->nom_produit = $nom_produit;
        $this->quantite = $quantite;
        $this->prix_unitaire = $prix_unitaire;

        $this->calculerSousTotal();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getCommandeId(): int
    {
        return $this->commande_id;
    }

    public function setCommandeId(int $commande_id): void
    {
        $this->commande_id = $commande_id;
    }

    public function getProduitId(): ?int
    {
        return $this->produit_id;
    }

    public function setProduitId(?int $produit_id): void
    {
        $this->produit_id = $produit_id;
    }

    public function getNomProduit(): string
    {
        return $this->nom_produit;
    }

    public function setNomProduit(string $nom_produit): void
    {
        $this->nom_produit = trim($nom_produit);
    }

    public function getQuantite(): int
    {
        return $this->quantite;
    }

    public function setQuantite(int $quantite): void
    {
        if ($quantite <= 0) {
            throw new InvalidArgumentException(
                'La quantité doit être supérieure à zéro.'
            );
        }

        $this->quantite = $quantite;
        $this->calculerSousTotal();
    }

    public function getPrixUnitaire(): float
    {
        return $this->prix_unitaire;
    }

    public function setPrixUnitaire(float $prix_unitaire): void
    {
        if ($prix_unitaire < 0) {
            throw new InvalidArgumentException(
                'Le prix unitaire ne peut pas être négatif.'
            );
        }

        $this->prix_unitaire = $prix_unitaire;
        $this->calculerSousTotal();
    }

    public function getSousTotal(): float
    {
        return $this->sous_total;
    }

    public function calculerSousTotal(): void
    {
        $this->sous_total = $this->quantite * $this->prix_unitaire;
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'commande_id' => $this->commande_id,
            'produit_id' => $this->produit_id,
            'nom_produit' => $this->nom_produit,
            'quantite' => $this->quantite,
            'prix_unitaire' => $this->prix_unitaire,
            'sous_total' => $this->sous_total
        ];
    }

    public static function fromArray(array $data): self
    {
        $ligne = new self(
            (int) ($data['commande_id'] ?? 0),
            isset($data['produit_id'])
                ? (int) $data['produit_id']
                : null,
            (string) ($data['nom_produit'] ?? ''),
            (int) ($data['quantite'] ?? 1),
            (float) ($data['prix_unitaire'] ?? 0)
        );

        if (isset($data['id'])) {
            $ligne->setId((int) $data['id']);
        }

        return $ligne;
    }
}