<?php

require_once __DIR__ . '/../../models/Commande.php';

class CommandeControllerV1
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    private function ajouterHeadersDeprecation(): void
    {
        header('Deprecation: true');
        header('Sunset: Wed, 30 Jun 2027 23:59:59 GMT');
        header('Link: </api/v2>; rel="successor-version"');
    }
    private function repondre(
        array $donnees,
        int $code = 200
    ): void {
        http_response_code($code);

        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $donnees,
            JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
        );

        exit;
    }

    private function erreur(
        string $message,
        int $code
    ): void {
        $this->repondre([
            'erreur' => $message
        ], $code);
    }


    /* =====================================================
       UTILISATEUR CONNECTÉ
    ===================================================== */

    private function utilisateurConnecte(): ?array
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['user'] ?? null;
    }

    private function estGestionnaire(array $utilisateur): bool
    {
        return in_array(
            $utilisateur['role'] ?? '',
            ['GESTIONNAIRE', 'ADMINISTRATEUR'],
            true
        );
    }

    /* =====================================================
       RÉCUPÉRER LES DONNÉES JSON
    ===================================================== */

    private function lireDonnees(): array
    {
        $contenu = file_get_contents('php://input');

        if ($contenu === false || trim($contenu) === '') {
            return $_POST;
        }

        $donnees = json_decode($contenu, true);

        if (!is_array($donnees)) {
            throw new InvalidArgumentException(
                'Le corps de la requête doit être un JSON valide.'
            );
        }

        return $donnees;
    }

    /* =====================================================
       GET /api/v1/commandes
       LISTER LES COMMANDES
    ===================================================== */

    public function index(): void
    {
        $this->ajouterHeadersDeprecation();

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
                $this->erreur('Authentification requise.', 401);
                return;
            }

            $gestionnaire = $this->estGestionnaire($utilisateur);

            $utilisateurId = (int) $utilisateur['id'];

            $statut = $_GET['statut'] ?? null;

            $commandes = Commande::lister(
                $this->db,
                $gestionnaire,
                $utilisateurId,
                $statut,
                100,
                0
            );

            $this->repondre($commandes);

        } catch (Throwable $e) {
            $this->erreur(
                'Erreur lors de la récupération des commandes.',
                500
            );
        }
    }

    /* =====================================================
       GET /api/v1/commandes/{id}
       AFFICHER UNE COMMANDE
    ===================================================== */

    public function show( $id): void
    {
        $this->ajouterHeadersDeprecation();

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
                $this->erreur('Authentification requise.', 401);
                return;
            }

            if ($id <= 0) {
                $this->erreur('Identifiant invalide.', 400);
                return;
            }

            $commande = Commande::trouver($this->db, $id);

            if (!$commande) {
                $this->erreur('Commande introuvable.', 404);
                return;
            }

            // Un utilisateur normal ne peut consulter
            // que ses propres commandes.
            if (
                !$this->estGestionnaire($utilisateur)
                && (int) $commande['utilisateur_id']
                !== (int) $utilisateur['id']
            ) {
                $this->erreur('Accès interdit.', 403);
                return;
            }

            $this->repondre($commande);

        } catch (Throwable $e) {
            error_log(
                'ERREUR API SHOW COMMANDE : ' . $e->getMessage()
                . ' dans ' . $e->getFile()
                . ' ligne ' . $e->getLine()
            );

            $this->erreur(
                'Erreur lors de la récupération de la commande.',
                500
            );
        }
    }

    /* =====================================================
       POST /api/v1/commandes
       CRÉER UNE COMMANDE
    ===================================================== */

    public function store(): void
    {
        $this->ajouterHeadersDeprecation();

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
                $this->erreur('Authentification requise.', 401);
                return;
            }

            $donnees = $this->lireDonnees();

            // L'identifiant vient de la session,
            // jamais du JSON envoyé par le client.
            $donnees['utilisateur_id'] = (int) $utilisateur['id'];

            $id = Commande::creer($this->db, $donnees);

            $commande = Commande::trouver($this->db, $id);

            $this->repondre($commande ?? [
                'message' => 'Commande créée.',
                'id' => $id
            ], 201);

        } catch (InvalidArgumentException $e) {
            $this->erreur($e->getMessage(), 400);

        } catch (RuntimeException $e) {
            $this->erreur($e->getMessage(), 400);

        } catch (Throwable $e) {
            $this->erreur(
                'Erreur lors de la création de la commande.',
                500
            );
        }
    }

    /* =====================================================
       PUT /api/v1/commandes/{id}
       MODIFIER UNE COMMANDE
    ===================================================== */

    public function update(int $id): void
    {
        $this->ajouterHeadersDeprecation();

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
                $this->erreur('Authentification requise.', 401);
                return;
            }

            if ($id <= 0) {
                $this->erreur('Identifiant invalide.', 400);
                return;
            }

            $commande = Commande::trouver($this->db, $id);

            if (!$commande) {
                $this->erreur('Commande introuvable.', 404);
                return;
            }

            if (
                !$this->estGestionnaire($utilisateur)
                && (int) $commande['utilisateur_id']
                !== (int) $utilisateur['id']
            ) {
                $this->erreur('Accès interdit.', 403);
                return;
            }

            $donnees = $this->lireDonnees();

            Commande::modifier(
                $this->db,
                $id,
                $donnees,
                (int) $utilisateur['id']
            );

            $commandeModifiee = Commande::trouver(
                $this->db,
                $id
            );

            $this->repondre($commandeModifiee);

        } catch (InvalidArgumentException $e) {
            $this->erreur($e->getMessage(), 400);

        } catch (RuntimeException $e) {
            $this->erreur($e->getMessage(), 409);

        } catch (Throwable $e) {
            $this->erreur(
                'Erreur lors de la modification de la commande.',
                500
            );
        }
    }

    /* =====================================================
       DELETE /api/v1/commandes/{id}
       SUPPRIMER UNE COMMANDE
    ===================================================== */

    public function destroy(int $id): void
    {
        $this->ajouterHeadersDeprecation();

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
                $this->erreur('Authentification requise.', 401);
                return;
            }

            if ($id <= 0) {
                $this->erreur('Identifiant invalide.', 400);
                return;
            }

            // Seul le gestionnaire ou l'administrateur
            // peut supprimer une commande.
            if (!$this->estGestionnaire($utilisateur)) {
                $this->erreur('Accès interdit.', 403);
                return;
            }

            $supprimee = Commande::supprimer($this->db, $id);

            if (!$supprimee) {
                $this->erreur('Commande introuvable.', 404);
                return;
            }

            $this->repondre([
                'message' => 'Commande supprimée avec succès.'
            ]);

        } catch (RuntimeException $e) {
            $this->erreur($e->getMessage(), 409);

        } catch (Throwable $e) {
            $this->erreur(
                'Erreur lors de la suppression de la commande.',
                500
            );
        }
    }
}

