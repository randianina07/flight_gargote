<?php

class ProduitController
{
    private ProduitService $service;

    public function __construct(ProduitService $service)
    {
        $this->service = $service;
    }

    private function verifierCsrf(): bool
    {
        return verifyCsrfToken();
    }

    public function index(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');

        $categorieId = isset($_GET['categorie_id'])
            && $_GET['categorie_id'] !== ''
            ? (int) $_GET['categorie_id']
            : null;

        $tri = $_GET['tri'] ?? 'nom';
        $ordre = strtoupper($_GET['ordre'] ?? 'ASC') === 'DESC' ? 'DESC' : 'ASC';
        $statut = (string) ($_GET['statut'] ?? '');
        $dateDu = trim($_GET['date_du'] ?? '');
        $dateAu = trim($_GET['date_au'] ?? '');
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $limite = 10;
        $decalage = ($page - 1) * $limite;

        $produits = $this->service->rechercher(
            $recherche,
            $categorieId,
            $limite, $decalage, $tri, $ordre, $statut, $dateDu, $dateAu
        );

        $total = $this->service->compter(
            $recherche,
            $categorieId, $statut, $dateDu, $dateAu
        );

        Flight::render('produits/index.php', [
            'produits' => $produits,
            'categories' => $this->service->obtenirCategories(),
            'recherche' => $recherche,
            'categorieId' => $categorieId,
            'tri' => $tri, 'ordre' => $ordre, 'statut' => $statut, 'dateDu' => $dateDu, 'dateAu' => $dateAu,
            'page' => $page,
            'total' => $total,
            'nombrePages' => max(1, (int) ceil($total / $limite))
        ]);
    }
    public function show(int $id): void
    {
        $produit = $this->service->obtenirParId($id);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        Flight::render('produits/show.php', [
            'produit' => $produit
        ]);
    }

    public function createForm(): void
    {
        Flight::render('produits/form.php', [
            'produit' => [
                'actif' => 1
            ],
            'categories' => $this->service->obtenirCategories(),
            'erreur' => null
        ]);
    }


    public function store(): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $resultat = $this->service->creer($_POST);

        if (!$resultat['success']) {
            Flight::render('produits/form.php', [
                'produit' => $_POST,
                'categories' => $this->service->obtenirCategories(),
                'erreur' => $resultat['message']
            ]);
            return;
        }

        $_SESSION['message'] = 'Produit créé avec succès.';
        Flight::redirect('/produits/' . $resultat['id']);
    }

    public function editForm(int $id): void
    {
        $produit = $this->service->obtenirParId($id);

        if (!$produit) {
            Flight::notFound();
            return;
        }

        Flight::render('produits/form.php', [
            'produit' => $produit,
            'categories' => $this->service->obtenirCategories(),
            'erreur' => null
        ]);
    }
    public function update(int $id): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $resultat = $this->service->modifier($id, $_POST);

        if (!$resultat['success']) {
            Flight::render('produits/form.php', [
                'produit' => array_merge($_POST, ['id' => $id]),
                'categories' => $this->service->obtenirCategories(),
                'erreur' => $resultat['message']
            ]);
            return;
        }

        $_SESSION['message'] = 'Produit modifié avec succès.';
        Flight::redirect('/produits/' . $id);
    }

    public function delete(int $id): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $resultat = $this->service->supprimer($id);

        $_SESSION['message'] = $resultat['message'];

        Flight::redirect('/produits');
    }

    public function deleted(): void
    {
        AuthMiddleware::requirePermission('produits.gerer');

        $produits = $this->service->findDeleted();

        Flight::render('produits/deleted', [
            'produits' => $produits
        ]);
    }
    public function reactiver(int $id): void
    {
        AuthMiddleware::requirePermission('produits.gerer');

        verifyCsrfToken();

        $this->service->reactiver($id);

        Flight::redirect('/produits/supprimes');
    }
}