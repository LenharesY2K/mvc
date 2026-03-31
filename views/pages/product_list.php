<?php ob_start(); ?>

<style>
    <?php foreach ($products as $i => $_): ?>.card:nth-child(<?= $i + 1 ?>) {
        animation-delay: <?= $i * 0.07 ?>s;
    }
    <?php endforeach; ?>
</style>

<?php require __DIR__ . '/../components/navbar.php'; ?>

<div class="min-h-screen bg-zinc-950">

    <header class="border-b border-zinc-800 px-6 py-4">
        <div class="max-w-4xl mx-auto flex items-center justify-between">
            <h1 class="text-white font-extrabold text-3xl uppercase tracking-tight" style="font-family:'Barlow Condensed',sans-serif">
                Lista de <span class="text-amber-400">Produtos</span>
            </h1>
            <span class="text-zinc-500 text-sm uppercase tracking-widest" style="font-family:'Barlow Condensed',sans-serif">
                <?= count($products) ?> produtos
            </span>
        </div>
    </header>

    <div class="max-w-4xl mx-auto px-6 mt-8 flex gap-3 flex-wrap">
        <input
            id="search"
            type="text"
            placeholder="Buscar produto..."
            oninput="applyFilters()"
            class="flex-1 min-w-[180px] bg-zinc-900 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-amber-400 transition-colors">
        <select id="sort" onchange="applyFilters()"
            class="bg-zinc-900 border border-zinc-700 text-zinc-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:border-amber-400 transition-colors">
            <option value="default">Ordenar: padrão</option>
            <option value="asc">Menor preço</option>
            <option value="desc">Maior preço</option>
            <option value="az">A → Z</option>
        </select>
    </div>

    <div class="max-w-4xl mx-auto px-6 mt-6 grid grid-cols-3 gap-3">
        <?php
        $prices = array_column($products, 'price');
        $avg    = count($prices) ? array_sum($prices) / count($prices) : 0;
        $min    = count($prices) ? min($prices) : 0;
        $max    = count($prices) ? max($prices) : 0;
        ?>
        <?php foreach (
            [
                ['Preço médio', 'R$ ' . number_format($avg, 2, ',', '.')],
                ['Mais barato', 'R$ ' . number_format($min, 2, ',', '.')],
                ['Mais caro',   'R$ ' . number_format($max, 2, ',', '.')],
            ] as [$label, $val]
        ): ?>
            <div class="bg-zinc-900 border border-zinc-800 rounded-xl px-4 py-3 text-center">
                <p class="text-zinc-600 text-xs uppercase tracking-widest mb-1" style="font-family:'Barlow Condensed',sans-serif"><?= $label ?></p>
                <p class="text-white font-bold text-lg" style="font-family:'Barlow Condensed',sans-serif"><?= $val ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <main class="max-w-4xl mx-auto px-6 py-8">
        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3" id="product-list">
            <?php foreach ($products as $d): ?>
                <li
                    class="card group bg-zinc-900 border border-zinc-800 rounded-xl px-5 py-4 flex items-center justify-between hover:border-zinc-600 hover:-translate-y-0.5 transition-all duration-200"
                    data-name="<?= strtolower(htmlspecialchars($d['name'])) ?>"
                    data-price="<?= $d['price'] ?>"
                    style="font-family:'Barlow Condensed',sans-serif">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-zinc-700 text-xs tabular-nums shrink-0">#<?= $d['id'] ?></span>
                        <span class="text-white font-bold text-lg uppercase tracking-wide truncate">
                            <?= htmlspecialchars($d['name']) ?>
                        </span>
                    </div>
                    <span class="text-amber-400 font-bold text-base tabular-nums shrink-0 ml-3">
                        R$ <?= number_format($d['price'], 2, ',', '.') ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>

        <p id="empty" class="hidden text-center text-zinc-600 uppercase tracking-widest text-sm py-16"
            style="font-family:'Barlow Condensed',sans-serif">
            Nenhum produto encontrado
        </p>
    </main>

</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>