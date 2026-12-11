<?php

class CategorieController
{
    private CategorieService $service;

    public function __construct(CategorieService $service)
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
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $limite = 10;
        $decalage = ($page - 1) * $limite;

        $categories = $this->service->rechercher(
            $recherche,
            $limite,
            $decalage
        );

        $total = $this->service->compter($recherche);

        Flight::render('categories/index.php', [
            'categories' => $categories,
            'recherche' => $recherche,
            'page' => $page,
            'total' => $total,
            'nombrePages' => max(1, (int) ceil($total / $limite))
        ]);
    }

    public function show(int $id): void
    {
        $categorie = $this->service->obtenirParId($id);

        if (!$categorie) {
            Flight::notFound();
            return;
        }

        Flight::render('categories/show.php', [
            'categorie' => $categorie
        ]);
    }

    public function createForm(): void
    {
        Flight::render('categories/form.php', [
            'categorie' => [],
            'erreur' => null
        ]);
    }

    public function store(): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
        }

        $resultat = $this->service->creer($_POST);

        if (!$resultat['success']) {
            Flight::render('categories/form.php', [
                'categorie' => $_POST,
                'erreur' => $resultat['message']
            ]);
            return;
        }

        Flight::redirect('/categories/' . $resultat['id']);
    }

    public function editForm(int $id): void
    {
        $categorie = $this->service->obtenirParId($id);

        if (!$categorie) {
            Flight::notFound();
            return;
        }

        Flight::render('categories/form.php', [
            'categorie' => $categorie,
            'erreur' => null
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
        }

        $resultat = $this->service->modifier($id, $_POST);

        if (!$resultat['success']) {
            Flight::render('categories/form.php', [
                'categorie' => array_merge($_POST, ['id' => $id]),
                'erreur' => $resultat['message']
            ]);
            return;
        }

        Flight::redirect('/categories/' . $id);
    }

    public function delete(int $id): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
        }

        $resultat = $this->service->supprimer($id);

        $_SESSION['message'] = $resultat['message'];

        Flight::redirect('/categories');
    }
}