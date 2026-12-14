<?php

class StockController
{
    private StockService $service;

    public function __construct(StockService $service)
    {
        $this->service = $service;
    }

    private function verifierCsrf(): bool
    {
        return verifyCsrfToken();
    }

    private function utilisateurId(): int
    {
        return (int) ($_SESSION['user']['id'] ?? 0);
    }

    public function index(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');

        Flight::render('stocks/index.php', [
            'stocks' => $this->service->obtenirStocks($recherche),
            'recherche' => $recherche
        ]);
    }

    public function editForm(int $produitId): void
    {
        $stock = $this->service->obtenirParProduit($produitId);

        if (!$stock) {
            Flight::notFound();
            return;
        }

        Flight::render('stocks/form.php', [
            'stock' => $stock,
            'erreur' => null
        ]);
    }

    public function updateSeuil(int $produitId): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $resultat = $this->service->modifierSeuil(
            $produitId,
            $_POST
        );

        $_SESSION['message'] = $resultat['message'];

        Flight::redirect('/stocks');
    }

    public function mouvement(int $produitId): void
    {
        if (!$this->verifierCsrf()) {
            Flight::halt(403, 'Jeton de sécurité invalide.');
            return;
        }

        $utilisateurId = $this->utilisateurId();

        if ($utilisateurId <= 0) {
            Flight::halt(403, 'Utilisateur non connecté.');
            return;
        }

        $resultat = $this->service->effectuerMouvement(
            $produitId,
            $utilisateurId,
            $_POST
        );

        $_SESSION['message'] = $resultat['message'];

        Flight::redirect(
            $resultat['success']
                ? '/stocks'
                : '/stocks/' . $produitId . '/modifier'
        );
    }

    public function historique(): void
    {
        $recherche = trim($_GET['recherche'] ?? '');

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $limite = 30;
        $decalage = ($page - 1) * $limite;

        $total = $this->service->compterHistorique($recherche);

        Flight::render('stocks/historique.php', [
            'mouvements' => $this->service->obtenirHistorique(
                $recherche,
                $limite,
                $decalage
            ),
            'recherche' => $recherche,
            'page' => $page,
            'total' => $total,
            'nombrePages' => max(1, (int) ceil($total / $limite))
        ]);
    }
}