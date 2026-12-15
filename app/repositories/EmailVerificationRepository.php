<?php

class EmailVerificationRepository
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function create(
        int $userId,
        string $email,
        string $tokenHash,
        string $expiresAt
    ): void {
        $sql = "INSERT INTO email_verifications
                (user_id, email, token_hash, expires_at)
                VALUES (?, ?, ?, ?)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            $userId,
            $email,
            $tokenHash,
            $expiresAt
        ]);
    }

    public function findValidToken(string $tokenHash): ?array
    {
        $sql = "SELECT *
                FROM email_verifications
                WHERE token_hash = ?
                AND used_at IS NULL
                AND expires_at > datetime('now')
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$tokenHash]);

        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result ?: null;
    }

    public function markAsUsed(int $id): void
    {
        $sql = "UPDATE email_verifications
                SET used_at = datetime('now')
                WHERE id = ?";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
    }

    public function invalidateOldTokens(int $userId): void
    {
        $sql = "UPDATE email_verifications
                SET used_at = datetime('now')
                WHERE user_id = ?
                AND used_at IS NULL";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([$userId]);
    }
}