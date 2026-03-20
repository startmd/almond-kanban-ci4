<div class="bg-brown-900 border-b border-brown-800 sticky top-[73px] z-40">
    <div class="max-w-screen-xl mx-auto px-4">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-1">
                <a href="<?= site_url('/') ?>" class="px-4 py-3 text-sm font-medium <?= uri_string() === '' ? 'text-cream-50 border-b-2 border-primary-500' : 'text-cream-100 hover:text-cream-50 hover:bg-brown-800' ?> transition-colors">
                    Dashboard
                </a>
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="px-4 py-3 text-sm font-medium <?= strpos(uri_string(), 'projects') === 0 ? 'text-cream-50 border-b-2 border-primary-500' : 'text-cream-100 hover:text-cream-50 hover:bg-brown-800' ?> transition-colors flex items-center space-x-1">
                        <span>Projects</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
                    <div x-show="open" x-transition class="absolute left-0 top-full w-56 bg-surface rounded-b-lg rounded-tr-lg shadow-xl border border-almond-200 border-t-0 py-2 z-50" style="display: none;">
                        <a href="<?= site_url('projects') ?>" class="block px-4 py-2 text-sm text-text-main hover:bg-almond-50">All Projects</a>
                        <hr class="my-2 border-almond-200">
                        <a href="<?= site_url('projects/create') ?>" class="block px-4 py-2 text-sm text-primary-500 hover:bg-almond-50">+ New Project</a>
                    </div>
                </div>
                <a href="<?= site_url('kanban') ?>" class="px-4 py-3 text-sm font-medium <?= strpos(uri_string(), 'kanban') === 0 ? 'text-cream-50 border-b-2 border-primary-500' : 'text-cream-100 hover:text-cream-50 hover:bg-brown-800' ?> transition-colors">
                    Kanban Board
                </a>
                <a href="<?= site_url('files') ?>" class="px-4 py-3 text-sm font-medium <?= uri_string() === 'files' ? 'text-cream-50 border-b-2 border-primary-500' : 'text-cream-100 hover:text-cream-50 hover:bg-brown-800' ?> transition-colors">
                    Files
                </a>
                <a href="<?= site_url('activity') ?>" class="px-4 py-3 text-sm font-medium <?= uri_string() === 'activity' ? 'text-cream-50 border-b-2 border-primary-500' : 'text-cream-100 hover:text-cream-50 hover:bg-brown-800' ?> transition-colors">
                    Activity
                </a>
            </div>
        </div>
    </div>
</div>
