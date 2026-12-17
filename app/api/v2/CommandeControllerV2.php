<?php

require_once __DIR__ . '/../../models/Commande.php';
require_once __DIR__ . '/CommandePresenterV2.php';

class CommandeControllerV2
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /* Réponse JSON */
    private function repondre($data, int $code = 200): void
    {
        Flight::json($data, $code);
    }

    /* Erreur au format v2 */
    private function erreur(
        string $code,
        string $message,
        array $champs = [],
        int $httpCode = 400
    ): void {
        $this->repondre([
            'erreur' => [
                'code' => $code,
                'message' => $message,
                'champs' => $champs
            ]
        ], $httpCode);
    }

    /* Utilisateur connecté */
    private function utilisateurConnecte(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    /* Gestionnaire ou administrateur */
    private function estGestionnaire(array $utilisateur): bool
    {
        return in_array(
            $utilisateur['role'] ?? '',
            ['GESTIONNAIRE', 'ADMINISTRATEUR'],
            true
        );
    }

    /* Vérifier l'accès à une commande */
    private function aAcces(
        array $commande,
        array $utilisateur
    ): bool {
        return $this->estGestionnaire($utilisateur)
            || (int) $commande['utilisateur_id']
                === (int) $utilisateur['id'];
    }

    /* Lire le JSON envoyé */
    private function lireDonnees(): ?array
    {
        $contenu = file_get_contents('php://input');

        if ($contenu === false || trim($contenu) === '') {
            return null;
        }

        $data = json_decode($contenu, true);

        return is_array($data) ? $data : null;
    }

    /* =====================================================
       GET /api/v2/commandes
       Liste avec pagination et filtre
    ===================================================== */

    public function index(): void
    {
        $utilisateur = $this->utilisateurConnecte();

        if (!$utilisateur) {
            $this->erreur(
                'AUTHENTICATION',
                'Authentification requise.',
                [],
                401
            );
            return;
        }

        try {
            $gestionnaire = $this->estGestionnaire($utilisateur);
            $utilisateurId = (int) $utilisateur['id'];

            $page = max(1, (int) ($_GET['page'] ?? 1));
            $limite = (int) ($_GET['limite'] ?? 10);
            $limite = max(1, min($limite, 100));

            $decalage = ($page - 1) * $limite;

            $statut = trim($_GET['statut'] ?? '');
            $statut = $statut !== '' ? $statut : null;

            $commandes = Commande::lister(
                $this->db,
                $gestionnaire,
                $utilisateurId,
                $statut,
                $limite,
                $decalage
            );

            $total = Commande::compter(
                $this->db,
                $gestionnaire,
                $utilisateurId,
                $statut
            );

            $donnees = array_map(
                [CommandePresenterV2::class, 'presenter'],
                $commandes
            );

            $this->repondre([
                'data' => $donnees,
                'meta' => [
                    'page' => $page,
                    'limite' => $limite,
                    'total' => $total
                ]
            ]);

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->erreur(
                'SERVER_ERROR',
                'Erreur lors de la récupération des commandes.',
                [],
                500
            );
        }
    }

    /* =====================================================
       GET /api/v2/commandes/{id}
    ===================================================== */

    public function show(int $id): void
    {
        $utilisateur = $this->utilisateurConnecte();

        if (!$utilisateur) {
            $this->erreur(
                'AUTHENTICATION',
                'Authentification requise.',
                [],
                401
            );
            return;
        }

        try {
            $commande = Commande::trouver($this->db, $id);

            if (!$commande) {
                $this->erreur(
                    'NOT_FOUND',
                    'Commande introuvable.',
                    [],
                    404
                );
                return;
            }

            if (!$this->aAcces($commande, $utilisateur)) {
                $this->erreur(
                    'FORBIDDEN',
                    'Accès interdit.',
                    [],
                    403
                );
                return;
            }

            $this->repondre([
                'data' => CommandePresenterV2::presenter($commande)
            ]);

        } catch (Throwable $e) {
            error_log(
                'API V2 SHOW : ' . $e->getMessage()
                . ' dans ' . $e->getFile()
                . ':' . $e->getLine()
            );

            $this->erreur(
                'SERVER_ERROR',
                'Erreur lors de la récupération de la commande.',
                [],
                500
            );
        }
    }

    /* =====================================================
       POST /api/v2/commandes
    ===================================================== */

    public function store(): void
    {
        $utilisateur = $this->utilisateurConnecte();

        if (!$utilisateur) {
            $this->erreur(
                'AUTHENTICATION',
                'Authentification requise.',
                [],
                401
            );
            return;
        }

        $data = $this->lireDonnees();

        if ($data === null) {
            $this->erreur(
                'INVALID_JSON',
                'Le corps JSON est invalide.',
                ['body' => 'Un objet JSON est attendu.'],
                400
            );
            return;
        }

        // L'identifiant est toujours pris depuis la session.
        $data['utilisateur_id'] = (int) $utilisateur['id'];

        try {
            $id = Commande::creer($this->db, $data);

            $commande = Commande::trouver($this->db, $id);

            Flight::response()->header(
                'Location',
                "/api/v2/commandes/$id"
            );

            $this->repondre([
                'data' => CommandePresenterV2::presenter($commande)
            ], 201);

        } catch (InvalidArgumentException $e) {
            $this->erreur(
                'VALIDATION',
                'Les données envoyées sont invalides.',
                ['commande' => $e->getMessage()],
                400
            );

        } catch (RuntimeException $e) {
            $this->erreur(
                'VALIDATION',
                $e->getMessage(),
                ['commande' => $e->getMessage()],
                400
            );

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->erreur(
                'SERVER_ERROR',
                'Erreur lors de la création de la commande.',
                [],
                500
            );
        }
    }

    /* =====================================================
       PUT /api/v2/commandes/{id}
    ===================================================== */

    public function update(int $id): void
    {
        $utilisateur = $this->utilisateurConnecte();

        if (!$utilisateur) {
            $this->erreur(
                'AUTHENTICATION',
                'Authentification requise.',
                [],
                401
            );
            return;
        }

        $commande = Commande::trouver($this->db, $id);

        if (!$commande) {
            $this->erreur(
                'NOT_FOUND',
                'Commande introuvable.',
                [],
                404
            );
            return;
        }

        if (!$this->aAcces($commande, $utilisateur)) {
            $this->erreur(
                'FORBIDDEN',
                'Accès interdit.',
                [],
                403
            );
            return;
        }

        $data = $this->lireDonnees();

        if ($data === null) {
            $this->erreur(
                'INVALID_JSON',
                'Le corps JSON est invalide.',
                ['body' => 'Un objet JSON est attendu.'],
                400
            );
            return;
        }

        try {
            Commande::modifier(
                $this->db,
                $id,
                $data,
                (int) $utilisateur['id']
            );

            $commandeModifiee = Commande::trouver($this->db, $id);

            $this->repondre([
                'data' => CommandePresenterV2::presenter($commandeModifiee)
            ]);

        } catch (InvalidArgumentException $e) {
            $this->erreur(
                'VALIDATION',
                'Les données envoyées sont invalides.',
                ['commande' => $e->getMessage()],
                400
            );

        } catch (RuntimeException $e) {
            $this->erreur(
                'VALIDATION',
                $e->getMessage(),
                ['commande' => $e->getMessage()],
                400
            );

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->erreur(
                'SERVER_ERROR',
                'Erreur lors de la modification.',
                [],
                500
            );
        }
    }

    /* =====================================================
       DELETE /api/v2/commandes/{id}
    ===================================================== */

    public function destroy(int $id): void
    {
        $utilisateur = $this->utilisateurConnecte();

        if (!$utilisateur) {
            $this->erreur(
                'AUTHENTICATION',
                'Authentification requise.',
                [],
                401
            );
            return;
        }

        if (!$this->estGestionnaire($utilisateur)) {
            $this->erreur(
                'FORBIDDEN',
                'Accès interdit.',
                [],
                403
            );
            return;
        }

        try {
            $supprimee = Commande::supprimer($this->db, $id);

            if (!$supprimee) {
                $this->erreur(
                    'NOT_FOUND',
                    'Commande introuvable.',
                    [],
                    404
                );
                return;
            }

            http_response_code(204);

        } catch (RuntimeException $e) {
            $this->erreur(
                'INVALID_OPERATION',
                $e->getMessage(),
                [],
                400
            );

        } catch (Throwable $e) {
            error_log($e->getMessage());

            $this->erreur(
                'SERVER_ERROR',
                'Erreur lors de la suppression.',
                [],
                500
            );
        }
    }
}