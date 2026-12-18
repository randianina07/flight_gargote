<?php

class AuditLogController
{
    private AuditLogService $auditLogService;

    public function __construct(AuditLogService $auditLogService)
    {
        $this->auditLogService = $auditLogService;
    }

    public function index(): void
    {
        if (($_SESSION['user']['role'] ?? '') !== 'ADMINISTRATEUR') {
            http_response_code(403);
            Flight::render('errors/403.php');
            return;
        }

        $filters = [
            'action' => trim($_GET['action'] ?? ''),
            'user' => trim($_GET['user'] ?? ''),
            'date_from' => trim($_GET['date_from'] ?? ''),
            'date_to' => trim($_GET['date_to'] ?? '')
        ];

        $page = max(1, (int) ($_GET['page'] ?? 1));

        $data = $this->auditLogService->getJournal($filters, $page);

        Flight::render('admin/journal.php', $data);
    }
}

