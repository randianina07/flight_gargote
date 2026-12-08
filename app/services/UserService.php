<?php

class UserService
{
    private UserRepository $userRepository;

    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getUsers(
        string $search = '',
        string $role = '',
        string $statut = '',
        string $sort = 'date',
        string $direction = 'DESC',
        int $page = 1
    ): array {
        $limit = 10;
        $page = max(1, $page);
        $offset = ($page - 1) * $limit;

        $result = $this->userRepository->findPaginated(
            $search,
            $role,
            $statut,
            $sort,
            $direction,
            $limit,
            $offset
        );

        $total = $result['total'];

        return [
            'users' => $result['users'],
            'total' => $total,
            'page' => $page,
            'limit' => $limit,
            'totalPages' => max(1, (int) ceil($total / $limit))
        ];
    }
}