<?php
$pendingTasks = array_filter($tasks, static fn(array $task): bool => $task['status'] === 'pending');
$doneTasks = array_filter($tasks, static fn(array $task): bool => $task['status'] === 'done');
$pageTitle = 'Dashboard';
ob_start();
?>
<div class="grid grid-2">
    <div class="card">
        <h1>Dashboard de tarefas</h1>
        <p>Versao simples do mesmo CRUD: criar, listar, editar e excluir tarefas por usuario.</p>

        <div class="stats">
            <div class="stat">
                <strong>Total</strong>
                <div><?= count($tasks) ?></div>
            </div>
            <div class="stat">
                <strong>Pendentes</strong>
                <div><?= count($pendingTasks) ?></div>
            </div>
            <div class="stat">
                <strong>Concluidas</strong>
                <div><?= count($doneTasks) ?></div>
            </div>
        </div>
    </div>

    <div class="card">
        <h2><?= $taskToEdit ? 'Editar tarefa' : 'Nova tarefa' ?></h2>

        <form method="POST" action="index.php?route=<?= $taskToEdit ? 'task_update' : 'task_store' ?>">
            <?php if ($taskToEdit): ?>
                <input type="hidden" name="task_id" value="<?= (int) $taskToEdit['id'] ?>">
            <?php endif; ?>

            <div class="field">
                <label for="description">Descricao</label>
                <textarea id="description" name="description" rows="4" required><?= htmlspecialchars($taskToEdit['description'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>

            <?php if ($taskToEdit): ?>
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status">
                        <option value="pending" <?= ($taskToEdit['status'] ?? 'pending') === 'pending' ? 'selected' : '' ?>>Pendente</option>
                        <option value="done" <?= ($taskToEdit['status'] ?? '') === 'done' ? 'selected' : '' ?>>Concluida</option>
                    </select>
                </div>
            <?php endif; ?>

            <button type="submit" class="button button-primary">
                <?= $taskToEdit ? 'Salvar alteracoes' : 'Criar tarefa' ?>
            </button>

            <?php if ($taskToEdit): ?>
                <a href="index.php?route=dashboard" class="button button-secondary">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card" style="margin-top: 20px;">
    <h2>Suas tarefas</h2>

    <?php if (empty($tasks)): ?>
        <p>Nenhuma tarefa cadastrada ainda.</p>
    <?php else: ?>
        <?php foreach ($tasks as $task): ?>
            <div class="task-item">
                <div class="task-header">
                    <div>
                        <span class="status <?= $task['status'] === 'done' ? 'status-done' : 'status-pending' ?>">
                            <?= $task['status'] === 'done' ? 'Concluida' : 'Pendente' ?>
                        </span>
                        <p style="margin-top: 12px; margin-bottom: 0;">
                            <?= nl2br(htmlspecialchars($task['description'], ENT_QUOTES, 'UTF-8')) ?>
                        </p>
                    </div>
                </div>

                <div class="actions">
                    <a class="button button-secondary" href="index.php?route=dashboard&edit=<?= (int) $task['id'] ?>">Editar</a>

                    <form method="POST" action="index.php?route=task_delete" style="margin: 0;">
                        <input type="hidden" name="task_id" value="<?= (int) $task['id'] ?>">
                        <button type="submit" class="button button-danger">Excluir</button>
                    </form>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layout.php';
