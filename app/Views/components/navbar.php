<nav class="bg-surface border-b border-almond-200 fixed left-0 right-0 top-0 z-50">
    <div class="flex flex-wrap justify-between items-center mx-auto max-w-screen-xl px-4 py-3">
        <a href="<?= site_url('/') ?>" class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-primary-500 rounded-lg flex items-center justify-center">
                <span class="text-white font-bold text-sm">A</span>
            </div>
            <span class="self-center text-xl font-semibold whitespace-nowrap text-text-main">Almond</span>
        </a>
        <div class="flex items-center space-x-4">
            <div class="relative" x-data="{ open: false }">
                <button @click="open = !open" class="flex items-center space-x-2 hover:bg-almond-100 px-3 py-2 rounded-lg transition-colors">
                    <img class="w-8 h-8 rounded-full object-cover" src="<?= user_avatar() ?>" alt="User" onerror="this.src='https://ui-avatars.com/api/?name=User&background=2F855A&color=fff'">
                    <span class="text-sm font-medium text-text-main hidden md:block"><?= esc(user_email()) ?></span>
                    <svg class="w-4 h-4 text-text-muted" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </button>
                <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 top-full mt-2 w-48 bg-surface rounded-lg shadow-lg border border-almond-200 py-2 z-50" style="display: none;">
                    <a href="<?= site_url('/') ?>" class="block px-4 py-2 text-sm text-text-main hover:bg-almond-100">Dashboard</a>
                    <hr class="my-2 border-almond-200">
                    <a href="<?= site_url('logout') ?>" class="block px-4 py-2 text-sm text-red-600 hover:bg-almond-100">Logout</a>
                </div>
            </div>
        </div>
    </div>
</nav>
