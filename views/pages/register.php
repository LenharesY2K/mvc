<?php ob_start(); ?>

<div class="min-h-screen bg-zinc-950 flex items-center justify-center px-4 py-10">
    <div class="w-full max-w-xl">
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-400 mb-4">
                <svg class="w-6 h-6 text-zinc-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 7.5v-.75A2.25 2.25 0 0015.75 4.5h-7.5A2.25 2.25 0 006 6.75v10.5a2.25 2.25 0 002.25 2.25h7.5A2.25 2.25 0 0018 17.25v-.75M15 12h6m0 0l-3-3m3 3l-3 3" />
                </svg>
            </div>
            <h1 class="text-white font-extrabold text-4xl uppercase tracking-tight" style="font-family:'Barlow Condensed',sans-serif">
                Criar conta
            </h1>
            <p class="text-zinc-500 text-sm mt-1">Cadastre-se para acessar seu painel de tarefas</p>
        </div>

        <div class="mb-4">
            <?php require __DIR__ . '/../components/flash.php'; ?>
        </div>

        <form method="POST" class="bg-zinc-900 border border-zinc-800 rounded-2xl p-8 space-y-5" action="index.php?route=register_action">
            <div class="space-y-1.5">
                <label for="name" class="block text-xs font-semibold uppercase tracking-widest text-zinc-400" style="font-family:'Barlow Condensed',sans-serif">
                    Nome
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="<?= htmlspecialchars($oldInput['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Seu nome"
                    required
                    class="w-full bg-zinc-800 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400/30 transition-colors">
            </div>

            <div class="space-y-1.5">
                <label for="email" class="block text-xs font-semibold uppercase tracking-widest text-zinc-400" style="font-family:'Barlow Condensed',sans-serif">
                    Email
                </label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($oldInput['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="seuemail@exemplo.com"
                    required
                    class="w-full bg-zinc-800 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400/30 transition-colors">
            </div>

            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-1.5">
                    <label for="password" class="block text-xs font-semibold uppercase tracking-widest text-zinc-400" style="font-family:'Barlow Condensed',sans-serif">
                        Senha
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Minimo 6 caracteres"
                            required
                            class="w-full bg-zinc-800 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400/30 transition-colors pr-10">
                        <button
                            type="button"
                            data-toggle-password
                            data-target="password"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-widest text-zinc-400" style="font-family:'Barlow Condensed',sans-serif">
                        Confirmar senha
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            placeholder="Repita a senha"
                            required
                            class="w-full bg-zinc-800 border border-zinc-700 text-white placeholder-zinc-600 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-amber-400 focus:ring-1 focus:ring-amber-400/30 transition-colors pr-10">
                        <button
                            type="button"
                            data-toggle-password
                            data-target="password_confirmation"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-zinc-500 hover:text-zinc-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.964-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <button
                type="submit"
                class="w-full bg-amber-400 hover:bg-amber-300 active:scale-[.98] text-zinc-900 font-bold py-2.5 rounded-lg transition-all duration-150 uppercase tracking-wider text-sm mt-2"
                style="font-family:'Barlow Condensed',sans-serif">
                Cadastrar
            </button>
        </form>

        <p class="text-center text-sm text-zinc-500 mt-5">
            Ja tem conta?
            <a href="index.php?route=login" class="text-amber-400 hover:text-amber-300 font-semibold">Fazer login</a>
        </p>
    </div>
</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>
