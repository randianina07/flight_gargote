<?php

class ClientController
{
    private ClientService $clientService;

    public function __construct(ClientService $clientService)
    {
        $this->clientService = $clientService;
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

        $clients = $this->clientService->rechercher(
            $recherche,
            $limite,
            $decalage
        );

        $total = $this->clientService->compter($recherche);

        Flight::render('clients/index.php', [
            'clients' => $clients,
            'recherche' => $recherche,
            'page' => $page,
            'limite' => $limite,
            'total' => $total,
            'nombrePages' => max(1, (int) ceil($total / $limite))
        ]);
    }

    public function show(int $id): void
    {
        $client = $this->clientService->obtenirParId($id);

        if (!$client) {
            Flight::notFound();
            return;
        }

        Flight::render('clients/show.php', [
            'client' => $client
        ]);
    }

    public function createForm(): void
    {
        Flight::render('clients/form.php', [
            'client' => null,
            'erreur' => null
        ]);
    }

    public function store(): void
    {
        if (!$this->verifierCsrf()) {
            http_response_code(403);
            Flight::render('errors/403.php');
            return;
        }

        $resultat = $this->clientService->creer($_POST);

        if (!$resultat['success']) {
            Flight::render('clients/form.php', [
                'client' => $_POST,
                'erreur' => $resultat['message']
            ]);
            return;
        }

        Flight::redirect('/clients/' . $resultat['id']);
    }

    public function editForm(int $id): void
    {
        $client = $this->clientService->obtenirParId($id);

        if (!$client) {
            Flight::notFound();
            return;
        }

        Flight::render('clients/form.php', [
            'client' => $client,
            'erreur' => null
        ]);
    }

    public function update(int $id): void
    {
        if (!$this->verifierCsrf()) {
            http_response_code(403);
            Flight::render('errors/403.php');
            return;
        }

        $resultat = $this->clientService->modifier($id, $_POST);

        if (!$resultat['success']) {
            $client = array_merge(
                $_POST,
                ['id' => $id]
            );

            Flight::render('clients/form.php', [
                'client' => $client,
                'erreur' => $resultat['message']
            ]);
            return;
        }

        Flight::redirect('/clients/' . $id);
    }
}