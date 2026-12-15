<?php

class AuditLogService
{
    private AuditLogRepository $repository;

    public function __construct(AuditLogRepository $repository)
    {
        $this->repository = $repository;
    }

    public function log(
        string $action,
        ?string $entityName = null,
        ?int $entityId = null,
        ?string $description = null,
        ?int $actorUserId = null,
        ?string $actorName = null
    ): bool {
        if ($actorUserId === null && !empty($_SESSION['user']['id'])) {
            $actorUserId = (int) $_SESSION['user']['id'];
        }

        if ($actorName === null && !empty($_SESSION['user'])) {
            $user = $_SESSION['user'];

            $actorName = trim(
                ($user['prenom'] ?? '') . ' ' . ($user['nom'] ?? '')
            );
        }

        if ($actorName === '') {
            $actorName = 'Utilisateur inconnu';
        }

        return $this->repository->create(
            $actorUserId,
            $actorName,
            $action,
            $entityName,
            $entityId,
            $description
        );
    }

    public function getJournal(array $filters, int $page = 1): array
    {
        $limit = 20;
        $page = max(1, $page);

        // Vérification des dates
        foreach (['date_from', 'date_to'] as $key) {
            if (!empty($filters[$key])) {
                $date = DateTime::createFromFormat('Y-m-d', $filters[$key]);

                if (!$date || $date->format('Y-m-d') !== $filters[$key]) {
                    $filters[$key] = '';
                }
            }
        }

        if (
            !empty($filters['date_from']) &&
            !empty($filters['date_to']) &&
            $filters['date_from'] > $filters['date_to']
        ) {
            $filters['date_from'] = '';
            $filters['date_to'] = '';
        }

        $result = $this->repository->findPaginated(
            $filters,
            $limit,
            ($page - 1) * $limit
        );

        return [
            'logs' => $result['logs'],
            'total' => $result['total'],
            'page' => $page,
            'limit' => $limit,
            'totalPages' => max(
                1,
                (int) ceil($result['total'] / $limit)
            ),
            'actions' => $this->repository->getActions(),
            'users' => $this->repository->getUsers(),
            'filters' => $filters
        ];
    }
}