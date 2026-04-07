<?php
$pendingTasks = array_filter($tasks, static fn(array $taskItem): bool => $taskItem['status'] === 'pendente');
$completedTasks = array_filter($tasks, static fn(array $taskItem): bool => $taskItem['status'] === 'concluido');
?>
<?php ob_start(); ?>

<?php require __DIR__ . '/../components/navbar.php'; ?>

<section class="dashboard-page px-4 py-8 sm:px-6 lg:px-8">
    <div class="dashboard-glow dashboard-glow-left"></div>
    <div class="dashboard-glow dashboard-glow-right"></div>

    <div class="mx-auto max-w-6xl space-y-8 relative z-10">
        <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
            <div class="rounded-[30px] border border-slate-800 bg-[radial-gradient(circle_at_top_left,_rgba(34,211,238,0.18),_transparent_38%),linear-gradient(165deg,_rgba(15,23,42,0.96),_rgba(2,6,23,0.96))] p-8 shadow-[0_24px_90px_rgba(2,6,23,0.55)]">
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-300/70">Dashboard</p>
                <h2 class="mt-4 max-w-xl text-4xl font-bold text-white" style="font-family: 'Space Grotesk', sans-serif;">
                    Organize o que voce precisa fazer hoje.
                </h2>
                <p class="mt-4 max-w-2xl text-base leading-7 text-slate-300">
                    Crie, acompanhe, edite e remova tarefas com persistencia em SQLite e isolamento por usuario autenticado.
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/45 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Total</p>
                        <p class="mt-3 text-3xl font-bold text-white"><?= count($tasks) ?></p>
                    </div>
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/45 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Pendentes</p>
                        <p class="mt-3 text-3xl font-bold text-amber-300"><?= count($pendingTasks) ?></p>
                    </div>
                    <div class="rounded-3xl border border-slate-800 bg-slate-950/45 p-4">
                        <p class="text-xs uppercase tracking-[0.25em] text-slate-500">Concluidas</p>
                        <p class="mt-3 text-3xl font-bold text-emerald-300"><?= count($completedTasks) ?></p>
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <?php require __DIR__ . '/../components/flash.php'; ?>

                <div class="rounded-[30px] border border-slate-800 bg-slate-900/80 p-6 shadow-[0_20px_70px_rgba(2,6,23,0.35)]">
                    <div class="mb-5 flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs uppercase tracking-[0.28em] text-slate-500">Formulario</p>
                            <h3 class="mt-2 text-2xl font-bold text-white" style="font-family: 'Space Grotesk', sans-serif;">
                                <?= $taskToEdit ? 'Editar tarefa' : 'Nova tarefa' ?>
                            </h3>
                        </div>

                        <?php if ($taskToEdit): ?>
                            <a href="index.php?route=dashboard" class="rounded-full border border-slate-700 px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] text-slate-300 transition hover:border-slate-500 hover:text-white">
                                Cancelar
                            </a>
                        <?php endif; ?>
                    </div>

                    <form method="POST" action="index.php?route=<?= $taskToEdit ? 'task_update' : 'task_store' ?>" class="space-y-5">
                        <?php if ($taskToEdit): ?>
                            <input type="hidden" name="task_id" value="<?= (int) $taskToEdit['id'] ?>">
                        <?php endif; ?>

                        <div class="space-y-2">
                            <label for="description" class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Descricao</label>
                            <textarea
                                id="description"
                                name="description"
                                rows="5"
                                placeholder="Ex: revisar pendencias do projeto"
                                required
                                class="w-full rounded-3xl border border-slate-700 bg-slate-950/80 px-4 py-4 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20"><?= htmlspecialchars($taskToEdit['descricao'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                        </div>

                        <?php if ($taskToEdit): ?>
                            <div class="space-y-2">
                                <label for="status" class="text-xs font-semibold uppercase tracking-[0.28em] text-slate-400">Status</label>
                                <select
                                    id="status"
                                    name="status"
                                    class="w-full rounded-2xl border border-slate-700 bg-slate-950/80 px-4 py-3 text-white outline-none transition focus:border-cyan-400 focus:ring-2 focus:ring-cyan-400/20">
                                    <option value="pendente" <?= ($taskToEdit['status'] ?? 'pendente') === 'pendente' ? 'selected' : '' ?>>Pendente</option>
                                    <option value="concluido" <?= ($taskToEdit['status'] ?? '') === 'concluido' ? 'selected' : '' ?>>Concluido</option>
                                </select>
                            </div>
                        <?php endif; ?>

                        <button
                            type="submit"
                            class="w-full rounded-2xl bg-cyan-300 px-4 py-3 text-sm font-bold uppercase tracking-[0.28em] text-slate-950 transition hover:bg-cyan-200">
                            <?= $taskToEdit ? 'Salvar alteracoes' : 'Criar tarefa' ?>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="rounded-[30px] border border-slate-800 bg-slate-900/80 p-6 shadow-[0_20px_70px_rgba(2,6,23,0.35)]">
            <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs uppercase tracking-[0.28em] text-slate-500">Lista</p>
                    <h3 class="mt-2 text-2xl font-bold text-white" style="font-family: 'Space Grotesk', sans-serif;">Suas tarefas</h3>
                </div>
                <p class="text-sm text-slate-400">Apenas tarefas vinculadas ao usuario logado aparecem aqui.</p>
            </div>

            <?php if (empty($tasks)): ?>
                <div class="rounded-[28px] border border-dashed border-slate-700 bg-slate-950/60 px-6 py-10 text-center text-slate-400">
                    Nenhuma tarefa cadastrada ainda. Crie a primeira no formulario ao lado.
                </div>
            <?php else: ?>
                <div class="grid gap-4">
                    <?php foreach ($tasks as $taskItem): ?>
                        <?php
                        $isCompleted = $taskItem['status'] === 'concluido';
                        $badgeClass = $isCompleted
                            ? 'border-emerald-500/20 bg-emerald-500/10 text-emerald-200'
                            : 'border-amber-500/20 bg-amber-500/10 text-amber-100';
                        ?>
                        <article class="task-card rounded-[28px] border border-slate-800 bg-slate-950/70 p-5">
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="space-y-3">
                                    <span class="inline-flex rounded-full border px-3 py-1 text-xs font-semibold uppercase tracking-[0.25em] <?= $badgeClass ?>">
                                        <?= $isCompleted ? 'Concluido' : 'Pendente' ?>
                                    </span>
                                    <p class="max-w-3xl text-base leading-7 text-slate-100">
                                        <?= nl2br(htmlspecialchars($taskItem['descricao'], ENT_QUOTES, 'UTF-8')) ?>
                                    </p>
                                </div>

                                <div class="flex flex-wrap gap-3">
                                    <a
                                        href="index.php?route=dashboard&edit=<?= (int) $taskItem['id'] ?>"
                                        class="rounded-2xl border border-cyan-500/30 bg-cyan-500/10 px-4 py-2 text-sm font-semibold text-cyan-100 transition hover:border-cyan-400/60 hover:bg-cyan-500/20">
                                        Editar
                                    </a>

                                    <form method="POST" action="index.php?route=task_delete" onsubmit="return confirm('Deseja excluir esta tarefa?');">
                                        <input type="hidden" name="task_id" value="<?= (int) $taskItem['id'] ?>">
                                        <button
                                            type="submit"
                                            class="rounded-2xl border border-rose-500/30 bg-rose-500/10 px-4 py-2 text-sm font-semibold text-rose-100 transition hover:border-rose-400/60 hover:bg-rose-500/20">
                                            Excluir
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
