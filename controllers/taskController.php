<?php

require_once __DIR__ . '/../model/task.php';

class taskController
{
    public function dashboard(int $userId, ?int $editTaskId = null): array
    {
        $taskToEdit = null;

        if ($editTaskId !== null) {
            $taskToEdit = task::buscarTarefaPorId($editTaskId, $userId);

            if (!$taskToEdit) {
                setFlash('error', 'Tarefa nao encontrada.');
            }
        }

        return [
            'tasks' => task::listarTarefasPorUsuario($userId),
            'taskToEdit' => $taskToEdit,
        ];
    }

    public function store(int $userId, array $data): void
    {
        $description = trim($data['description'] ?? '');

        if (!task::salvarTarefa($userId, $description, 'pendente')) {
            setFlash('error', 'Digite uma descricao para criar a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa criada com sucesso.');
    }

    public function update(int $userId, array $data): void
    {
        $taskId = isset($data['task_id']) ? (int) $data['task_id'] : 0;
        $description = trim($data['description'] ?? '');
        $status = $data['status'] ?? 'pendente';

        if ($taskId <= 0) {
            setFlash('error', 'Tarefa invalida.');
            return;
        }

        if (!task::atualizarTarefa($taskId, $userId, $description, $status)) {
            setFlash('error', 'Nao foi possivel atualizar a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa atualizada com sucesso.');
    }

    public function delete(int $userId, array $data): void
    {
        $taskId = isset($data['task_id']) ? (int) $data['task_id'] : 0;

        if ($taskId <= 0) {
            setFlash('error', 'Tarefa invalida.');
            return;
        }

        if (!task::excluirTarefa($taskId, $userId)) {
            setFlash('error', 'Nao foi possivel excluir a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa removida com sucesso.');
    }
}
