<?php

class CommandeController
{
    private CommandeService $service;

    public function __construct(CommandeService $service)
    {
        $this->service = $service;
    }

  
    private function utilisateurId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    private function estGestionnaire(): bool
    {
        $role = $_SESSION['user']['role'] ?? '';

        return in_array(
            $role,
            ['GESTIONNAIRE', 'ADMINISTRATEUR'],
            true
        );
    }

    private function verifierConnexion(): void
    {
        if ($this->utilisateurId() <= 0) {
            Flight::redirect('/login');
            exit;
        }
    }

    private function verifierCsrf(): bool
    {
        $tokenSession = $_SESSION['csrf_token'] ?? '';

        $tokenFormulaire = Flight::request()->data->csrf_token ?? '';

        return (
            $tokenSession !== ''
            && $tokenFormulaire !== ''
            && hash_equals($tokenSession, $tokenFormulaire)
        );
    }

    private function verifierAcces(array $commande): bool
    {
        if ($this->estGestionnaire()) {
            return true;
        }

        return (int) $commande['utilisateur_id'] === $this->utilisateurId();
    }


  public function index(): void
{
    $this->verifierConnexion();

    try {
        $commandes = $this->service->getAll(
            $this->estGestionnaire(),
            $this->utilisateurId()
        );

        Flight::render('commandes/index.php', [
            'commandes' => $commandes,
            'gestionnaire' => $this->estGestionnaire()
        ]);

    } catch (Throwable $e) {

        $erreur = 
            "Erreur : " . $e->getMessage()
            . "\nFichier : " . $e->getFile()
            . "\nLigne : " . $e->getLine();

        file_put_contents(
            '/tmp/gargote-commandes-error.log',
            $erreur . "\n\n",
            FILE_APPEND
        );

        Flight::halt(500, 'Erreur lors du chargement des commandes.');
    }
}
    
    public function createForm(): void
    {
        $this->verifierConnexion();

        $produits = $this->service->getProduits();
        $clients = $this->service->getClients();

        Flight::render('commandes/form.php', [
            'commande' => null,
            'lignes' => [],
            'produits' => $produits,
            'clients' => $clients,
            'titre' => 'Nouvelle commande'
        ]);
    }

  
    public function store(): void
    {
        $this->verifierConnexion();

        if (!$this->verifierCsrf()) {
            $_SESSION['error'] = 'Jeton de sécurité invalide.';

            Flight::redirect('/commandes/nouveau');
            return;
        }

        $resultat = $this->service->creer(
            Flight::request()->data->getData(),
            $this->utilisateurId()
        );

        if (!$resultat['success']) {
            $_SESSION['error'] = $resultat['message'];

            Flight::redirect('/commandes/nouveau');
            return;
        }

        $_SESSION['success'] = $resultat['message'];

        Flight::redirect('/commandes/' . $resultat['id']);
    }

 
    public function show(int $id): void
    {
        $this->verifierConnexion();

        $commande = $this->service->getById($id);

        if (!$commande) {
            Flight::notFound();
            return;
        }

        if (!$this->verifierAcces($commande)) {
            Flight::halt(403, 'Accès interdit.');
            return;
        }

        $lignes = $this->service->getLignes($id);
        $historique = $this->service->getHistorique($id);
        $statuts = $this->service->getStatuts();

        Flight::render('commandes/show.php', [
            'commande' => $commande,
            'lignes' => $lignes,
            'historique' => $historique,
            'statuts' => $statuts,
            'estGestionnaire' => $this->estGestionnaire()
        ]);
    }

    
    public function editForm(int $id): void
    {
        $this->verifierConnexion();

        $commande = $this->service->getById($id);

        if (!$commande) {
            Flight::notFound();
            return;
        }

        if (!$this->verifierAcces($commande)) {
            Flight::halt(403, 'Accès interdit.');
            return;
        }

        if ($commande['statut_code'] !== 'EN_ATTENTE') {
            $_SESSION['error'] =
                'Cette commande ne peut plus être modifiée.';

            Flight::redirect('/commandes/' . $id);
            return;
        }

        Flight::render('commandes/form.php', [
            'commande' => $commande,
            'lignes' => $this->service->getLignes($id),
            'produits' => $this->service->getProduits(),
            'clients' => $this->service->getClients(),
            'titre' => 'Modifier la commande'
        ]);
    }

   
    public function update(int $id): void
    {
        $this->verifierConnexion();

        if (!$this->verifierCsrf()) {
            $_SESSION['error'] = 'Jeton de sécurité invalide.';

            Flight::redirect('/commandes/' . $id . '/modifier');
            return;
        }

        $commande = $this->service->getById($id);

        if (!$commande) {
            Flight::notFound();
            return;
        }

        if (!$this->verifierAcces($commande)) {
            Flight::halt(403, 'Accès interdit.');
            return;
        }

        $resultat = $this->service->modifier(
            $id,
            Flight::request()->data->getData(),
            $this->utilisateurId()
        );

        if (!$resultat['success']) {
            $_SESSION['error'] = $resultat['message'];

            Flight::redirect('/commandes/' . $id . '/modifier');
            return;
        }

        $_SESSION['success'] = $resultat['message'];

        Flight::redirect('/commandes/' . $id);
    }

   
    public function changerStatut(int $id): void
    {
        $this->verifierConnexion();

        if (!$this->estGestionnaire()) {
            Flight::halt(403, 'Vous n’avez pas le droit de changer le statut.');
            return;
        }

        if (!$this->verifierCsrf()) {
            $_SESSION['error'] = 'Jeton de sécurité invalide.';

            Flight::redirect('/commandes/' . $id);
            return;
        }

        $commande = $this->service->getById($id);

        if (!$commande) {
            Flight::notFound();
            return;
        }

        $data = Flight::request()->data->getData();

        $statutId = (int) ($data['statut_id'] ?? 0);
        $commentaire = trim($data['commentaire'] ?? '');

        $resultat = $this->service->changerStatut(
            $id,
            $statutId,
            $this->utilisateurId(),
            $commentaire !== '' ? $commentaire : null
        );

        if (!$resultat['success']) {
            $_SESSION['error'] = $resultat['message'];
        } else {
            $_SESSION['success'] = $resultat['message'];
        }

        Flight::redirect('/commandes/' . $id);
    }
}