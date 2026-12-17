<?php

require_once __DIR__ . '/../../models/Commande.php';

class CommandeControllerV1
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }
 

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
       

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
               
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

           

        } catch (Throwable $e) {
          throw $e;
        }
    }

    /* =====================================================
       GET /api/v1/commandes/{id}
       AFFICHER UNE COMMANDE
    ===================================================== */

    public function show(int $id): void
    {
       

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
               
                return;
            }

            if ($id <= 0) {
               
                return;
            }

            $commande = Commande::trouver($this->db, $id);

            if (!$commande) {
               
                return;
            }

            // Un utilisateur normal ne peut consulter
            // que ses propres commandes.
            if (
                !$this->estGestionnaire($utilisateur)
                && (int) $commande['utilisateur_id']
                    !== (int) $utilisateur['id']
            ) {
              
                return;
            }

            Flight::json($commande, 200);

        } catch (Throwable $e) {
           throw $e;
        }
    }

    /* =====================================================
       POST /api/v1/commandes
       CRÉER UNE COMMANDE
    ===================================================== */

    public function store(): void
    {
       

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
               
                return;
            }

            $donnees = $this->lireDonnees();

            // L'identifiant vient de la session,
            // jamais du JSON envoyé par le client.
            $donnees['utilisateur_id'] = (int) $utilisateur['id'];

            $id = Commande::creer($this->db, $donnees);

            $commande = Commande::trouver($this->db, $id);

             Flight::json($commande, 201);

        } catch (InvalidArgumentException $e) {
           throw $e;

        } catch (RuntimeException $e) {
           throw $e;

        } catch (Throwable $e) {
            throw $e;
        }
    }

    /* =====================================================
       PUT /api/v1/commandes/{id}
       MODIFIER UNE COMMANDE
    ===================================================== */

    public function update(int $id): void
    {
       

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
               
                return;
            }

            if ($id <= 0) {
                
                return;
            }

            $commande = Commande::trouver($this->db, $id);

            if (!$commande) {
                
                return;
            }

            if (
                !$this->estGestionnaire($utilisateur)
                && (int) $commande['utilisateur_id']
                    !== (int) $utilisateur['id']
            ) {
              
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

           

        } catch (InvalidArgumentException $e) {
           throw $e;

        } catch (RuntimeException $e) {
            

        } catch (Throwable $e) {
           
        }
    }

    /* =====================================================
       DELETE /api/v1/commandes/{id}
       SUPPRIMER UNE COMMANDE
    ===================================================== */

    public function destroy(int $id): void
    {
       

        try {
            $utilisateur = $this->utilisateurConnecte();

            if (!$utilisateur) {
               
                return;
            }

            if ($id <= 0) {
                
                return;
            }

            // Seul le gestionnaire ou l'administrateur
            // peut supprimer une commande.
            if (!$this->estGestionnaire($utilisateur)) {
              
                return;
            }

            $supprimee = Commande::supprimer($this->db, $id);

            if (!$supprimee) {
                
                return;
            }

           

        } catch (RuntimeException $e) {
        

        } catch (Throwable $e) {
          
        }
    }
}