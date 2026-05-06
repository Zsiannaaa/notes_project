<?php

namespace App\Models;

class ActivityLogModel extends BaseModel
{
    protected string $table = 'activity_logs';

    public function getAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT al.*, u.name AS user_name, n.title AS note_title
             FROM {$this->table} al
             LEFT JOIN users u ON al.user_id = u.id
             LEFT JOIN notes n ON al.note_id = n.id
             ORDER BY al.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function getByUser(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT al.*, n.title AS note_title
             FROM {$this->table} al
             LEFT JOIN notes n ON al.note_id = n.id
             WHERE al.user_id = :user_id
             ORDER BY al.created_at DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (user_id, note_id, action, description)
             VALUES (:user_id, :note_id, :action, :description)"
        );
        $stmt->execute([
            ':user_id'     => $data['user_id'],
            ':note_id'     => $data['note_id'],
            ':action'      => $data['action'],
            ':description' => $data['description'] ?? '',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function deleteId(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
