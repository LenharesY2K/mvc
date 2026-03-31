<?php ob_start(); ?>

<?php require __DIR__ . '/../components/navbar.php'; ?>

<div class="min-h-screen bg-zinc-950 flex items-center justify-center px-4">
    <div class="w-full max-w-sm">
        <!-- Logo / título -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-amber-400 mb-4">
                <svg class="w-6 h-6 text-zinc-900" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                </svg>
            </div>
            <h1 class="text-white font-extrabold text-4xl uppercase tracking-tight" style="font-family:'Barlow Condensed',sans-serif">
                API DO GALVANI
        </h1>
            <p class="text-zinc-500 text-sm mt-1">Salvar todas a APIs e atividades dele aqui!</p>
        </div>


    </div>

</div>

<?php $content = ob_get_clean(); ?>
<?php require __DIR__ . '/../layouts/main.php'; ?>