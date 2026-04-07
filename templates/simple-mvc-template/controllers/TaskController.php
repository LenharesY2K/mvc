<?php

require_once __DIR__ . '/../models/Task.php';

class TaskController
{
    public function dashboard(int $userId, ?int $editTaskId = null): array
    {
        $taskToEdit = null;

        if ($editTaskId !== null) {
            $taskToEdit = Task::findById($editTaskId, $userId);
        }

        return [
            'tasks' => Task::listByUser($userId),
            'taskToEdit' => $taskToEdit,
        ];
    }

    public function store(int $userId, array $data): void
    {
        $description = trim($data['description'] ?? '');

        if (!Task::create($userId, $description)) {
            setFlash('error', 'Digite uma descricao para a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa criada com sucesso.');
    }

    public function update(int $userId, array $data): void
    {
        $taskId = isset($data['task_id']) ? (int) $data['task_id'] : 0;
        $description = trim($data['description'] ?? '');
        $status = $data['status'] ?? 'pending';

        if (!Task::update($taskId, $userId, $description, $status)) {
            setFlash('error', 'Nao foi possivel atualizar a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa atualizada com sucesso.');
    }

    public function delete(int $userId, array $data): void
    {
        $taskId = isset($data['task_id']) ? (int) $data['task_id'] : 0;

        if (!Task::delete($taskId, $userId)) {
            setFlash('error', 'Nao foi possivel excluir a tarefa.');
            return;
        }

        setFlash('success', 'Tarefa removida com sucesso.');
    }
}
