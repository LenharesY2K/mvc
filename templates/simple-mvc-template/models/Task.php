<?php

require_once __DIR__ . '/Database.php';

class Task
{
    public static function create(int $userId, string $description, string $status = 'pending'): bool
    {
        $description = trim($description);

        if ($description === '') {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO tasks (user_id, description, status)
             VALUES (:user_id, :description, :status)'
        );

        return $stmt->execute([
            'user_id' => $userId,
            'description' => $description,
            'status' => self::normalizeStatus($status),
        ]);
    }

    public static function listByUser(int $userId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, user_id, description, status
             FROM tasks
             WHERE user_id = :user_id
             ORDER BY
                CASE WHEN status = "pending" THEN 0 ELSE 1 END,
                id DESC'
        );
        $stmt->execute(['user_id' => $userId]);

        return $stmt->fetchAll();
    }

    public static function findById(int $id, int $userId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, user_id, description, status
             FROM tasks
             WHERE id = :id AND user_id = :user_id
             LIMIT 1'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        $task = $stmt->fetch();

        return $task ?: null;
    }

    public static function update(int $id, int $userId, string $description, string $status): bool
    {
        $description = trim($description);

        if ($id <= 0 || $description === '' || !self::findById($id, $userId)) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE tasks
             SET description = :description, status = :status
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
            'description' => $description,
            'status' => self::normalizeStatus($status),
        ]);

        return true;
    }

    public static function delete(int $id, int $userId): bool
    {
        if ($id <= 0) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM tasks
             WHERE id = :id AND user_id = :user_id'
        );
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        return $stmt->rowCount() > 0;
    }

    private static function normalizeStatus(string $status): string
    {
        return $status === 'done' ? 'done' : 'pending';
    }
}
