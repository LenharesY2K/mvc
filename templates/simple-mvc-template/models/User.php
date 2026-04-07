<?php

require_once __DIR__ . '/Database.php';

class User
{
    public static function findByEmail(string $email): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, name, email, password
             FROM users
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => strtolower(trim($email))]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function create(string $name, string $email, string $password): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO users (name, email, password)
             VALUES (:name, :email, :password)'
        );

        try {
            $stmt->execute([
                'name' => trim($name),
                'email' => strtolower(trim($email)),
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $exception) {
            return null;
        }

        $findStmt = $pdo->prepare(
            'SELECT id, name, email, password
             FROM users
             WHERE id = :id
             LIMIT 1'
        );
        $findStmt->execute(['id' => (int) $pdo->lastInsertId()]);

        $user = $findStmt->fetch();

        return $user ?: null;
    }

    public static function updatePassword(int $id, string $passwordHash): void
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE users
             SET password = :password
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'password' => $passwordHash,
        ]);
    }
}
