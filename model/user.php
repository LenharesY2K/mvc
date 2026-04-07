<?php

require_once __DIR__ . '/database.php';

class user
{
    private static bool $seedSynced = false;

    public static function getAll(): array
    {
        self::syncSeedUsers();

        $pdo = Database::getConnection();
        $stmt = $pdo->query('SELECT id, nome, email, senha FROM usuarios ORDER BY id');

        return $stmt->fetchAll();
    }

    public static function findByEmail(string $email): ?array
    {
        self::syncSeedUsers();

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, nome, email, senha
             FROM usuarios
             WHERE email = :email
             LIMIT 1'
        );
        $stmt->execute(['email' => strtolower(trim($email))]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function findById(int $id): ?array
    {
        self::syncSeedUsers();

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, nome, email, senha
             FROM usuarios
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);

        $user = $stmt->fetch();

        return $user ?: null;
    }

    public static function create(string $name, string $email, string $password): ?array
    {
        self::syncSeedUsers();

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO usuarios (nome, email, senha)
             VALUES (:nome, :email, :senha)'
        );

        try {
            $stmt->execute([
                'nome' => trim($name),
                'email' => strtolower(trim($email)),
                'senha' => password_hash($password, PASSWORD_DEFAULT),
            ]);
        } catch (PDOException $exception) {
            return null;
        }

        return self::findById((int) $pdo->lastInsertId());
    }

    public static function updatePassword(int $id, string $passwordHash): void
    {
        self::syncSeedUsers();

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE usuarios
             SET senha = :senha
             WHERE id = :id'
        );
        $stmt->execute([
            'id' => $id,
            'senha' => $passwordHash,
        ]);
    }

    private static function syncSeedUsers(): void
    {
        if (self::$seedSynced) {
            return;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT OR IGNORE INTO usuarios (id, nome, email, senha)
             VALUES (:id, :nome, :email, :senha)'
        );

        foreach (self::seedUsers() as $user) {
            $stmt->execute($user);
        }

        self::$seedSynced = true;
    }

    private static function seedUsers(): array
    {
        return [
            ['id' => 1, 'nome' => 'Lacey', 'email' => 'lacey@hotmail.com', 'senha' => 'lacey123'],
            ['id' => 2, 'nome' => 'Alan Nunes', 'email' => 'alannunes@gmail.com', 'senha' => 'ayoba123'],
        ];
    }
}
