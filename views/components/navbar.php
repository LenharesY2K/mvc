<nav class="bg-[#0a0a0a] border-b border-yellow-500/15 relative z-50">
  <div class="max-w-7xl mx-auto px-7 flex items-center justify-between h-16 relative z-10">

    <!-- Logo -->
    <a href="index.php?route=index" class="flex items-center gap-2.5 relative font-black tracking-[3px] text-yellow-400 text-xl" style="font-family: 'Bebas Neue', sans-serif;">
      <div class="w-8 h-8 bg-yellow-500/10 border border-yellow-500/15 rounded-lg flex items-center justify-center">
        <!-- Ícone SVG relâmpago -->
        <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 24 24">
          <path d="M13 2L4.5 13.5H11L10 22L19.5 10.5H13L13 2Z" />
        </svg>
      </div>
      GALVANI BET
      <span class="absolute -right-8 bg-yellow-400 text-black text-[8px] font-bold tracking-widest px-1 py-0.5 rounded uppercase">Beta</span>
    </a>

    <!-- Desktop -->
    <div class="hidden md:flex items-center gap-1.5">

      <!-- Explorar dropdown (JS controlado) -->
      <div class="relative" id="explore-wrapper">
        <button
          id="explore-toggle"
          class="flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-[13.5px] font-medium text-gray-500 hover:text-yellow-400 hover:bg-yellow-500/10 transition-all duration-200">
          Explorar
          <span id="explore-icon" class="text-[9px] opacity-60 inline-block transition-transform duration-200">▼</span>
        </button>

        <div id="explore-drop"
          class="absolute top-[calc(100%+6px)] left-1/2 -translate-x-1/2
                 hidden bg-[#111] border border-yellow-500/15 rounded-xl w-40 p-1.5
                 shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-50">
          <div class="absolute -top-[5px] left-1/2 -translate-x-1/2 border-l-[5px] border-r-[5px] border-b-[5px] border-transparent border-b-yellow-500/20"></div>
          <a href="index.php?route=games" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">
            <span class="w-5 h-5 bg-yellow-500/10 rounded-[5px] flex items-center justify-center text-[11px]">🎮</span>
            Jogos
          </a>
          <a href="index.php?route=products" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">
            <span class="w-5 h-5 bg-yellow-500/10 rounded-[5px] flex items-center justify-center text-[11px]">🛒</span>
            Produtos
          </a>
        </div>
      </div>

      <!-- Divider -->
      <div class="w-px h-5 bg-yellow-500/15 mx-2"></div>

      <!-- Profile chip (JS controlado) -->
      <div class="relative" id="profile-wrapper">
        <button id="profile-toggle"
          class="flex items-center gap-2.5 px-1.5 py-1.5 bg-[#161616] border border-yellow-500/15 rounded-full cursor-pointer hover:border-yellow-500/40 hover:bg-yellow-500/10 transition-all duration-200">
          <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-500/20 to-yellow-500/5 border border-yellow-500/15 flex items-center justify-center flex-shrink-0">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0" />
            </svg>
          </div>
          <span class="text-[13px] font-medium text-gray-200 pr-2.5">
            <?= $_SESSION['user_name'] ?? 'Usuário' ?>
          </span>
        </button>

        <div id="profile-drop"
          class="absolute top-[calc(100%+6px)] right-0
                 hidden bg-[#111] border border-yellow-500/15 rounded-xl w-44 p-1.5
                 shadow-[0_20px_40px_rgba(0,0,0,0.5)] z-50">
          <a href="/profile" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">
            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
            Perfil
          </a>
          <div class="border-t border-yellow-500/10 mt-1 pt-1">
            <a href="index.php?route=logout" class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-[13px] text-red-400 hover:bg-red-500/10 transition-all duration-150">
              <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
              </svg>
              Sair
            </a>
          </div>
        </div>
      </div>

    </div>

    <button id="menu-btn" class="md:hidden w-9 h-9 bg-[#161616] border border-yellow-500/15 rounded-[9px] flex items-center justify-center text-yellow-400 text-base hover:bg-yellow-500/10 transition-all duration-200">
      ☰
    </button>
  </div>

  <div id="mobile-menu" class="hidden md:hidden bg-[#0a0a0a] border-t border-yellow-500/15 px-6 pb-5">

    <p class="text-[10px] font-semibold tracking-[1.5px] uppercase text-yellow-400/60 pt-4 pb-2">Navegação</p>

    <button id="mobile-explore-btn" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-[9px] text-sm text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">
      🔍 Explorar
      <span id="mobile-explore-chevron" class="ml-auto text-[9px] opacity-50 transition-transform duration-200">▼</span>
    </button>

    <div id="mobile-explore-sub" class="hidden pl-4 flex flex-col gap-0.5">
      <a href="/games" class="flex items-center gap-2.5 px-3 py-2 rounded-[9px] text-sm text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">🎮 Jogos</a>
      <a href="/products" class="flex items-center gap-2.5 px-3 py-2 rounded-[9px] text-sm text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">🛒 Produtos</a>
    </div>

    <p class="text-[10px] font-semibold tracking-[1.5px] uppercase text-yellow-400/60 mt-4 pb-2">Conta</p>

    <div class="flex items-center gap-3 px-3 py-3 bg-[#161616] border border-yellow-500/15 rounded-xl mb-1">
      <div class="w-8 h-8 rounded-full bg-gradient-to-br from-yellow-500/20 to-yellow-500/5 border border-yellow-500/15 flex items-center justify-center flex-shrink-0">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
            d="M15.75 6.75a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.5 20.25a7.5 7.5 0 0115 0" />
        </svg>
      </div>
      <div>
        <p class="text-sm font-medium text-gray-200"><?= $_SESSION['user_name'] ?? 'Usuário' ?></p>
        <p class="text-[11px] text-gray-600">Ver perfil →</p>
      </div>
    </div>

    <a href="/profile" class="flex items-center gap-2.5 px-3 py-2.5 rounded-[9px] text-sm text-gray-500 hover:bg-yellow-500/10 hover:text-yellow-400 transition-all duration-150">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0z" />
      </svg>
      Perfil
    </a>

    <a href="/logout" class="flex items-center gap-2.5 px-3 py-2.5 rounded-[9px] text-sm text-red-400 hover:bg-red-500/10 transition-all duration-150">
      <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
      </svg>
      Sair
    </a>
  </div>
</nav>

