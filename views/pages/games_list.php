<?php ob_start(); ?>

<style>
    .card {
        opacity: 0;
        animation: fadeUp .35s ease forwards;
    }

    <?php foreach ($games as $i => $_): ?>.card:nth-child(<?= $i + 1 ?>) {
        animation-delay: <?= $i * 0.07 ?>s;
    }
    <?php endforeach; ?>
</style>

<?php require __DIR__ . '/../components/navbar.php'; ?>

<div class="min-h-screen bg-zinc-950">

    <header class="border-b border-zinc-800 px-6 py-4">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <h1 class="text-white font-extrabold text-3xl uppercase tracking-tight" style="font-family:'Barlow Condensed',sans-serif">
                Lista de <span class="text-lime-400">Jogos</span>
            </h1>
            <span class="text-zinc-500 text-sm uppercase tracking-widest" style="font-family:'Barlow Condensed',sans-serif">
                <?= count($games) ?> cadastrados
            </span>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-6 mt-8">
        <input
            id="search"
            type="text"
            placeholder="Buscar jogo..."
            class="w-full bg-zinc-900 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-3 text-sm focus:outline-none focus:border-lime-400 transition-colors">
    </div>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="game-list">
            <?php foreach ($games as $game): ?>
                <li
                    class="card group bg-zinc-900 border border-zinc-800 rounded-xl px-5 py-4 flex items-center justify-between hover:border-zinc-600 hover:-translate-y-0.5 transition-all duration-200"
                    data-name="<?= strtolower(htmlspecialchars($game['name'])) ?>"
                    style="font-family:'Barlow Condensed',sans-serif">
                    <div class="flex items-center gap-3">
                        <span class="text-zinc-700 font-bold text-xs tabular-nums">#<?= $game['id'] ?></span>
                        <span class="text-white font-bold text-xl uppercase tracking-wide">
                            <?= htmlspecialchars($game['name']) ?>
                        </span>
                    </div>
                    <svg class="w-4 h-4 text-zinc-700 group-hover:text-lime-400 transition-colors shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </li>
            <?php endforeach; ?>
        </ul>

        <p id="empty" class="hidden text-center text-zinc-600 uppercase tracking-widest text-sm py-16"
            style="font-family:'Barlow Condensed',sans-serif">
            Nenhum jogo encontrado
        </p>
    </main>

</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>