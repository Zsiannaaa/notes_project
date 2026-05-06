<?php

namespace App\Models;

class LabelModel extends BaseModel
{
    protected string $table = 'protected_labels';

    public function getAll(): array
    {
        $stmt = $this->pdo->query(
            "SELECT pl.*,
                    COUNT(nll.id) AS usage_count
             FROM {$this->table} pl
             LEFT JOIN note_label_links nll ON pl.id = nll.label_id
             GROUP BY pl.id
             ORDER BY pl.name ASC"
        );
        return $stmt->fetchAll();
    }

    public function getId(int $id): ?array
    {
        $stmt = $this->pdo->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $label = $stmt->fetch();
        return $label ?: null;
    }

    public function insert(array $data): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO {$this->table} (name, color) VALUES (:name, :color)"
        );
        $stmt->execute([
            ':name'  => $data['name'],
            ':color' => $data['color'] ?? '#ff6b6b',
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function updateId(int $id, array $data): bool
    {
        $fields = [];
        $params = [':id' => $id];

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

        $stmt = $this->pdo->prepare("UPDATE {$this->table} SET " . implode(', ', $fields) . " WHERE id = :id");
        return $stmt->execute($params);
    }

    /**
     * Delete a label by ID.
     * Because note_label_links.label_id uses ON DELETE RESTRICT,
     * deleting a label will FAIL if any notes are still linked to it.
     * The caller must catch the PDOException and display a friendly message.
     */
    public function deleteId(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
