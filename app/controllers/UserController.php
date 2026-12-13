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

        $sort = $_GET['sort'] ?? 'date';
        $direction = $_GET['direction'] ?? 'DESC';
        $page = max(1, (int) ($_GET['page'] ?? 1));

        $data = $this->userService->getUsers(
            $search,
            $role,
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
            'sort' => $sort,
            'direction' => $direction
        ]);
    }
}