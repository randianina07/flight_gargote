<?php

class AuditLogRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        ?int $actorUserId,
        ?string $actorName,
        string $action,
        ?string $entityName = null,
        ?int $entityId = null,
        ?string $description = null
    ): bool {
        $stmt = $this->db->prepare("
            INSERT INTO audit_logs (
                actor_user_id,
                actor_name,
                action,
                entity_name,
                entity_id,
                description
            ) VALUES (
                :actor_user_id,
                :actor_name,
                :action,
                :entity_name,
                :entity_id,
                :description
            )
        ");

        return $stmt->execute([
            'actor_user_id' => $actorUserId,
            'actor_name' => $actorName,
            'action' => $action,
            'entity_name' => $entityName,
            'entity_id' => $entityId,
            'description' => $description
        ]);
    }

    public function findPaginated(
        array $filters,
        int $limit,
        int $offset
    ): array {
        $where = [];
        $params = [];

        if (!empty($filters['action'])) {
            $where[] = 'action = :action';
            $params['action'] = $filters['action'];
        }

        if (!empty($filters['user'])) {
            $where[] = 'actor_user_id = :user';
            $params['user'] = (int) $filters['user'];
        }

        if (!empty($filters['date_from'])) {
            $where[] = "date(created_at) >= date(:date_from)";
            $params['date_from'] = $filters['date_from'];
        }

        if (!empty($filters['date_to'])) {
            $where[] = "date(created_at) <= date(:date_to)";
            $params['date_to'] = $filters['date_to'];
        }

        $condition = $where
            ? 'WHERE ' . implode(' AND ', $where)
            : '';

        $countStmt = $this->db->prepare("
            SELECT COUNT(*)
            FROM audit_logs
            $condition
        ");

        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $stmt = $this->db->prepare("
            SELECT
                id,
                actor_user_id,
                actor_name,
                action,
                entity_name,
                entity_id,
                description,
                created_at
            FROM audit_logs
            $condition
            ORDER BY created_at DESC, id DESC
            LIMIT :limit OFFSET :offset
        ");

        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }

        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        return [
            'logs' => $stmt->fetchAll(PDO::FETCH_ASSOC),
            'total' => $total
        ];
    }

    public function getActions(): array
    {
        $stmt = $this->db->query("
            SELECT DISTINCT action
            FROM audit_logs
            ORDER BY action
        ");

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public function getUsers(): array
    {
        $stmt = $this->db->query("
            SELECT DISTINCT actor_user_id, actor_name
            FROM audit_logs
            WHERE actor_user_id IS NOT NULL
            ORDER BY actor_name
        ");

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}