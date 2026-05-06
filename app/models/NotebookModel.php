<?php

namespace App\Models;

class NotebookModel extends BaseModel
{
    protected string $table = 'notebooks';

    public function getAll(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT nb.*,
                    COUNT(n.id) AS note_count
             FROM {$this->table} nb
             LEFT JOIN notes n ON nb.id = n.notebook_id
             WHERE nb.user_id = :user_id
             GROUP BY nb.id
             ORDER BY nb.name ASC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getId(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id AND user_id = :user_id");
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $notebook = $stmt->fetch();
        return $notebook ?: null;
    }

    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (user_id, name, color) VALUES (:user_id, :name, :color)"
        );
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':name'    => $data['name'],
            ':color'   => $data['color'] ?? '#6c63ff',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateId(int $id, array $data, int $userId): bool
    {
        $fields = [];
        $params = [':id' => $id, ':user_id' => $userId];

        if (isset($data['name'])) {
            $fields[] = "name = :name";
            $params[':name'] = $data['name'];
        }
        if (isset($data['color'])) {
            $fields[] = "color = :color";
            $params[':color'] = $data['color'];
        }

        if (empty($fields)) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id AND user_id = :user_id"
        );
        return $stmt->execute($params);
    }

    /**
     * Delete a notebook by ID.
     * Because notes.notebook_id uses ON DELETE SET NULL,
     * deleting a notebook will set notebook_id to NULL on all its notes.
     * Notes become "Uncategorized".
     */
    public function deleteId(int $id, int $userId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([':id' => $id, ':user_id' => $userId]);
    }

    public function getTotalByUser(int $userId): int
    {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM {$this->table} WHERE user_id = :user_id");
        $stmt->execute([':user_id' => $userId]);
        return (int) $stmt->fetchColumn();
    }
}
