<?php ob_start(); ?>

<?php require __DIR__ . '/../components/navbar.php'; ?>

<section class="min-h-screen bg-zinc-950 px-4 py-10">
    <div class="mx-auto max-w-6xl">
        <div class="mb-6">
            <?php require __DIR__ . '/../components/flash.php'; ?>
        </div>

        <div class="rounded-[28px] border border-yellow-500/15 bg-zinc-900/80 p-8 shadow-[0_24px_60px_rgba(0,0,0,0.35)]">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-xs font-semibold uppercase tracking-[0.35em] text-amber-400/80" style="font-family:'Barlow Condensed',sans-serif">
                        Area inicial
                    </p>
                    <h1 class="mt-3 text-5xl font-black uppercase tracking-tight text-white" style="font-family:'Barlow Condensed',sans-serif">
                        Boas-vindas ao seu MVC
                    </h1>
                    <p class="mt-4 text-base leading-7 text-zinc-400">
                        Escolha uma area para abrir o projeto em andamento ou baixe uma versao generica e simples do MVC para usar como base em outro projeto.
                    </p>
                </div>

                <div class="rounded-2xl border border-amber-500/15 bg-zinc-950/70 px-5 py-4">
                    <p class="text-xs uppercase tracking-[0.28em] text-zinc-500">Usuario logado</p>
                    <p class="mt-2 text-lg font-semibold text-white">
                        <?= htmlspecialchars($_SESSION['user_name'] ?? 'Usuario', ENT_QUOTES, 'UTF-8') ?>
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-2">
            <article class="rounded-[26px] border border-yellow-500/15 bg-zinc-900 p-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-yellow-500/10 border border-yellow-500/15">
                        <svg class="h-6 w-6 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 13.125C3 12.503 3.503 12 4.125 12h3.75c.621 0 1.125.503 1.125 1.125v6.75c0 .621-.504 1.125-1.125 1.125h-3.75A1.125 1.125 0 013 19.875v-6.75zM9.75 4.125C9.75 3.503 10.253 3 10.875 3h3.75c.621 0 1.125.503 1.125 1.125v15.75c0 .621-.504 1.125-1.125 1.125h-3.75a1.125 1.125 0 01-1.125-1.125V4.125zM16.5 9.375c0-.621.503-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125v10.5c0 .621-.504 1.125-1.125 1.125h-3.75a1.125 1.125 0 01-1.125-1.125v-10.5z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-400/80">API / Area</p>
                        <h2 class="text-3xl font-black uppercase text-white" style="font-family:'Barlow Condensed',sans-serif">
                            Dashboard
                        </h2>
                    </div>
                </div>

                <p class="mt-5 text-sm leading-7 text-zinc-400">
                    Abra o dashboard com o visual especial para gerenciar tarefas, criar itens, editar status e excluir registros do usuario autenticado.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="index.php?route=dashboard"
                        class="inline-flex items-center rounded-xl bg-amber-400 px-4 py-2.5 text-sm font-bold uppercase tracking-[0.2em] text-zinc-950 transition hover:bg-amber-300"
                        style="font-family:'Barlow Condensed',sans-serif">
                        Abrir dashboard
                    </a>
                </div>
            </article>

            <article class="rounded-[26px] border border-yellow-500/15 bg-zinc-900 p-7">
                <div class="flex items-center gap-4">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-500/10 border border-emerald-500/15">
                        <svg class="h-6 w-6 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 16.5V3.75m0 12.75l-4.5-4.5m4.5 4.5l4.5-4.5M4.5 20.25h15" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-[0.28em] text-emerald-400/80">Download</p>
                        <h2 class="text-3xl font-black uppercase text-white" style="font-family:'Barlow Condensed',sans-serif">
                            MVC Simples
                        </h2>
                    </div>
                </div>

                <p class="mt-5 text-sm leading-7 text-zinc-400">
                    Baixe uma versao generica e simples em ZIP, com estrutura MVC basica, roteamento simples, controller inicial, model de exemplo e view pronta para servir de base.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a
                        href="/mvc/public/downloads/simple-mvc-template.zip"
                        download
                        class="inline-flex items-center rounded-xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-2.5 text-sm font-bold uppercase tracking-[0.2em] text-emerald-200 transition hover:bg-emerald-500/20"
                        style="font-family:'Barlow Condensed',sans-serif">
                        Baixar zip
                    </a>
                </div>
            </article>
        </div>
    </div>
</section>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
