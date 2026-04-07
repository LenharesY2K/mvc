<?php

require_once __DIR__ . '/database.php';

class task
{
    public static function salvarTarefa(int $usuarioId, string $descricao, string $status = 'pendente'): bool
    {
        $descricao = trim($descricao);

        if ($descricao === '') {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'INSERT INTO tarefas (usuario_id, descricao, status)
             VALUES (:usuario_id, :descricao, :status)'
        );

        return $stmt->execute([
            'usuario_id' => $usuarioId,
            'descricao' => $descricao,
            'status' => self::normalizeStatus($status),
        ]);
    }

    public static function listarTarefasPorUsuario(int $usuarioId): array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, usuario_id, descricao, status
             FROM tarefas
             WHERE usuario_id = :usuario_id
             ORDER BY
                CASE WHEN status = "pendente" THEN 0 ELSE 1 END,
                id DESC'
        );
        $stmt->execute(['usuario_id' => $usuarioId]);

        return $stmt->fetchAll();
    }

    public static function buscarTarefaPorId(int $id, int $usuarioId): ?array
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'SELECT id, usuario_id, descricao, status
             FROM tarefas
             WHERE id = :id AND usuario_id = :usuario_id
             LIMIT 1'
        );
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuarioId,
        ]);

        $task = $stmt->fetch();

        return $task ?: null;
    }

    public static function atualizarTarefa(int $id, int $usuarioId, string $descricao, string $status): bool
    {
        $descricao = trim($descricao);

        if ($descricao === '') {
            return false;
        }

        if (!self::buscarTarefaPorId($id, $usuarioId)) {
            return false;
        }

        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'UPDATE tarefas
             SET descricao = :descricao, status = :status
             WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuarioId,
            'descricao' => $descricao,
            'status' => self::normalizeStatus($status),
        ]);

        return true;
    }

    public static function excluirTarefa(int $id, int $usuarioId): bool
    {
        $pdo = Database::getConnection();
        $stmt = $pdo->prepare(
            'DELETE FROM tarefas
             WHERE id = :id AND usuario_id = :usuario_id'
        );
        $stmt->execute([
            'id' => $id,
            'usuario_id' => $usuarioId,
        ]);

        return $stmt->rowCount() > 0;
    }

    private static function normalizeStatus(string $status): string
    {
        return $status === 'concluido' ? 'concluido' : 'pendente';
    }
}
