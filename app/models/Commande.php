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
            throw new InvalidArgumentException(
                'Ligne introuvable.'
            );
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
}