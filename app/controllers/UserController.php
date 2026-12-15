<?php

class UserController
{
    private UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function index(): void
    {
        $search = trim($_GET['search'] ?? '');
        $role = trim($_GET['role'] ?? '');
        $statut = trim($_GET['statut'] ?? '');

        $sort = $_GET['sort'] ?? 'date';
        $direction = $_GET['direction'] ?? 'DESC';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $data = $this->userService->getUsers(
            $search,
            $role,
            $statut,
            $sort,
            $direction,
            $page
        );

        Flight::render('users/index.php', [
            'users' => $data['users'],
            'total' => $data['total'],
            'page' => $data['page'],
            'totalPages' => $data['totalPages'],
            'search' => $search,
            'role' => $role,
            'statut' => $statut,
            'sort' => $sort,
            'direction' => $direction,
            'csrfToken' => csrfToken()
        ]);
    }

    public function createForm(): void
    {
        Flight::render('users/form.php', [
            'user' => null,
            'action' => '/admin/utilisateurs/creer'
        ]);
    }

    public function store(): void
    {
        $this->verifyCsrf();

        $result = $this->userService->createUser($_POST);

        $this->flash($result['message'], $result['success'] ? 'success' : 'error');

        Flight::redirect(
            $result['success']
                ? '/admin/utilisateurs'
                : '/admin/utilisateurs/nouveau'
        );
    }

    public function editForm(int $id): void
    {
        $user = $this->userService->getUserById($id);

        if (!$user) {
            $this->flash('Utilisateur introuvable.', 'error');
            Flight::redirect('/admin/utilisateurs');
            return;
        }

        Flight::render('users/form.php', [
            'user' => $user,
            'action' => "/admin/utilisateurs/$id/modifier"
        ]);
    }

    public function update(int $id): void
    {
        $this->verifyCsrf();

        $result = $this->userService->updateUser($id, $_POST);

        $this->flash($result['message'], $result['success'] ? 'success' : 'error');

        Flight::redirect('/admin/utilisateurs');
    }

    public function changeRole(int $id): void
    {
        $this->verifyCsrf();

        $result = $this->userService->changeUserRole(
            $id,
            $_POST['role'] ?? ''
        );

        $this->flash($result['message'], $result['success'] ? 'success' : 'error');

        Flight::redirect('/admin/utilisateurs');
    }

    public function changeStatus(int $id): void
    {
        $this->verifyCsrf();

        $result = $this->userService->changeUserStatus(
            $id,
            $_POST['statut'] ?? ''
        );

        $this->flash($result['message'], $result['success'] ? 'success' : 'error');

        Flight::redirect('/admin/utilisateurs');
    }

    public function delete(int $id): void
    {
        $this->verifyCsrf();

        $result = $this->userService->deleteUser($id);

        $this->flash($result['message'], $result['success'] ? 'success' : 'error');

        Flight::redirect('/admin/utilisateurs');
    }

    private function verifyCsrf(): void
    {
        $token = $_POST['csrf_token'] ?? '';

        if (
            empty($_SESSION['csrf_token'])
            || !hash_equals($_SESSION['csrf_token'], $token)
        ) {
            http_response_code(403);
            exit('Requête refusée : jeton de sécurité invalide.');
        }
    }

    private function flash(string $message, string $type): void
    {
        $_SESSION['flash'] = [
            'message' => $message,
            'type' => $type
        ];
    }

    public function permanentlyDelete(int $id): void
    {
        $this->verifyCsrf();

        $result = $this->userService->permanentlyDeleteUser($id);

        $this->flash(
            $result['message'],
            $result['success'] ? 'success' : 'error'
        );

        Flight::redirect('/admin/utilisateurs');
    }
}