<?php

namespace App\Models;

class NoteModel extends BaseModel
{
    protected string $table = 'notes';

    public function getAll(int $userId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT n.*, nb.name AS notebook_name, nb.color AS notebook_color
             FROM {$this->table} n
             LEFT JOIN notebooks nb ON n.notebook_id = nb.id
             WHERE n.user_id = :user_id
             ORDER BY n.updated_at DESC"
        );
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll();
    }

    public function getByNotebook(int $userId, ?int $notebookId): array
    {
        if ($notebookId === null) {
            // Uncategorized notes
            $stmt = $this->pdo->prepare(
                "SELECT n.*, nb.name AS notebook_name, nb.color AS notebook_color
                 FROM {$this->table} n
                 LEFT JOIN notebooks nb ON n.notebook_id = nb.id
                 WHERE n.user_id = :user_id AND n.notebook_id IS NULL
                 ORDER BY n.updated_at DESC"
            );
            $stmt->execute([':user_id' => $userId]);
        } else {
            $stmt = $this->pdo->prepare(
                "SELECT n.*, nb.name AS notebook_name, nb.color AS notebook_color
                 FROM {$this->table} n
                 LEFT JOIN notebooks nb ON n.notebook_id = nb.id
                 WHERE n.user_id = :user_id AND n.notebook_id = :notebook_id
                 ORDER BY n.updated_at DESC"
            );
            $stmt->execute([':user_id' => $userId, ':notebook_id' => $notebookId]);
        }
        return $stmt->fetchAll();
    }

    public function search(int $userId, string $query): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT n.*, nb.name AS notebook_name, nb.color AS notebook_color
             FROM {$this->table} n
             LEFT JOIN notebooks nb ON n.notebook_id = nb.id
             WHERE n.user_id = :user_id AND (n.title LIKE :query OR n.content LIKE :query2)
             ORDER BY n.updated_at DESC"
        );
        $like = '%' . $query . '%';
        $stmt->execute([':user_id' => $userId, ':query' => $like, ':query2' => $like]);
        return $stmt->fetchAll();
    }

    public function getId(int $id, int $userId): ?array
    {
        $stmt = $this->pdo->prepare(
            "SELECT n.*, nb.name AS notebook_name, nb.color AS notebook_color
             FROM {$this->table} n
             LEFT JOIN notebooks nb ON n.notebook_id = nb.id
             WHERE n.id = :id AND n.user_id = :user_id"
        );
        $stmt->execute([':id' => $id, ':user_id' => $userId]);
        $note = $stmt->fetch();
        return $note ?: null;
    }

    public function getLabels(int $noteId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT pl.* FROM protected_labels pl
             INNER JOIN note_label_links nll ON pl.id = nll.label_id
             WHERE nll.note_id = :note_id"
        );
        $stmt->execute([':note_id' => $noteId]);
        return $stmt->fetchAll();
    }

    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (user_id, notebook_id, title, content, status)
             VALUES (:user_id, :notebook_id, :title, :content, :status)"
        );
        $stmt->execute([
            ':user_id'     => $data['user_id'],
            ':notebook_id' => $data['notebook_id'] ?? null,
            ':title'       => $data['title'],
            ':content'     => $data['content'] ?? '',
            ':status'      => $data['status'] ?? 'active',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateId(int $id, array $data, int $userId): bool
    {
        $fields = [];
        $params = [':id' => $id, ':user_id' => $userId];

        if (isset($data['notebook_id'])) {
            $fields[] = "notebook_id = :notebook_id";
            $params[':notebook_id'] = $data['notebook_id'] === '' ? null : $data['notebook_id'];
        }
        if (isset($data['title'])) {
            $fields[] = "title = :title";
            $params[':title'] = $data['title'];
        }
        if (isset($data['content'])) {
            $fields[] = "content = :content";
            $params[':content'] = $data['content'];
        }
        if (isset($data['status'])) {
            $fields[] = "status = :status";
            $params[':status'] = $data['status'];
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
     * Delete a note by ID.
     * Because note_label_links.note_id and activity_logs.note_id use ON DELETE CASCADE,
     * deleting a note will also delete related label links and activity logs.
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

    public function getRecentByUser(int $userId, int $limit = 5): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT n.*, nb.name AS notebook_name
             FROM {$this->table} n
             LEFT JOIN notebooks nb ON n.notebook_id = nb.id
             WHERE n.user_id = :user_id
             ORDER BY n.updated_at DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':user_id', $userId, \PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function attachLabels(int $noteId, array $labelIds): void
    {
        $stmt = $this->pdo->prepare("INSERT INTO note_label_links (note_id, label_id) VALUES (:note_id, :label_id)");
        foreach ($labelIds as $labelId) {
            $stmt->execute([':note_id' => $noteId, ':label_id' => $labelId]);
        }
    }

    public function detachAllLabels(int $noteId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM note_label_links WHERE note_id = :note_id");
        $stmt->execute([':note_id' => $noteId]);
    }
}
